<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoShowcaseSeeder extends Seeder
{
    public function run(): void
    {
        $demoUser = User::firstOrCreate(
            ['username' => 'demo'],
            [
                'full_name' => 'Demo Car Owner',
                'user_email' => 'demo@automate.com',
                'phone_number' => '+60 12-889 4420',
                'password' => Hash::make('demo1234'),
                'user_role' => 'car_owner',
            ]
        );

        // Ensure discontinued Fortuner demo entry is removed if present
        $demoUser->cars()->where('model', 'Fortuner')->delete();

        // Backfill bundled photos on existing demo vehicles if already seeded
        $demoUser->cars()->where('model', 'City')->whereNull('car_image_path')->update(['car_image_path' => 'images/car1.jpg']);
        $demoUser->cars()->where('model', 'Savvy')->whereNull('car_image_path')->update(['car_image_path' => 'images/savvy.jpg']);
        $demoUser->cars()->where('model', 'Kancil')->whereNull('car_image_path')->update(['car_image_path' => 'images/kancil.jpg']);

        if ($demoUser->cars()->count() > 0) {
            return;
        }

        $currentYear = (int) date('Y');

        $fleet = [
            [
                'car' => [
                    'brand' => 'Honda',
                    'model' => 'City',
                    'registered_year' => 2021,
                    'age' => max(0, $currentYear - 2021),
                    'transmission_type' => 'Auto',
                    'fuel_type' => 'Petrol',
                    'mileage' => 68500,
                    'battery_light_on' => false,
                    'license_plate' => 'VGH 8421',
                    'car_image_path' => 'images/car1.jpg',
                ],
                'engine' => ['engine_size' => '1.5', 'engine_noise' => 'Normal', 'engine_light' => false],
                'brake' => ['brake_effectiveness' => 'High'],
                'tyre' => ['tyre_tread' => 'Good'],
                'services' => [
                    [
                        'service_date' => '2026-01-10',
                        'service_type' => 'Major Service',
                        'service_location' => 'Honda Authorized Service Center, Petaling Jaya',
                        'service_description' => 'Synthetic 0W-20 engine oil change, genuine oil filter, CVT fluid inspection, and cabin filter replacement.',
                    ],
                    [
                        'service_date' => '2025-07-14',
                        'service_type' => 'Oil Change',
                        'service_location' => 'Honda Authorized Service Center, Petaling Jaya',
                        'service_description' => 'Routine 60,000 KM engine oil & oil filter replacement with multipoint brake inspection.',
                    ],
                ],
                'accidents' => [],
            ],
            [
                'car' => [
                    'brand' => 'Proton',
                    'model' => 'Savvy',
                    'registered_year' => 2012,
                    'age' => max(0, $currentYear - 2012),
                    'transmission_type' => 'Manual',
                    'fuel_type' => 'Petrol',
                    'mileage' => 148900,
                    'battery_light_on' => true,
                    'license_plate' => 'WVA 5519',
                    'car_image_path' => 'images/savvy.jpg',
                ],
                'engine' => ['engine_size' => '1.0', 'engine_noise' => 'Tapping', 'engine_light' => true],
                'brake' => ['brake_effectiveness' => 'Medium'],
                'tyre' => ['tyre_tread' => 'Good'],
                'services' => [
                    [
                        'service_date' => '2025-04-18',
                        'service_type' => 'Oil Change',
                        'service_location' => 'Proton Edar Service, Setapak',
                        'service_description' => 'Semi-synthetic 10W-40 engine oil & filter change; battery voltage measured borderline at 12.1V.',
                    ],
                ],
                'accidents' => [
                    [
                        'AnD_date' => '2025-08-19',
                        'AnD_type' => 'Collision',
                        'AnD_location' => 'Federal Highway, Kuala Lumpur',
                        'AnD_description' => 'Hit deep pothole during heavy rain; front left suspension developed intermittent knocking over bumps.',
                    ],
                ],
            ],
            [
                'car' => [
                    'brand' => 'Perodua',
                    'model' => 'Kancil',
                    'registered_year' => 2006,
                    'age' => max(0, $currentYear - 2006),
                    'transmission_type' => 'Manual',
                    'fuel_type' => 'Petrol',
                    'mileage' => 189200,
                    'battery_light_on' => false,
                    'license_plate' => 'PFU 6335',
                    'car_image_path' => 'images/kancil.jpg',
                ],
                'engine' => ['engine_size' => '1.0', 'engine_noise' => 'Normal', 'engine_light' => false],
                'brake' => ['brake_effectiveness' => 'Medium'],
                'tyre' => ['tyre_tread' => 'Worn'],
                'services' => [
                    [
                        'service_date' => '2025-11-02',
                        'service_type' => 'Brake Service',
                        'service_location' => 'Perodua Service Center, Bangi',
                        'service_description' => 'Brake fluid bleed and rear drum shoe adjustment.',
                    ],
                ],
                'accidents' => [],
            ],
        ];

        DB::transaction(function () use ($demoUser, $fleet) {
            foreach ($fleet as $entry) {
                $plate = $entry['car']['license_plate'];
                if (Car::where('license_plate', $plate)->exists()) {
                    continue;
                }

                $car = $demoUser->cars()->create($entry['car']);
                $car->engineCondition()->create($entry['engine']);
                $car->brakeCondition()->create($entry['brake']);
                $car->tyreCondition()->create($entry['tyre']);

                foreach ($entry['services'] as $service) {
                    $car->serviceHistories()->create($service);
                }

                foreach ($entry['accidents'] as $accident) {
                    $car->accidentHistories()->create($accident);
                }
            }
        });
    }
}
