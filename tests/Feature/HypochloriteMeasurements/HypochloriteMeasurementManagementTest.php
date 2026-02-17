<?php

use App\Models\HypochloriteMeasurement;
use App\Models\Permission;
use App\Models\Role;
use App\Models\SupplySource;
use App\Models\User;
use App\Models\Well;

it('creates a hypochlorite measurement for a well', function () {
    $admin = User::factory()->create();
    $role = Role::factory()->create();
    $permission = Permission::factory()->create([
        'name' => 'Crear mediciones hipoclorito',
        'slug' => 'hypochlorite-measurements.create',
    ]);
    $role->permissions()->sync([$permission->id]);
    $admin->roles()->sync([$role->id]);

    $source = SupplySource::factory()->create();
    $well = Well::factory()->create([
        'supply_source_id' => $source->id,
    ]);

    $response = $this->actingAs($admin)->post(route('hypochlorite-measurements.store'), [
        'well_id' => $well->id,
        'measured_on' => '2026-02-17',
        'measurement' => '20.75',
    ]);

    $response->assertRedirect(route('hypochlorite-measurements.index'));

    $measurement = HypochloriteMeasurement::query()
        ->where('well_id', $well->id)
        ->whereDate('measured_on', '2026-02-17')
        ->first();

    expect($measurement)->not()->toBeNull();
    expect((string) $measurement->measurement)->toBe('20.75');
});

it('updates and deletes a hypochlorite measurement', function () {
    $admin = User::factory()->create();
    $role = Role::factory()->create();
    $permissions = Permission::factory()->count(2)->sequence(
        ['name' => 'Editar mediciones hipoclorito', 'slug' => 'hypochlorite-measurements.update'],
        ['name' => 'Eliminar mediciones hipoclorito', 'slug' => 'hypochlorite-measurements.delete'],
    )->create();
    $role->permissions()->sync($permissions->pluck('id')->all());
    $admin->roles()->sync([$role->id]);

    $source = SupplySource::factory()->create();
    $firstWell = Well::factory()->create([
        'supply_source_id' => $source->id,
    ]);
    $secondWell = Well::factory()->create([
        'supply_source_id' => $source->id,
    ]);
    $measurement = HypochloriteMeasurement::factory()->create([
        'well_id' => $firstWell->id,
        'measured_on' => '2026-02-10',
        'measurement' => 10.00,
    ]);

    $updateResponse = $this->actingAs($admin)->patch(route('hypochlorite-measurements.update', $measurement), [
        'well_id' => $secondWell->id,
        'measured_on' => '2026-02-11',
        'measurement' => '11.55',
    ]);

    $updateResponse->assertRedirect(route('hypochlorite-measurements.index'));

    $measurement->refresh();

    expect($measurement->well_id)->toBe($secondWell->id);
    expect($measurement->measured_on?->format('Y-m-d'))->toBe('2026-02-11');
    expect((string) $measurement->measurement)->toBe('11.55');

    $deleteResponse = $this->actingAs($admin)->delete(route('hypochlorite-measurements.destroy', $measurement));

    $deleteResponse->assertRedirect(route('hypochlorite-measurements.index'));
    expect(HypochloriteMeasurement::query()->find($measurement->id))->toBeNull();
});
