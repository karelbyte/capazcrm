<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserType;
use Illuminate\Database\Seeder;

class DemoUsersByTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->createTypedUser(
            name: 'Chofer Demo 1',
            email: 'chofer1@capazcrm.test',
            typeSlugs: ['chofer']
        );

        $this->createTypedUser(
            name: 'Chofer Demo 2',
            email: 'chofer2@capazcrm.test',
            typeSlugs: ['chofer']
        );

        $this->createTypedUser(
            name: 'Mecanico Demo 1',
            email: 'mecanico1@capazcrm.test',
            typeSlugs: ['mecanico']
        );

        $this->createTypedUser(
            name: 'Mecanico Demo 2',
            email: 'mecanico2@capazcrm.test',
            typeSlugs: ['mecanico']
        );

        $this->createTypedUser(
            name: 'Operador Demo',
            email: 'operador@capazcrm.test',
            typeSlugs: ['operador']
        );

        $this->createTypedUser(
            name: 'Oficinista Demo',
            email: 'oficinista@capazcrm.test',
            typeSlugs: ['oficinista']
        );
    }

    /**
     * Create or update a demo user and attach user types.
     *
     * @param  list<string>  $typeSlugs
     */
    private function createTypedUser(string $name, string $email, array $typeSlugs): void
    {
        $user = User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => 'password123',
                'email_verified_at' => now(),
            ]
        );

        $typeIds = UserType::query()
            ->whereIn('slug', $typeSlugs)
            ->pluck('id')
            ->all();

        $user->userTypes()->sync($typeIds);
        $user->profile()->updateOrCreate([], [
            'can_access_system' => true,
            'notes' => 'Usuario de prueba por tipologia',
        ]);
    }
}
