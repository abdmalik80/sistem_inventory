<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Product;
use App\Models\User;
use App\Notifications\StockLowNotification;
use Illuminate\Support\Facades\Notification;

$low = Product::where('stock', '<=', 10)->get();
$admins = User::where('role', 'admin')->get();

if ($low->isEmpty()) {
    echo "No low stock products.\n";
    exit(0);
}
if ($admins->isEmpty()) {
    echo "No admin users found to notify.\n";
    exit(1);
}

foreach ($low as $p) {
    Notification::send($admins, new StockLowNotification($p));
    echo "Notified admins about: {$p->name} (stock: {$p->stock})\n";
}

echo "Done.\n";
