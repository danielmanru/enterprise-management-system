<?php

namespace Database\Seeders;

use App\Data\RoleHasPermission;
use App\Models\Permission;
use App\Models\Role;
use App\Models\RolePermission;
// use App\Models\RolePermission;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = RoleHasPermission::get();

        foreach ($roles as $roleData) {
            $roleCreated = Role::UpdateOrCreate(['name' => $roleData->role]);
            foreach ($roleData->modules as $module) {

                foreach ($module->permissions as $perm) {
                    $permissionCreated = Permission::UpdateOrCreate([
                        'name' => $perm,
                        'module' => $module->name,
                    ]);
                    // RolePermission::UpdateOrCreate([
                    //     'role_id' => $roleCreated->id,
                    //     'permission_id' => $permissionCreated->id
                    // ]);
                    $roleCreated->permissions()->attach($permissionCreated->id);
                }

            }
        }
    }
}
