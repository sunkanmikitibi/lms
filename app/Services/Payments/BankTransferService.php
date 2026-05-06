<?php

namespace App\Services\Payments;

use App\Services\Contracts\PaymentGatewayInterface;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Support\Str;

class BankTransferService implements PaymentGatewayInterface
{
    public function initializePayment(User $user, SubscriptionPlan $plan): array
    {
        $reference = 'BANK_' . Str::random(10);

        Transaction::create([
            'user_id' => $user->id,
            'subscription_plan_id' => $plan->id,
            'gateway' => $this->getGatewayName(),
            'gateway_transaction_id' => $reference,
            'amount' => $plan->price,
            'currency' => 'NGN',
            'status' => 'pending',
        ]);

        return [
            'success' => true,
            'authorization_url' => route('subscription.bank-details', ['reference' => $reference]),
            'reference' => $reference,
            'message' => 'Please complete the bank transfer and upload proof of payment.'
        ];
    }

    public function verifyPayment(string $reference): bool
    {
        // Bank transfers require manual verification by an admin
        return false;
    }

    public function getGatewayName(): string
    {
        return 'bank_transfer';
    }
}
