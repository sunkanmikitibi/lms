<?php

namespace App\Livewire\Pages\Admin;

use App\Models\Transaction;
use App\Models\SubscriptionPlan;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

#[Layout('layouts.app', ['title' => 'Manage Transactions'])]
class Transactions extends Component
{
    use WithPagination;

    public $statusFilter = 'pending';
    public $search = '';

    public function approveTransaction($transactionId)
    {
        $transaction = Transaction::with(['user', 'plan'])->findOrFail($transactionId);

        if ($transaction->status === 'successful') {
            session()->flash('error', 'This transaction is already successful.');
            return;
        }

        $transaction->update(['status' => 'successful']);

        // Activate Subscription
        if ($transaction->plan) {
            \App\Models\Subscription::updateOrCreate(
                ['user_id' => $transaction->user_id, 'status' => 'active'],
                [
                    'subscription_plan_id' => $transaction->plan->id,
                    'starts_at' => now(),
                    'ends_at' => now()->addMonth(), // Assuming monthly plans for now
                ]
            );
        }

        session()->flash('success', "Transaction approved. Subscription activated for {$transaction->user->name}.");
    }

    public function rejectTransaction($transactionId, $reason)
    {
        $transaction = Transaction::findOrFail($transactionId);
        $transaction->update([
            'status' => 'failed',
            'admin_notes' => $reason
        ]);

        session()->flash('success', 'Transaction rejected.');
    }

    public function render()
    {
        $transactions = Transaction::with(['user', 'plan'])
            ->where('gateway', 'bank_transfer')
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->when($this->search, function($q) {
                $q->whereHas('user', fn($u) => $u->where('name', 'like', "%{$this->search}%"))
                  ->orWhere('gateway_transaction_id', 'like', "%{$this->search}%");
            })
            ->latest()
            ->paginate(15);

        return view('pages.admin.transactions', [
            'transactions' => $transactions
        ]);
    }
}
