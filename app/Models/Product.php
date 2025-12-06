<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'sku', 'barcode', 'description', 'price', 'category', 'stock', 'unit', 'low_stock_threshold'];

    public function isLowStock(): bool
    {
        return $this->low_stock_threshold > 0 && $this->stock <= $this->low_stock_threshold;
    }

    public static function generateSku($productName)
    {
        // Ambil 3 huruf depan dari nama produk (uppercase), minimal 3 huruf
        $productName = trim($productName);
        if (strlen($productName) < 3) {
            $productName = str_pad($productName, 3, 'X');
        }
        $prefix = strtoupper(substr($productName, 0, 3));
        
        // Sanitize prefix - hanya alphanumeric
        $prefix = preg_replace('/[^A-Z0-9]/', 'X', $prefix);
        
        // Ambil semua produk dengan prefix yang sama dan extract nomor
        $products = self::where('sku', 'like', $prefix . '%')
            ->pluck('sku')
            ->all();
        
        $nextNumber = 1;
        if (!empty($products)) {
            $numbers = [];
            foreach ($products as $sku) {
                // Extract angka dari akhir SKU
                if (preg_match('/(\d+)$/', $sku, $matches)) {
                    $numbers[] = intval($matches[1]);
                }
            }
            
            if (!empty($numbers)) {
                $nextNumber = max($numbers) + 1;
            }
        }
        
        return $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function stockmovements()
    {
        return $this->hasMany(\App\Models\StockMovement::class)->orderBy('created_at', 'desc');
    }
}
