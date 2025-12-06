<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductsTableSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Product::create(['name' => 'Pensil', 'sku' => 'PEN001', 'barcode' => '8991234560011', 'stock' => 5, 'price' => 1000, 'category' => 'Alat Tulis', 'unit' => 'pcs', 'description' => 'Pensil HB berkualitas tinggi, cocok untuk menulis dan menggambar. Panjang standar 19 cm dengan lead yang tajam dan tahan lama.']);
        Product::create(['name' => 'Pulpen', 'sku' => 'PUL001', 'barcode' => '8991234560028', 'stock' => 8, 'price' => 2000, 'category' => 'Alat Tulis', 'unit' => 'pcs', 'description' => 'Pulpen gel dengan tinta warna biru, nyaman digenggam dan menghasilkan tulisan yang rapi. Pas untuk kantor dan sekolah.']);
        Product::create(['name' => 'Buku Tulis', 'sku' => 'BKU001', 'barcode' => '8991234560035', 'stock' => 200, 'price' => 5000, 'category' => 'Alat Tulis', 'unit' => 'pcs', 'description' => 'Buku tulis A4 dengan 100 halaman, kertas berkualitas putih bersih. Cocok untuk catatan sekolah dan kantor.']);
        Product::create(['name' => 'Penggaris', 'sku' => 'PNG001', 'barcode' => '8991234560042', 'stock' => 3, 'price' => 1500, 'category' => 'Alat Tulis', 'unit' => 'pcs', 'description' => 'Penggaris plastik transparan panjang 30 cm dengan skala cm dan inch. Presisi tinggi untuk teknik dan desain.']);
        Product::create(['name' => 'Penghapus', 'sku' => 'PGH001', 'barcode' => '8991234560059', 'stock' => 150, 'price' => 500, 'category' => 'Alat Tulis', 'unit' => 'pcs', 'description' => 'Penghapus karet putih untuk pensil, lembut dan tidak meninggalkan noda pada kertas. Ukuran standar 4x2 cm.']);
        Product::create(['name' => 'Tas Sekolah', 'sku' => 'TAS001', 'barcode' => '8991234560066', 'stock' => 7, 'price' => 50000, 'category' => 'Perlengkapan', 'unit' => 'pcs', 'description' => 'Tas sekolah ransel dengan kapasitas besar, material tahan lama dan anti air. Dilengkapi banyak kompartemen untuk menyimpan buku dan barang.']);
        Product::create(['name' => 'Kalkulator', 'sku' => 'KAL001', 'barcode' => '8991234560073', 'stock' => 25, 'price' => 75000, 'category' => 'Elektronik', 'unit' => 'pcs', 'description' => 'Kalkulator ilmiah dengan 240 fungsi, layar LCD 2 baris, baterai tahan lama. Ideal untuk pelajar dan profesional.']);
    }
}
