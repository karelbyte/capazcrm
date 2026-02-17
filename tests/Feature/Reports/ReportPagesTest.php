<?php

use App\Models\HypochloriteMeasurement;
use App\Models\Permission;
use App\Models\Role;
use App\Models\SupplySource;
use App\Models\User;
use App\Models\Well;
use App\Models\WellMeasurement;
use Inertia\Testing\AssertableInertia as Assert;

function grantPermissions(User $user, array $slugs): void
{
    $role = Role::factory()->create();

    $permissions = collect($slugs)->map(function (string $slug): Permission {
        return Permission::factory()->create([
            'name' => $slug,
            'slug' => $slug,
        ]);
    });

    $role->permissions()->sync($permissions->pluck('id')->all());
    $user->roles()->sync([$role->id]);
}

test('water production report page renders grouped data', function () {
    $user = User::factory()->create();
    grantPermissions($user, ['well-measurements.view']);

    $source = SupplySource::factory()->create(['description' => 'Fuente Reporte']);
    $well = Well::factory()->create([
        'supply_source_id' => $source->id,
        'description' => 'Pozo Reporte',
    ]);

    WellMeasurement::factory()->create([
        'well_id' => $well->id,
        'measured_on' => '2026-02-16',
        'measurement' => 12.10,
    ]);

    $this->actingAs($user)
        ->get(route('reports.water-production', ['date_from' => '2026-02-15', 'date_to' => '2026-02-17']))
        ->assertInertia(fn (Assert $page) => $page
            ->component('reports/water-production')
            ->where('waterProduction.groups.0.source', 'Fuente Reporte')
            ->where('waterProduction.groups.0.rows.0.well', 'Pozo Reporte')
        );
});

test('hypochlorite report page renders by wells', function () {
    $user = User::factory()->create();
    grantPermissions($user, ['hypochlorite-measurements.view']);

    $source = SupplySource::factory()->create();
    $well = Well::factory()->create([
        'supply_source_id' => $source->id,
        'description' => 'Pozo Hipoclorito',
    ]);

    HypochloriteMeasurement::factory()->create([
        'well_id' => $well->id,
        'measured_on' => '2026-02-16',
        'measurement' => 6.75,
    ]);

    $this->actingAs($user)
        ->get(route('reports.hypochlorite', ['date_from' => '2026-02-15', 'date_to' => '2026-02-17']))
        ->assertInertia(fn (Assert $page) => $page
            ->component('reports/hypochlorite')
            ->where('hypochloriteReport.rows.0.well', 'Pozo Hipoclorito')
        );
});

test('water production printable report is available', function () {
    $user = User::factory()->create();
    grantPermissions($user, ['well-measurements.view']);

    $source = SupplySource::factory()->create(['description' => 'Fuente Print Agua']);
    $well = Well::factory()->create([
        'supply_source_id' => $source->id,
        'description' => 'Pozo Print Agua',
    ]);

    WellMeasurement::factory()->create([
        'well_id' => $well->id,
        'measured_on' => '2026-02-16',
        'measurement' => 9.30,
    ]);

    $this->actingAs($user)
        ->get(route('reports.water-production.print', ['date_from' => '2026-02-15', 'date_to' => '2026-02-17']))
        ->assertOk()
        ->assertSee('Reporte de produccion de agua por pozos')
        ->assertSee('Pozo Print Agua');
});
