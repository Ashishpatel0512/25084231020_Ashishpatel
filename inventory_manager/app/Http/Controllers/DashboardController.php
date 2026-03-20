<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        $totalProducts    = Product::count();
        $totalCategories  = Category::count();
        $activeProducts   = Product::where('status','active')->count();
        $lowStockProducts = Product::whereColumn('quantity','<=','low_stock_alert')->count();
        $totalValue       = Product::sum(DB::raw('price * quantity'));
        $recentProducts   = Product::with('category')->latest()->take(6)->get();
        $lowStockItems    = Product::with('category')->whereColumn('quantity','<=','low_stock_alert')->latest()->take(5)->get();

        session(['last_visited' => now()->format('d M Y, h:i A')]);

        return view('dashboard', compact(
            'totalProducts','totalCategories','activeProducts',
            'lowStockProducts','totalValue','recentProducts','lowStockItems'
        ));
    }
}
