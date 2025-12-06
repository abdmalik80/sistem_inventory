<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalStock = Product::sum('stock');
        $movementsCount = StockMovement::count();
        
        // Ambil produk dengan stok rendah (stok <= 10)
        $lowStockProducts = Product::where('stock', '<=', 10)
            ->select('id', 'name', 'stock')
            ->get();
        
        $lowStockCount = $lowStockProducts->count();

        // last 7 days movements grouped by date
        $last7 = StockMovement::select(DB::raw("DATE(created_at) as day"), DB::raw('SUM(CASE WHEN type = "in" THEN quantity ELSE 0 END) as in_qty'), DB::raw('SUM(CASE WHEN type = "out" THEN quantity ELSE 0 END) as out_qty'))
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('day')
            ->orderBy('day')
            ->get()
            ->keyBy('day');

        $labels = [];
        $inData = [];
        $outData = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i)->format('Y-m-d');
            $labels[] = now()->subDays($i)->format('M d');
            $inData[] = $last7->has($day) ? (int)$last7->get($day)->in_qty : 0;
            $outData[] = $last7->has($day) ? (int)$last7->get($day)->out_qty : 0;
        }

        $latestMovements = StockMovement::with(['product', 'user'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact('totalProducts', 'totalStock', 'movementsCount', 'lowStockCount', 'lowStockProducts', 'labels', 'inData', 'outData', 'latestMovements'));
    }
}
