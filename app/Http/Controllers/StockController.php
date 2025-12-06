<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index()
    {
        $movements = StockMovement::with('product', 'user')->latest()->paginate(30);
        return view('stock.index', compact('movements'));
    }

    public function createIn()
    {
        $products = Product::orderBy('name')->get();
        return view('stock.in', compact('products'));
    }

    public function storeIn(Request $request)
        {
            $data = $request->validate([
                'product_id' => 'nullable|exists:products,id',
                'barcode' => 'nullable|string',
                'quantity' => 'required|integer|min:1',
                'note' => 'nullable|string',
            ]);

            // Barcode lookup if product_id not set
            if (empty($data['product_id']) && !empty($data['barcode'])) {
                $product = Product::where('barcode', $data['barcode'])->first();
                if (!$product) {
                    return back()->withErrors(['barcode' => 'Produk dengan barcode tersebut tidak ditemukan!']);
                }
                $data['product_id'] = $product->id;
            }

            if (empty($data['product_id'])) {
                return back()->withErrors(['product_id' => 'Produk harus dipilih!']);
            }

            DB::transaction(function () use ($data) {
                $product = Product::lockForUpdate()->find($data['product_id']);
                $product->stock += $data['quantity'];
                $product->save();

                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => auth()->id(),
                    'type' => 'in',
                    'quantity' => $data['quantity'],
                    'note' => $data['note'] ?? null,
                ]);
            });

            return redirect()->route('stock.index')->with('success', 'Stok ditambahkan');
        }

    public function createOut()
    {
        $products = Product::orderBy('name')->get();
        return view('stock.out', compact('products'));
    }

    public function storeOut(Request $request)
        {
            $data = $request->validate([
                'product_id' => 'nullable|exists:products,id',
                'barcode' => 'nullable|string',
                'quantity' => 'required|integer|min:1',
                'note' => 'nullable|string',
            ]);

            // Barcode lookup if product_id not set
            if (empty($data['product_id']) && !empty($data['barcode'])) {
                $product = Product::where('barcode', $data['barcode'])->first();
                if (!$product) {
                    return back()->withErrors(['barcode' => 'Produk dengan barcode tersebut tidak ditemukan!']);
                }
                $data['product_id'] = $product->id;
            }

            if (empty($data['product_id'])) {
                return back()->withErrors(['product_id' => 'Produk harus dipilih!']);
            }

            DB::transaction(function () use ($data) {
                $product = Product::lockForUpdate()->find($data['product_id']);
                if ($product->stock < $data['quantity']) {
                    abort(400, 'Stok tidak cukup');
                }
                $product->stock -= $data['quantity'];
                $product->save();

                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => auth()->id(),
                    'type' => 'out',
                    'quantity' => $data['quantity'],
                    'note' => $data['note'] ?? null,
                ]);
            });

            return redirect()->route('stock.index')->with('success', 'Stok dikurangi');
        }
    public function destroyMovement($id)
    {
        $movement = StockMovement::findOrFail($id);
        $movement->delete();
        return back()->with('success', 'Mutasi stok dihapus');
    }

    public function editMovement($id)
    {
        $movement = StockMovement::with('product')->findOrFail($id);
        $products = Product::orderBy('name')->get();
        return view('stock.edit_movement', compact('movement', 'products'));
    }

    public function updateMovement(Request $request, $id)
    {
        $movement = StockMovement::findOrFail($id);
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string',
        ]);
        $movement->update($data);
        return redirect()->route('stock.index')->with('success', 'Mutasi stok diupdate');
    }

    public function printMovement($id)
    {
        $movement = StockMovement::with('product', 'user')->findOrFail($id);
        return view('stock.print_movement', compact('movement'));
    }
}
