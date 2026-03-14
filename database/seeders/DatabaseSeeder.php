<?php

namespace Database\Seeders;

use App\Models\User;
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
        // Users
        $admin = \App\Models\User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $approver1 = \App\Models\User::factory()->create([
            'name' => 'Supervisor User',
            'email' => 'supervisor@example.com',
            'password' => bcrypt('password'),
            'role' => 'approver',
        ]);

        $approver2 = \App\Models\User::factory()->create([
            'name' => 'Manager User',
            'email' => 'manager@example.com',
            'password' => bcrypt('password'),
            'role' => 'approver',
        ]);

        // Drivers
        $drivers = [];
        foreach (['Budi Santoso', 'Joko Anwar', 'Siti Aminah', 'Rudi Tabuti'] as $name) {
            $drivers[] = \App\Models\Driver::create([
                'name' => $name,
                'license_number' => 'SIM-' .  rand(1000, 9999),
            ]);
        }

        // Vehicles
        $locations = ['Mine A', 'Mine B', 'Mine C', 'Mine D', 'Mine E', 'Mine F', 'Headquarters', 'Branch Office'];
        
        $vehicles = [
            ['name' => 'Toyota Hilux 4x4', 'type' => 'person', 'ownership' => 'company', 'location' => 'Mine A'],
            ['name' => 'Dump Truck Hino', 'type' => 'goods', 'ownership' => 'company', 'location' => 'Mine B'],
            ['name' => 'Mitsubishi Triton', 'type' => 'person', 'ownership' => 'rental', 'location' => 'Mine C'],
            ['name' => 'Bus Karyawan', 'type' => 'person', 'ownership' => 'rental', 'location' => 'Headquarters'],
            ['name' => 'Excavator PC200', 'type' => 'goods', 'ownership' => 'company', 'location' => 'Mine D'],
            ['name' => 'Toyota Avanza', 'type' => 'person', 'ownership' => 'company', 'location' => 'Branch Office'],
        ];

        foreach ($vehicles as $v) {
            \App\Models\Vehicle::create([
                'name' => $v['name'],
                'type' => $v['type'],
                'ownership' => $v['ownership'],
                'license_plate' => 'B ' . rand(1000, 9999) . ' ' . chr(rand(65, 90)) . chr(rand(65, 90)),
                'location' => $v['location'],
                'status' => 'available',
            ]);
        }
    }
}
