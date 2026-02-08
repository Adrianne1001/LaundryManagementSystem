<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $services = [
            [
                'service_name' => 'Standard Wash',
                'description' => 'Basic washing and drying service',
                'price' => 250,
                'img_url' => null,
            ],
            [
                'service_name' => 'Delicate Wash',
                'description' => 'Gentle washing for delicate fabrics',
                'price' => 350,
                'img_url' => null,
            ],
            [
                'service_name' => 'Express Service',
                'description' => 'Fast turnaround laundry service',
                'price' => 400,
                'img_url' => null,
            ],
            [
                'service_name' => 'Premium Wash',
                'description' => 'Professional wash with fabric care',
                'price' => 500,
                'img_url' => null,
            ],
            [
                'service_name' => 'Dryclean',
                'description' => 'Dry cleaning service',
                'price' => 600,
                'img_url' => null,
            ],
            [
                'service_name' => 'Ironing Service',
                'description' => 'Professional ironing and pressing',
                'price' => 150,
                'img_url' => null,
            ],
            [
                'service_name' => 'Bulk Wash',
                'description' => 'Large quantity laundry service',
                'price' => 800,
                'img_url' => null,
            ],
            [
                'service_name' => 'Stain Removal',
                'description' => 'Specialized stain removal treatment',
                'price' => 300,
                'img_url' => null,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
