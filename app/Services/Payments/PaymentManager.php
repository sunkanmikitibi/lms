<?php

namespace App\Services\Payments;

use App\Services\Contracts\PaymentGatewayInterface;
use Exception;

class PaymentManager
{
    public function driver(string $gateway): PaymentGatewayInterface
    {
        return match ($gateway) {
            'paystack' => new PaystackService(),
            'stripe' => new StripeService(),
            'paypal' => new PaypalService(),
            'bank_transfer' => new BankTransferService(),
            default => throw new Exception("Unsupported payment gateway: {$gateway}"),
        };
    }
}
