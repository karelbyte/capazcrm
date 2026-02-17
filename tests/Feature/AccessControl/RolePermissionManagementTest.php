<?php

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;

it('creates a role with selected permissions', function () {
    $admin = User::factory()->create();
    $permissionOne = Permission::factory()->create();
    $permissionTwo = Permission::factory()->create();

    $response = $this->actingAs($admin)->post(route('roles.store'), [
        'name' => 'Supervisor',
        'slug' => 'supervisor',
        'description' => 'Supervisa operaciones',
        'permission_ids' => [$permissionOne->id, $permissionTwo->id],
    ]);

    $response->assertRedirect(route('roles.index'));

    $role = Role::query()->where('slug', 'supervisor')->first();

    expect($role)->not()->toBeNull();
    expect($role->permissions->pluck('id')->all())->toContain($permissionOne->id, $permissionTwo->id);
});

it('creates and updates permissions', function () {
    $admin = User::factory()->create();

    $createResponse = $this->actingAs($admin)->post(route('permissions.store'), [
        'name' => 'Ver reportes',
        'slug' => 'reports.view',
        'description' => 'Puede consultar reportes',
    ]);

    $createResponse->assertRedirect(route('permissions.index'));

    $permission = Permission::query()->where('slug', 'reports.view')->first();

    expect($permission)->not()->toBeNull();

    $updateResponse = $this->actingAs($admin)->patch(route('permissions.update', $permission), [
        'name' => 'Ver y exportar reportes',
        'slug' => 'reports.view',
        'description' => 'Puede consultar y exportar reportes',
    ]);

    $updateResponse->assertRedirect(route('permissions.index'));

    $permission->refresh();

    expect($permission->name)->toBe('Ver y exportar reportes');
});
