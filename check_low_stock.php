<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Product;

echo "=== Checking Low Stock Products ===\n";
$products = Product::where('stock', '<=', 10)->get();
echo "Total Low Stock Products: " . $products->count() . "\n\n";

foreach ($products as $product) {
    echo "- " . $product->name . ": " . $product->stock . " pcs (SKU: " . $product->sku . ")\n";
}

echo "\n=== All Products ===\n";
$all = Product::all();
foreach ($all as $p) {
    echo "- " . $p->name . ": " . $p->stock . " pcs\n";
}
