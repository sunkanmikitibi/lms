<?php

namespace App\Livewire\Pages\Subscription;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

use Livewire\WithFileUploads;

#[Layout('layouts.app', ['title' => 'Bank Transfer Details'])]
class BankDetails extends Component
{
    use WithFileUploads;

    public string $reference;
    public ?Transaction $transaction = null;
    public $receipt;

    public function mount(string $reference)
    {
        $this->reference = $reference;
        $this->transaction = Transaction::where('gateway_transaction_id', $reference)
            ->where('user_id', Auth::id())
            ->first();
    }

    public function uploadReceipt()
    {
        $this->validate([
            'receipt' => 'required|image|max:5120', // 5MB max
        ]);

        $path = $this->receipt->store('receipts', 'public');

        $this->transaction->update([
            'receipt_path' => $path,
            'status' => 'pending', // Reset to pending if it was rejected
        ]);

        session()->flash('success', 'Receipt uploaded successfully. Admin will verify your payment shortly.');
    }

    public function render()
    {
        return view('pages.subscription.bank-details');
    }
}
