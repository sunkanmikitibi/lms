<?php

namespace App\Services\Payments;

use App\Services\Contracts\PaymentGatewayInterface;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Support\Str;

class StripeService implements PaymentGatewayInterface
{
    public function initializePayment(User $user, SubscriptionPlan $plan): array
    {
        $reference = 'STRIPE_' . Str::random(10);

        Transaction::create([
            'user_id' => $user->id,
            'subscription_plan_id' => $plan->id,
            'gateway' => $this->getGatewayName(),
            'gateway_transaction_id' => $reference,
            'amount' => $plan->price,
            'currency' => 'USD',
            'status' => 'pending',
        ]);

        // STUB: In a real implementation, you would use Stripe SDK here
        return [
            'success' => true,
            'authorization_url' => '#stripe-checkout', // Placeholder
            'reference' => $reference,
            'message' => 'Stripe integration is currently in sandbox/stub mode.'
        ];
    }

    public function verifyPayment(string $reference): bool
    {
        // STUB
        return true;
    }

    public function getGatewayName(): string
    {
        return 'stripe';
    }
}
