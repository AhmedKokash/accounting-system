<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // إنشاء حساب أدمن افتراضي
        $admin = \App\Models\User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('12345678'),
            ]
        );
        $admin->assignRole('admin');

        // إنشاء حساب superadmin افتراضي
        $superadmin = \App\Models\User::firstOrCreate(
            ['email' => 'superadmin@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('12345678'),
            ]
        );
        $superadmin->assignRole('superadmin');

        // إضافة العملات الأساسية
        \App\Models\Currency::firstOrCreate([
            'code' => '₺',
        ], [
            'name' => 'ليرة تركية',
            'exchange_rate' => 1,
        ]);
        \App\Models\Currency::firstOrCreate([
            'code' => 'SYP',
        ], [
            'name' => 'ليرة سورية',
            'exchange_rate' => 0,
        ]);
        \App\Models\Currency::firstOrCreate([
            'code' => '$',
        ], [
            'name' => 'دولار أمريكي',
            'exchange_rate' => 0,
        ]);

        $this->call([
            PermissionSeeder::class,
        ]);
    }
}
