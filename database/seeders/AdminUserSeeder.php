<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminUser = User::query()->updateOrCreate(
            ['email' => 'admin@capazcrm.test'],
            [
                'name' => 'Administrador',
                'password' => 'admin12345',
                'email_verified_at' => Carbon::now(),
            ]
        );

        $adminUser->profile()->updateOrCreate([], [
            'can_access_system' => true,
            'notes' => 'Usuario administrativo',
        ]);

        $adminRole = Role::query()->where('slug', 'admin')->first();

        if ($adminRole) {
            $adminUser->roles()->syncWithoutDetaching([$adminRole->id]);
        }
    }
}
