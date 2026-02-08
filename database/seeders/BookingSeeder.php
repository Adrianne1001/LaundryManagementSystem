<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\User;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get users and services
        $customers = User::where('role', 'Customer')->get();
        $staff = User::where('role', 'Staff')->get();
        $services = Service::all();

        $statuses = ['Pending', 'Confirmed', 'In Progress', 'Completed', 'Cancelled'];

        foreach ($customers->take(5) as $customer) {
            for ($i = 0; $i < 3; $i++) {
                Booking::create([
                    'booking_refnbr' => strtoupper(Str::random(3) . rand(1000, 9999)),
                    'customer_user_id' => $customer->id,
                    'staff_user_id' => $staff->random()->id,
                    'service_id' => $services->random()->id,
                    'transaction_status' => $statuses[array_rand($statuses)],
                    'booking_date' => now()->subDays(rand(1, 60)),
                    'booking_schedule' => now()->addDays(rand(1, 14)),
                    'pickup_schedule' => now()->addDays(rand(3, 21)),
                ]);
            }
        }
    }
}
