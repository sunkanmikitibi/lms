<?php

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('user can view checkout page', function () {
    $user = \App\Models\User::factory()->create();
    $plan = \App\Models\SubscriptionPlan::factory()->create(['slug' => 'pro']);
    
    $response = $this->actingAs($user)->get(route('subscription.checkout', ['plan_slug' => 'pro']));

    $response->assertStatus(200);
    $response->assertSee('Pro');
});

test('payment callback activates subscription', function () {
    $user = \App\Models\User::factory()->create();
    $plan = \App\Models\SubscriptionPlan::factory()->create(['slug' => 'pro', 'interval' => 'monthly']);
    
    $transaction = \App\Models\Transaction::create([
        'user_id' => $user->id,
        'subscription_plan_id' => $plan->id,
        'gateway' => 'paystack',
        'gateway_transaction_id' => 'TEST_REF',
        'amount' => $plan->price,
        'status' => 'pending'
    ]);

    // Mock Http for verification
    \Illuminate\Support\Facades\Http::fake([
        'api.paystack.co/transaction/verify/*' => \Illuminate\Support\Facades\Http::response([
            'status' => true,
            'data' => ['status' => 'success']
        ])
    ]);

    $response = $this->actingAs($user)->get(route('payment.callback', ['gateway' => 'paystack', 'reference' => 'TEST_REF']));

    $response->assertRedirect(route('student.dashboard'));
    $this->assertTrue($user->isSubscribed());
    $this->assertEquals('successful', $transaction->fresh()->status);
});
