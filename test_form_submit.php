<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Simulate Form Submission ===\n";

// Simulate form data
$formData = [
    'name' => 'Kalkulator Scientific',
    'price' => 150000,
    'description' => 'Kalkulator untuk keperluan scientific',
    'category' => 'Elektronik',
    'stock' => 25,
    'unit' => 'pcs',
    'low_stock_threshold' => 5,
    'barcode' => '9876543210123',
];

echo "Form Data:\n";
print_r($formData);

// Validate
$validator = \Illuminate\Support\Facades\Validator::make($formData, [
    'name' => 'required|string|max:255',
    'price' => 'required|numeric|min:0',
    'description' => 'nullable|string',
    'category' => 'nullable|string|max:255',
    'stock' => 'nullable|integer|min:0',
    'unit' => 'nullable|string|max:50',
    'low_stock_threshold' => 'nullable|integer|min:0',
    'barcode' => 'nullable|string',
]);

if ($validator->fails()) {
    echo "\nVALIDATION ERRORS:\n";
    print_r($validator->errors()->toArray());
} else {
    echo "\nValidation passed!\n";
    
    // Prepare data
    $data = $validator->validated();
    $data['stock'] = $data['stock'] ?? 0;
    $data['low_stock_threshold'] = $data['low_stock_threshold'] ?? 0;
    $data['description'] = $data['description'] ?? null;
    $data['category'] = $data['category'] ?? null;
    $data['unit'] = $data['unit'] ?? null;
    
    // Auto-generate SKU
    $data['sku'] = \App\Models\Product::generateSku($data['name']);
    
    // Auto-generate barcode if not provided
    if (empty($data['barcode'])) {
        $data['barcode'] = str_pad(mt_rand(0, 9999999999999), 13, '0', STR_PAD_LEFT);
    }
    
    echo "\nData to be saved:\n";
    print_r($data);
    
    try {
        $product = \App\Models\Product::create($data);
        echo "\nSUCCESS: Product created!\n";
        echo "ID: {$product->id}\n";
        echo "SKU: {$product->sku}\n";
        echo "Name: {$product->name}\n";
        echo "Price: {$product->price}\n";
    } catch (\Exception $e) {
        echo "\nERROR creating product:\n";
        echo $e->getMessage() . "\n";
    }
}
