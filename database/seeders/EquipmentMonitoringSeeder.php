<?php

namespace Database\Seeders;

use App\Models\EquipmentMonitoring;
use App\Models\User;
use App\Models\Equipment;
use Illuminate\Database\Seeder;

class EquipmentMonitoringSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $staff = User::where('role', 'Staff')->get();
        $equipment = Equipment::all();
        $statuses = ['Working', 'Maintenance', 'Broken', 'Idle'];

        foreach ($equipment as $item) {
            for ($i = 0; $i < 2; $i++) {
                EquipmentMonitoring::create([
                    'staff_user_id' => $staff->random()->id,
                    'equipment_id' => $item->id,
                    'monitoring_date' => now()->subDays(rand(1, 30)),
                    'equipment_status' => $statuses[array_rand($statuses)],
                ]);
            }
        }
    }
}
