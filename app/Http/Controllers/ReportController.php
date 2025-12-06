<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function stockSummary()
    {
        $products = Product::orderBy('name')->get();

        $stats = $products->map(function($p) {
            $masuk = $p->stockmovements()->where('type', 'in')->sum('quantity');
            $keluar = $p->stockmovements()->where('type', 'out')->sum('quantity');
            // final stock is the product stock
            $stockAkhir = $p->stock;
            // initial = final - masuk + keluar
            $stockAwal = $stockAkhir - $masuk + $keluar;
            $lastDate = $p->stockmovements()->latest('created_at')->value('created_at');
            return (object) [
                'product' => $p,
                'last_date' => $lastDate,
                'stock_awal' => (int)$stockAwal,
                'masuk' => (int)$masuk,
                'keluar' => (int)$keluar,
                'stock_akhir' => (int)$stockAkhir,
            ];
        });

        return view('reports.stock_summary', compact('stats'));
    }

    public function movements(Request $request)
    {
        $query = StockMovement::with('product', 'user')->latest();

        if ($request->filled('from')) {
            $query->where('created_at', '>=', $request->input('from'));
        }

        if ($request->filled('to')) {
            $query->where('created_at', '<=', $request->input('to'));
        }

        $movements = $query->paginate(50)->withQueryString();
        return view('reports.movements', compact('movements'));
    }
}
