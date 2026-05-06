<?php

namespace App\Services\Contracts;

use App\Models\SubscriptionPlan;
use App\Models\User;

interface PaymentGatewayInterface
{
    /**
     * Initialize a payment transaction
     */
    public function initializePayment(User $user, SubscriptionPlan $plan): array;

    /**
     * Verify a payment transaction
     */
    public function verifyPayment(string $reference): bool;

    /**
     * Get the gateway name
     */
    public function getGatewayName(): string;
}
