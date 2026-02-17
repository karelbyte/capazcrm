<?php

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Support\Facades\Hash;

test('admin user seeder creates a verified admin user', function () {
    $this->seed(AdminUserSeeder::class);

    $adminUser = User::query()->where('email', 'admin@capazcrm.test')->first();

    expect($adminUser)->not()->toBeNull();
    expect($adminUser->name)->toBe('Administrador');
    expect($adminUser->email_verified_at)->not()->toBeNull();
    expect(Hash::check('admin12345', $adminUser->password))->toBeTrue();
});
