<?php

namespace App\Livewire\Pages\Subscription;

use App\Models\SubscriptionPlan;
use App\Services\Payments\PaymentManager;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app', ['title' => 'Checkout'])]
class Checkout extends Component
{
    public SubscriptionPlan $plan;
    public string $paymentMethod = 'paystack';
    public bool $isProcessing = false;

    public function mount(string $plan_slug)
    {
        $this->plan = SubscriptionPlan::where('slug', $plan_slug)->firstOrFail();
    }

    public function processPayment()
    {
        $this->isProcessing = true;
        
        try {
            $paymentManager = new PaymentManager();
            $gateway = $paymentManager->driver($this->paymentMethod);
            
            $result = $gateway->initializePayment(Auth::user(), $this->plan);
            
            if ($result['success']) {
                return redirect()->away($result['authorization_url']);
            }
            
            session()->flash('error', $result['message']);
        } catch (\Exception $e) {
            session()->flash('error', 'An error occurred during payment initialization: ' . $e->getMessage());
        } finally {
            $this->isProcessing = false;
        }
    }

    public function render()
    {
        return view('livewire.pages.subscription.checkout');
    }
}
