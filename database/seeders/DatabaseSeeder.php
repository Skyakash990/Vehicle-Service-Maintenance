<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Vehicle::factory(10)->create();
        // User::firstOrCreate([
        //     'name' => 'admin',
        //     'email' => 'admin@example.com',
        //     'password' => bcrypt('123456'),
        //     'phone'=>'1111111111',
        //     'address'=>'Ahmedabad',
        //     'city'=>'Ahmedabad'
        // ]);

        // User::firstOrCreate([
        //     'name' => 'user',
        //     'email' => 'user@example.com',
        //     'password' => bcrypt('123456'),
        //     'phone'=>'1111111111',
        //     'address'=>'Ahmedabad',
        //     'city'=>'Ahmedabad'
        // ]);

        // User::firstOrCreate([
        //     'name' => 'service_manager',
        //     'email' => 'manager@example.com',
        //     'password' => bcrypt('123456'),
        //     'phone'=>'1111111111',
        //     'address'=>'Ahmedabad',
        //     'city'=>'Ahmedabad'
        // ]);

        // $this->call([
        //     RolePermissionSeeder::class
        // ]);

        // $adminUser = User::find(1); // Or create a user
        // // dd($adminUser);
        // $adminUser->assignRole('admin');

        // $normalUser = User::find(2);
        // $normalUser->assignRole('user');

        // $serviceManager = User::find(3);
        // $serviceManager->assignRole('service_manager');
    }
}
