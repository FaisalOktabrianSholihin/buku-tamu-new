<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('abc123'),
        ]);

        User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'superadmin@gmail.com',
            'password' => bcrypt('abc1234'),
        ]);

        User::factory()->create([
            'name' => 'Satpam',
            'email' => 'satpam@gmail.com',
            'password' => bcrypt('123'),
        ]);

        User::factory()->create([
            'name' => 'Operator',
            'email' => 'operator@gmail.com',
            'password' => bcrypt('123'),
        ]);

        User::factory()->create([
            'name' => 'Penerima',
            'email' => 'penerima@gmail.com',
            'password' => bcrypt('123'),
        ]);

        Role::create(['name' => 'admin', 'guard_name' => 'web']);
        Role::create(['name' => 'super_admin', 'guard_name' => 'web']);
        Role::create(['name' => 'satpam', 'guard_name' => 'web']);
        Role::create(['name' => 'operator', 'guard_name' => 'web']);
        Role::create(['name' => 'penerima', 'guard_name' => 'web']);

        $admin = User::where('email', 'admin@gmail.com')->first();
        $admin->assignRole('admin');

        $superAdmin = User::where('email', 'superadmin@gmail.com')->first();
        $superAdmin->assignRole('super_admin');

        $superAdmin = User::where('email', 'satpam@gmail.com')->first();
        $superAdmin->assignRole('satpam');

        $superAdmin = User::where('email', 'operator@gmail.com')->first();
        $superAdmin->assignRole('operator');

        $superAdmin = User::where('email', 'penerima@gmail.com')->first();
        $superAdmin->assignRole('penerima');

        // Seeder untuk Master Data
        $this->call([
            DivisiSeeder::class,
            StatusSeeder::class,
            VisitStatusSeeder::class,
        ]);
    }
}
