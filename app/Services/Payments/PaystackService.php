<?php

namespace App\Services\Payments;

use App\Models\SubscriptionPlan;
use App\Models\Transaction;
use App\Models\User;
use App\Services\Contracts\PaymentGatewayInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaystackService implements PaymentGatewayInterface
{
    protected string $secretKey;

    protected string $baseUrl = 'https://api.paystack.co';

    public function __construct()
    {
        $this->secretKey = config('services.paystack.secret_key', env('PAYSTACK_SECRET_KEY', ''));
    }

    public function initializePayment(User $user, SubscriptionPlan $plan): array
    {
        $reference = 'SUB_'.Str::random(10);

        // Create a pending transaction
        Transaction::create([
            'user_id' => $user->id,
            'subscription_plan_id' => $plan->id,
            'gateway' => $this->getGatewayName(),
            'gateway_transaction_id' => $reference,
            'amount' => $plan->price,
            'currency' => 'NGN', // Paystack default for Nigeria, should be configurable
            'status' => 'pending',
        ]);

        $response = Http::withToken($this->secretKey)->post("{$this->baseUrl}/transaction/initialize", [
            'amount' => $plan->price * 100, // Paystack expects amount in sub-units (kobo/cents)
            'email' => $user->email,
            'reference' => $reference,
            'callback_url' => route('payment.callback', ['gateway' => 'paystack']),
        ]);

        if ($response->successful()) {
            return [
                'success' => true,
                'authorization_url' => $response->json('data.authorization_url'),
                'reference' => $reference,
            ];
        }

        return [
            'success' => false,
            'message' => 'Paystack initialization failed: '.$response->json('message'),
        ];
    }

    public function verifyPayment(string $reference): bool
    {
        $response = Http::withToken($this->secretKey)->get("{$this->baseUrl}/transaction/verify/{$reference}");

        $transaction = Transaction::where('gateway_transaction_id', $reference)->first();

        if ($response->successful() && $response->json('data.status') === 'success') {
            if ($transaction) {
                $transaction->update(['status' => 'successful', 'metadata' => $response->json('data')]);

                return true;
            }
        }

        if ($transaction) {
            $transaction->update(['status' => 'failed', 'metadata' => $response->json('data')]);
        }

        return false;
    }

    public function getGatewayName(): string
    {
        return 'paystack';
    }
}
