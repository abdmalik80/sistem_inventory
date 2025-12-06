<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use App\Models\User;
use App\Notifications\StockLowNotification;
use Illuminate\Support\Facades\Notification;

class NotifyLowStock extends Command
{
    protected $signature = 'stock:notify-low';
    protected $description = 'Send notifications for products that currently have low stock (<=10).';

    public function handle()
    {
        $low = Product::where('stock', '<=', 10)->get();
        if ($low->isEmpty()) {
            $this->info('No low stock products found.');
            return 0;
        }

        $admins = User::where('role', 'admin')->get();
        if ($admins->isEmpty()) {
            $this->warn('No admin users found to notify.');
            return 1;
        }

        foreach ($low as $product) {
            Notification::send($admins, new StockLowNotification($product));
            $this->info("Notified admins about: {$product->name} ({$product->stock})");
        }

        $this->info('All notifications sent.');
        return 0;
    }
}
