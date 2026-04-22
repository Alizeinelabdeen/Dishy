<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use Carbon\Carbon;

class CancelExpiredOrders extends Command
{
    protected $signature = 'orders:cancel-expired';
    protected $description = 'Cancel orders not accepted within 3 minutes';

    public function handle()
    {
        $expiredOrders = Order::where('status', 'pending')
            ->where('created_at', '<=', Carbon::now()->subMinutes(3))
            ->get();

        foreach ($expiredOrders as $order) {
            $order->status = 'cancelled';
            $order->save();

            // Simple notification (log for now)
            \Log::info("Order #{$order->id} cancelled automatically (no vendor response)");
        }

        $this->info('Expired orders checked and cancelled.');

        return 0;
    }
}