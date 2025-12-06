<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$products = \App\Models\Product::all();
echo "Total Products: " . $products->count() . "\n";
foreach ($products as $p) {
    echo "SKU: {$p->sku}, Name: {$p->name}\n";
}
