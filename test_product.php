<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

try {
    $product = \App\Models\Product::create([
        'name' => 'Test Product',
        'sku' => \App\Models\Product::generateSku('Test Product'),
        'price' => 50000,
        'barcode' => '1234567890123',
        'stock' => 10,
    ]);
    echo "SUCCESS: Product created with SKU: " . $product->sku . "\n";
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
