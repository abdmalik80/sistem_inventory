<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Test GenerateSku Method ===\n";
echo "Next SKU for 'Pensil': " . \App\Models\Product::generateSku('Pensil') . "\n";
echo "Next SKU for 'Test': " . \App\Models\Product::generateSku('Test') . "\n";
echo "Next SKU for 'Apple': " . \App\Models\Product::generateSku('Apple') . "\n";
echo "Next SKU for 'Pulpen': " . \App\Models\Product::generateSku('Pulpen') . "\n";

echo "\n=== Test Create With New SKU ===\n";
try {
    $product = \App\Models\Product::create([
        'name' => 'Notebook Baru',
        'sku' => \App\Models\Product::generateSku('Notebook Baru'),
        'price' => 25000,
        'barcode' => str_pad(mt_rand(0, 9999999999999), 13, '0', STR_PAD_LEFT),
        'stock' => 50,
    ]);
    echo "SUCCESS: Product created with SKU: " . $product->sku . "\n";
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
