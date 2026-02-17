<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\UserType;
use Illuminate\Database\Seeder;

class AccessControlSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        collect([
            ['slug' => 'operador', 'name' => 'Operador'],
            ['slug' => 'chofer', 'name' => 'Chofer'],
            ['slug' => 'oficinista', 'name' => 'Oficinista'],
            ['slug' => 'mecanico', 'name' => 'Mecanico'],
        ])->each(fn (array $userType): UserType => UserType::query()->updateOrCreate(
            ['slug' => $userType['slug']],
            ['name' => $userType['name']]
        ));

        $permissions = collect([
            ['name' => 'Gestionar usuarios', 'slug' => 'users.manage'],
            ['name' => 'Gestionar roles', 'slug' => 'roles.manage'],
            ['name' => 'Gestionar permisos', 'slug' => 'permissions.manage'],
            ['name' => 'Gestionar reportes de unidades', 'slug' => 'mobile-repair-reports.manage'],
            ['name' => 'Ver fuentes', 'slug' => 'supply-sources.view'],
            ['name' => 'Crear fuentes', 'slug' => 'supply-sources.create'],
            ['name' => 'Editar fuentes', 'slug' => 'supply-sources.update'],
            ['name' => 'Eliminar fuentes', 'slug' => 'supply-sources.delete'],
            ['name' => 'Ver pozos', 'slug' => 'wells.view'],
            ['name' => 'Crear pozos', 'slug' => 'wells.create'],
            ['name' => 'Editar pozos', 'slug' => 'wells.update'],
            ['name' => 'Eliminar pozos', 'slug' => 'wells.delete'],
            ['name' => 'Ver mediciones produccion agua', 'slug' => 'well-measurements.view'],
            ['name' => 'Crear mediciones produccion agua', 'slug' => 'well-measurements.create'],
            ['name' => 'Editar mediciones produccion agua', 'slug' => 'well-measurements.update'],
            ['name' => 'Eliminar mediciones produccion agua', 'slug' => 'well-measurements.delete'],
            ['name' => 'Ver mediciones hipoclorito', 'slug' => 'hypochlorite-measurements.view'],
            ['name' => 'Crear mediciones hipoclorito', 'slug' => 'hypochlorite-measurements.create'],
            ['name' => 'Editar mediciones hipoclorito', 'slug' => 'hypochlorite-measurements.update'],
            ['name' => 'Eliminar mediciones hipoclorito', 'slug' => 'hypochlorite-measurements.delete'],
        ])->map(fn (array $permission): Permission => Permission::query()->updateOrCreate(
            ['slug' => $permission['slug']],
            ['name' => $permission['name']]
        ));

        $adminRole = Role::query()->updateOrCreate(
            ['slug' => 'admin'],
            [
                'name' => 'Administrador',
                'description' => 'Acceso completo al sistema',
            ]
        );

        $adminRole->permissions()->sync($permissions->pluck('id')->all());
    }
}
