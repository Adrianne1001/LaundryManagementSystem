<?php

namespace Database\Seeders;

use App\Models\Billing;
use App\Models\Booking;
use Illuminate\Database\Seeder;

class BillingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get all bookings
        $bookings = Booking::all();

        foreach ($bookings as $booking) {
            Billing::create([
                'booking_id' => $booking->id,
                'billing_datetime' => $booking->booking_date,
            ]);
        }
    }
}
