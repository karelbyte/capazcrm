<?php

use App\Models\Permission;
use App\Models\Role;
use App\Models\SupplySource;
use App\Models\User;

it('creates a supply source', function () {
    $admin = User::factory()->create();
    $role = Role::factory()->create();
    $permission = Permission::factory()->create([
        'name' => 'Crear fuentes',
        'slug' => 'supply-sources.create',
    ]);
    $role->permissions()->sync([$permission->id]);
    $admin->roles()->sync([$role->id]);

    $response = $this->actingAs($admin)->post(route('supply-sources.store'), [
        'description' => 'Fuente Principal Norte',
    ]);

    $response->assertRedirect(route('supply-sources.index'));

    $source = SupplySource::query()->where('description', 'Fuente Principal Norte')->first();

    expect($source)->not()->toBeNull();
});

it('updates and deletes a supply source', function () {
    $admin = User::factory()->create();
    $role = Role::factory()->create();
    $permissions = Permission::factory()->count(2)->sequence(
        ['name' => 'Editar fuentes', 'slug' => 'supply-sources.update'],
        ['name' => 'Eliminar fuentes', 'slug' => 'supply-sources.delete'],
    )->create();
    $role->permissions()->sync($permissions->pluck('id')->all());
    $admin->roles()->sync([$role->id]);

    $source = SupplySource::factory()->create([
        'description' => 'Fuente Antigua',
    ]);

    $updateResponse = $this->actingAs($admin)->patch(route('supply-sources.update', $source), [
        'description' => 'Fuente Renovada',
    ]);

    $updateResponse->assertRedirect(route('supply-sources.index'));

    $source->refresh();

    expect($source->description)->toBe('Fuente Renovada');

    $deleteResponse = $this->actingAs($admin)->delete(route('supply-sources.destroy', $source));

    $deleteResponse->assertRedirect(route('supply-sources.index'));
    expect(SupplySource::query()->find($source->id))->toBeNull();
});

it('blocks source index when the user has no view permission', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->get(route('supply-sources.index'))
        ->assertForbidden();
});
