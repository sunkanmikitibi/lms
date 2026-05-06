<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'subscription_plan_id' => \App\Models\SubscriptionPlan::factory(),
            'gateway' => 'paystack',
            'gateway_transaction_id' => 'TRX_' . \Illuminate\Support\Str::random(10),
            'amount' => 19.99,
            'currency' => 'USD',
            'status' => 'successful',
        ];
    }
}
