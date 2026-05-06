<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\SubscriptionPlan::create([
            'name' => 'Free',
            'slug' => 'free',
            'description' => 'Explore our basics and start learning today.',
            'price' => 0,
            'interval' => 'monthly',
            'features' => ['50+ basic courses', 'Community forums', 'Mobile app access'],
            'is_active' => true,
        ]);

        \App\Models\SubscriptionPlan::create([
            'name' => 'Pro',
            'slug' => 'pro',
            'description' => 'Accelerate your career with professional tools.',
            'price' => 19,
            'interval' => 'monthly',
            'features' => ['Unlimited access to 2,000+ courses', 'Professional Certifications', 'AI-driven insights', 'Offline mode'],
            'is_active' => true,
        ]);
    }
}
