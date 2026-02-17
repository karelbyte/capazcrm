<?php

use App\Models\Permission;
use App\Models\Role;
use App\Models\SupplySource;
use App\Models\User;
use App\Models\Well;

it('creates a well linked to a supply source', function () {
    $admin = User::factory()->create();
    $role = Role::factory()->create();
    $permission = Permission::factory()->create([
        'name' => 'Crear pozos',
        'slug' => 'wells.create',
    ]);
    $role->permissions()->sync([$permission->id]);
    $admin->roles()->sync([$role->id]);

    $source = SupplySource::factory()->create();

    $response = $this->actingAs($admin)->post(route('wells.store'), [
        'supply_source_id' => $source->id,
        'description' => 'Pozo 1A',
        'address' => 'Zona Norte',
    ]);

    $response->assertRedirect(route('wells.index'));

    $well = Well::query()->where('description', 'Pozo 1A')->first();

    expect($well)->not()->toBeNull();
    expect($well->supply_source_id)->toBe($source->id);
});

it('updates and deletes a well', function () {
    $admin = User::factory()->create();
    $role = Role::factory()->create();
    $permissions = Permission::factory()->count(2)->sequence(
        ['name' => 'Editar pozos', 'slug' => 'wells.update'],
        ['name' => 'Eliminar pozos', 'slug' => 'wells.delete'],
    )->create();
    $role->permissions()->sync($permissions->pluck('id')->all());
    $admin->roles()->sync([$role->id]);

    $sourceA = SupplySource::factory()->create(['description' => 'Fuente A']);
    $sourceB = SupplySource::factory()->create(['description' => 'Fuente B']);
    $well = Well::factory()->create([
        'supply_source_id' => $sourceA->id,
        'description' => 'Pozo Inicial',
        'address' => 'Direccion Inicial',
    ]);

    $updateResponse = $this->actingAs($admin)->patch(route('wells.update', $well), [
        'supply_source_id' => $sourceB->id,
        'description' => 'Pozo Actualizado',
        'address' => 'Direccion Actualizada',
    ]);

    $updateResponse->assertRedirect(route('wells.index'));

    $well->refresh();

    expect($well->description)->toBe('Pozo Actualizado');
    expect($well->supply_source_id)->toBe($sourceB->id);

    $deleteResponse = $this->actingAs($admin)->delete(route('wells.destroy', $well));

    $deleteResponse->assertRedirect(route('wells.index'));
    expect(Well::query()->find($well->id))->toBeNull();
});
