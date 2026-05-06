<?php

namespace App\Livewire\Pages\Instructor;

use App\Models\WithdrawalRequest;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

#[Layout('layouts.app', ['title' => 'Withdrawals'])]
class Withdrawals extends Component
{
    use WithPagination;

    public $amount;
    public $bank_name;
    public $account_number;
    public $account_name;

    public function requestWithdrawal()
    {
        $instructor = Auth::user();
        $courseIds = $instructor->courses()->pluck('id');
        $totalRevenue = Transaction::where('status', 'successful')
            ->whereIn('metadata->course_id', $courseIds)
            ->sum('amount');
            
        $netEarnings = $totalRevenue * 0.8;
        
        $alreadyWithdrawn = WithdrawalRequest::where('user_id', $instructor->id)
            ->whereIn('status', ['pending', 'approved', 'paid'])
            ->sum('amount');
            
        $availableBalance = $netEarnings - $alreadyWithdrawn;

        $this->validate([
            'amount' => "required|numeric|min:1000|max:{$availableBalance}",
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:20',
            'account_name' => 'required|string|max:255',
        ], [
            'amount.max' => "You only have ₦" . number_format($availableBalance) . " available for withdrawal.",
        ]);

        WithdrawalRequest::create([
            'user_id' => $instructor->id,
            'amount' => $this->amount,
            'status' => 'pending',
            'bank_details' => [
                'bank_name' => $this->bank_name,
                'account_number' => $this->account_number,
                'account_name' => $this->account_name,
            ],
        ]);

        $this->reset(['amount', 'bank_name', 'account_number', 'account_name']);
        session()->flash('success', 'Withdrawal request submitted successfully.');
    }

    public function render()
    {
        $instructor = Auth::user();
        $courseIds = $instructor->courses()->pluck('id');
        $totalRevenue = Transaction::where('status', 'successful')
            ->whereIn('metadata->course_id', $courseIds)
            ->sum('amount');
            
        $netEarnings = $totalRevenue * 0.8;
        
        $alreadyWithdrawn = WithdrawalRequest::where('user_id', $instructor->id)
            ->whereIn('status', ['approved', 'paid'])
            ->sum('amount');
            
        $pendingWithdrawal = WithdrawalRequest::where('user_id', $instructor->id)
            ->where('status', 'pending')
            ->sum('amount');
            
        $availableBalance = $netEarnings - ($alreadyWithdrawn + $pendingWithdrawal);

        $requests = WithdrawalRequest::where('user_id', $instructor->id)
            ->latest()
            ->paginate(10);

        return view('pages.instructor.withdrawals', [
            'netEarnings' => $netEarnings,
            'alreadyWithdrawn' => $alreadyWithdrawn,
            'pendingWithdrawal' => $pendingWithdrawal,
            'availableBalance' => $availableBalance,
            'requests' => $requests,
        ]);
    }
}
