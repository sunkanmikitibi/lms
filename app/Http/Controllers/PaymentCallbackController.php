<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\Transaction;
use App\Services\Payments\PaymentManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentCallbackController extends Controller
{
    public function handle(Request $request, string $gateway)
    {
        $reference = $request->query('reference') ?? $request->query('trxref');
        
        if (!$reference) {
            return redirect()->route('pricing')->with('error', 'No payment reference found.');
        }

        $paymentManager = new PaymentManager();
        $service = $paymentManager->driver($gateway);
        
        $isVerified = $service->verifyPayment($reference);

        if ($isVerified) {
            $transaction = Transaction::where('gateway_transaction_id', $reference)->first();
            
            if ($transaction && $transaction->status === 'successful') {
                $this->createSubscription($transaction);
                return redirect()->route('student.dashboard')->with('success', 'Subscription activated successfully!');
            }
        }

        return redirect()->route('pricing')->with('error', 'Payment verification failed.');
    }

    protected function createSubscription(Transaction $transaction)
    {
        $plan = $transaction->plan;
        
        // Deactivate old subscriptions
        Subscription::where('user_id', $transaction->user_id)
            ->where('status', 'active')
            ->update(['status' => 'expired']);

        Subscription::create([
            'user_id' => $transaction->user_id,
            'subscription_plan_id' => $transaction->subscription_plan_id,
            'starts_at' => now(),
            'ends_at' => $plan->interval === 'monthly' ? now()->addMonth() : now()->addYear(),
            'status' => 'active',
        ]);
    }
}
