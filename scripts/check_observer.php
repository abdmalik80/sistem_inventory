<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$m = App\Models\StockMovement::first();
if ($m) {
    echo "First movement exists: yes\n";
    echo "Movement id: {$m->id}, product_id: {$m->product_id}, type: {$m->type}, qty: {$m->quantity}\n";
} else {
    echo "First movement exists: no\n";
}

// Show low stock products
$low = App\Models\Product::where('stock', '<=', 10)->get();
echo "Low stock count: " . $low->count() . "\n";
foreach ($low as $p) {
    echo "- {$p->name}: {$p->stock}\n";
}
