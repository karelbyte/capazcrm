<?php

use App\Models\Role;
use App\Models\User;
use App\Models\UserType;

it('creates a user with role assignment and catalog profile flag', function () {
    $admin = User::factory()->create();
    $role = Role::factory()->create();
    $userType = UserType::factory()->create();

    $response = $this->actingAs($admin)->post(route('users.store'), [
        'name' => 'Usuario Catalogo',
        'email' => 'catalogo@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role_ids' => [$role->id],
        'user_type_ids' => [$userType->id],
        'notes' => 'Solo catalogo',
    ]);

    $response->assertRedirect(route('users.index'));

    $user = User::query()->where('email', 'catalogo@example.com')->first();

    expect($user)->not()->toBeNull();
    expect($user->roles->pluck('id')->all())->toContain($role->id);
    expect($user->userTypes->pluck('id')->all())->toContain($userType->id);
    expect($user->profile)->not()->toBeNull();
    expect($user->profile->can_access_system)->toBeFalse();
});

it('updates the user access flag and roles', function () {
    $admin = User::factory()->create();
    $firstRole = Role::factory()->create();
    $secondRole = Role::factory()->create();
    $firstType = UserType::factory()->create();
    $secondType = UserType::factory()->create();
    $user = User::factory()->create();

    $user->roles()->sync([$firstRole->id]);
    $user->userTypes()->sync([$firstType->id]);
    $user->profile()->create([
        'can_access_system' => false,
        'notes' => 'Inicial',
    ]);

    $response = $this->actingAs($admin)->patch(route('users.update', $user), [
        'name' => 'Usuario Actualizado',
        'email' => $user->email,
        'role_ids' => [$secondRole->id],
        'user_type_ids' => [$secondType->id],
        'can_access_system' => '1',
        'notes' => 'Ya trabaja en sistema',
    ]);

    $response->assertRedirect(route('users.index'));

    $user->refresh();

    expect($user->name)->toBe('Usuario Actualizado');
    expect($user->roles->pluck('id')->all())->toContain($secondRole->id);
    expect($user->roles->pluck('id')->all())->not->toContain($firstRole->id);
    expect($user->userTypes->pluck('id')->all())->toContain($secondType->id);
    expect($user->userTypes->pluck('id')->all())->not->toContain($firstType->id);
    expect($user->canAccessSystem())->toBeTrue();
});
