<?php

namespace App\Services\Payments;

use App\Services\Contracts\PaymentGatewayInterface;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Support\Str;

class PaypalService implements PaymentGatewayInterface
{
    public function initializePayment(User $user, SubscriptionPlan $plan): array
    {
        $reference = 'PAYPAL_' . Str::random(10);

        Transaction::create([
            'user_id' => $user->id,
            'subscription_plan_id' => $plan->id,
            'gateway' => $this->getGatewayName(),
            'gateway_transaction_id' => $reference,
            'amount' => $plan->price,
            'currency' => 'USD',
            'status' => 'pending',
        ]);

        // STUB
        return [
            'success' => true,
            'authorization_url' => '#paypal-checkout', // Placeholder
            'reference' => $reference,
            'message' => 'PayPal integration is currently in sandbox/stub mode.'
        ];
    }

    public function verifyPayment(string $reference): bool
    {
        // STUB
        return true;
    }

    public function getGatewayName(): string
    {
        return 'paypal';
    }
}
