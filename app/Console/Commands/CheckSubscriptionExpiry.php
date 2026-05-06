<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckSubscriptionExpiry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-subscription-expiry';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Checks for expired student subscriptions and resets them.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expiredSubscriptionsCount = \App\Models\Subscription::where('status', 'active')
            ->where('ends_at', '<', now())
            ->count();

        if ($expiredSubscriptionsCount === 0) {
            $this->info('No expired subscriptions found.');
            return;
        }

        \App\Models\Subscription::where('status', 'active')
            ->where('ends_at', '<', now())
            ->update([
                'status' => 'expired',
            ]);

        $this->info("Successfully expired {$expiredSubscriptionsCount} student subscriptions.");
    }
}
