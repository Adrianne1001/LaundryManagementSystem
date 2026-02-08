<?php

namespace Database\Seeders;

use App\Models\Payment;
use App\Models\Billing;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $billings = Billing::all();
        $paymentMethods = ['Cash', 'Credit Card', 'Debit Card', 'Bank Transfer', 'GCash'];

        foreach ($billings->take(10) as $billing) {
            Payment::create([
                'billing_id' => $billing->id,
                'payment_date' => now()->subDays(rand(1, 30)),
                'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                'receipt_proof_imgUrl' => null,
            ]);
        }
    }
}
