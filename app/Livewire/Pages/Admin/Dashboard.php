<?php

namespace App\Livewire\Pages\Admin;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\User;
use App\Models\Course;
use App\Models\Transaction;

#[Layout('layouts.app', ['title' => 'Admin Dashboard'])]

class Dashboard extends Component
{
    public function render()
    {
        $now = now();
        $startOfMonth = $now->copy()->startOfMonth();
        $startOfLastMonth = $now->copy()->subMonth()->startOfMonth();

        // User stats
        $totalUsers = User::count();
        $usersThisMonth = User::where('created_at', '>=', $startOfMonth)->count();
        $usersLastMonth = User::where('created_at', '>=', $startOfLastMonth)
            ->where('created_at', '<', $startOfMonth)
            ->count();
        
        $userGrowth = 0;
        if ($usersLastMonth > 0) {
            $userGrowth = (($usersThisMonth - $usersLastMonth) / $usersLastMonth) * 100;
        } elseif ($usersThisMonth > 0) {
            $userGrowth = 100;
        }

        // Revenue stats
        $totalRevenue = Transaction::where('status', 'successful')->sum('amount');
        $revenueThisMonth = Transaction::where('status', 'successful')
            ->where('created_at', '>=', $startOfMonth)
            ->sum('amount');
        $revenueLastMonth = Transaction::where('status', 'successful')
            ->where('created_at', '>=', $startOfLastMonth)
            ->where('created_at', '<', $startOfMonth)
            ->sum('amount');
            
        $revenueGrowth = 0;
        if ($revenueLastMonth > 0) {
            $revenueGrowth = (($revenueThisMonth - $revenueLastMonth) / $revenueLastMonth) * 100;
        } elseif ($revenueThisMonth > 0) {
            $revenueGrowth = 100;
        }

        return view('pages.admin.dashboard', [
            'totalUsers' => $totalUsers,
            'userGrowth' => $userGrowth,
            'totalCourses' => Course::count(),
            'totalRevenue' => $totalRevenue,
            'revenueGrowth' => $revenueGrowth,
            'recentCourses' => Course::with('instructor')->latest()->take(5)->get(),
            'recentTransactions' => Transaction::with(['user', 'plan'])->latest()->take(5)->get(),
        ]);
    }
}
