<?php

namespace Database\Seeders;

use App\Models\StockMovement;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class StockMovementsTableSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $kasir = User::where('email', 'kasir@example.com')->first();
        $gudang = User::where('email', 'gudang@example.com')->first();

        $products = Product::all();

        // 7 sample stock movements
        StockMovement::create([
            'product_id' => $products[0]->id, // Pensil
            'type' => 'in',
            'quantity' => 50,
            'user_id' => $gudang->id,
            'notes' => 'Penerimaan stok Pensil dari supplier',
            'created_at' => now()->subDays(5),
        ]);

        StockMovement::create([
            'product_id' => $products[1]->id, // Pulpen
            'type' => 'out',
            'quantity' => 10,
            'user_id' => $kasir->id,
            'notes' => 'Penjualan Pulpen kepada pelanggan',
            'created_at' => now()->subDays(4),
        ]);

        StockMovement::create([
            'product_id' => $products[2]->id, // Buku Tulis
            'type' => 'in',
            'quantity' => 30,
            'user_id' => $admin->id,
            'notes' => 'Pembelian stok Buku Tulis dari distributor',
            'created_at' => now()->subDays(3),
        ]);

        StockMovement::create([
            'product_id' => $products[3]->id, // Penggaris
            'type' => 'out',
            'quantity' => 15,
            'user_id' => $kasir->id,
            'notes' => 'Pengeluaran Penggaris untuk penjualan',
            'created_at' => now()->subDays(2),
        ]);

        StockMovement::create([
            'product_id' => $products[4]->id, // Penghapus
            'type' => 'in',
            'quantity' => 20,
            'user_id' => $gudang->id,
            'notes' => 'Penerimaan stok Penghapus dari supplier',
            'created_at' => now()->subDays(2),
        ]);

        StockMovement::create([
            'product_id' => $products[5]->id, // Tas Sekolah
            'type' => 'out',
            'quantity' => 5,
            'user_id' => $kasir->id,
            'notes' => 'Penjualan Tas Sekolah kepada pelanggan',
            'created_at' => now()->subDay(),
        ]);

        StockMovement::create([
            'product_id' => $products[6]->id, // Kalkulator
            'type' => 'in',
            'quantity' => 10,
            'user_id' => $admin->id,
            'notes' => 'Penambahan stok Kalkulator dari pembelian',
            'created_at' => now(),
        ]);
    }
}
