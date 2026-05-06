<?php

namespace App\Livewire\Pages\Admin;

use App\Models\WithdrawalRequest;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

#[Layout('layouts.app', ['title' => 'Manage Withdrawals'])]
class WithdrawalManagement extends Component
{
    use WithPagination;

    public $statusFilter = 'pending';
    public $admin_notes = '';

    public function approveRequest($requestId)
    {
        $request = WithdrawalRequest::findOrFail($requestId);
        
        if ($request->status !== 'pending') {
            session()->flash('error', 'Only pending requests can be approved.');
            return;
        }

        $request->update([
            'status' => 'approved',
            'admin_notes' => 'Withdrawal approved and is being processed.',
            'processed_at' => now(),
        ]);

        session()->flash('success', 'Withdrawal request approved.');
    }

    public function markAsPaid($requestId)
    {
        $request = WithdrawalRequest::findOrFail($requestId);
        
        if ($request->status !== 'approved') {
            session()->flash('error', 'Only approved requests can be marked as paid.');
            return;
        }

        $request->update([
            'status' => 'paid',
            'processed_at' => now(),
        ]);

        session()->flash('success', 'Withdrawal request marked as paid.');
    }

    public function rejectRequest($requestId, $reason)
    {
        $request = WithdrawalRequest::findOrFail($requestId);
        
        if ($request->status !== 'pending') {
            session()->flash('error', 'Only pending requests can be rejected.');
            return;
        }

        $request->update([
            'status' => 'rejected',
            'admin_notes' => $reason,
            'processed_at' => now(),
        ]);

        session()->flash('success', 'Withdrawal request rejected.');
    }

    public function render()
    {
        $requests = WithdrawalRequest::with('user')
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->latest()
            ->paginate(15);

        return view('pages.admin.withdrawal-management', [
            'requests' => $requests,
        ]);
    }
}
