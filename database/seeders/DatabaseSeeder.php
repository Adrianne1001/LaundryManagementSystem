<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Seed in order of dependencies
        $this->call([
            UserSeeder::class,
            ServiceSeeder::class,
            EquipmentSeeder::class,
            BookingSeeder::class,
            BillingSeeder::class,
            PaymentSeeder::class,
            EquipmentMonitoringSeeder::class,
        ]);
    }
}
