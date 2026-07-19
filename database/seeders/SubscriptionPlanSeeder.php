<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name'          => '7 Hari',
                'duration_days' => 7,
                'price'         => 30000,
                'points_price'  => 30,
                'is_active'     => true,
            ],
            [
                'name'          => '30 Hari',
                'duration_days' => 30,
                'price'         => 100000,
                'points_price'  => 100,
                'is_active'     => true,
            ],
            [
                'name'          => '180 Hari',
                'duration_days' => 180,
                'price'         => 500000,
                'points_price'  => 500,
                'is_active'     => true,
            ],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::firstOrCreate(
                ['name' => $plan['name']],
                $plan
            );
        }
    }
}
