<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function labelQr(Product $product)
    {
        return view('products.label_qr', compact('product'));
    }
    public function index()
    {
        $products = Product::orderBy('name')->paginate(20);
        $totalProducts = Product::count();
        $totalStock = Product::sum('stock');
        return view('products.index', compact('products', 'totalProducts', 'totalStock'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:255',
            'stock' => 'nullable|integer|min:0',
            'unit' => 'nullable|string|max:50',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'barcode' => 'nullable|string',
        ]);

        $data['stock'] = $data['stock'] ?? 0;
        $data['low_stock_threshold'] = $data['low_stock_threshold'] ?? 0;
        $data['description'] = $data['description'] ?? null;
        $data['category'] = $data['category'] ?? null;
        $data['unit'] = $data['unit'] ?? null;
        
        // Auto-generate SKU
        $data['sku'] = Product::generateSku($data['name']);
        
        // Auto-generate barcode if not provided
        if (empty($data['barcode'])) {
            $data['barcode'] = str_pad(mt_rand(0, 9999999999999), 13, '0', STR_PAD_LEFT);
        }

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Produk dibuat');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function show(Product $product)
    {
        $movements = $product->stockmovements()->with('user')->latest()->paginate(30);
        return view('products.show', compact('product', 'movements'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:255',
            'stock' => 'nullable|integer|min:0',
            'unit' => 'nullable|string|max:50',
            'low_stock_threshold' => 'nullable|integer|min:0',
        ]);

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Produk diperbarui');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Produk dihapus');
    }
}
