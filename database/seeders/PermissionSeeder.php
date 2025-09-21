<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // الصلاحيات الأساسية
        $permissions = [
            'manage accounts',
            'manage currencies',
            'manage categories',
            'manage transactions',
            'view reports',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $userRole = Role::firstOrCreate(['name' => 'user']);
        $superAdminRole = Role::firstOrCreate(['name' => 'superadmin']);

        // ربط كل الصلاحيات بالمدير
        $adminRole->syncPermissions($permissions);
        // المستخدم العادي له صلاحيات أقل (مثال)
        $userRole->syncPermissions([
            'manage accounts',
            'manage transactions',
        ]);

        $superAdminRole->syncPermissions($permissions);
    }
} 