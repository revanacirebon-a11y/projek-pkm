<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;
use App\Models\Stock;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalItems = Item::count();
        $totalCategories = Category::count();
        $stockInToday = Stock::where('type', 'in')
            ->whereDate('created_at', Carbon::today())
            ->sum('quantity');

        // Feature: Total Nominal Asset
        $totalAssetValue = Item::select(\Illuminate\Support\Facades\DB::raw('SUM(quantity * price) as total'))->value('total') ?? 0;

        // Feature: Low Stock Alert
        $lowStockItems = Item::with('category')->where('quantity', '<', 5)->get();

        // Simple chart data for template (last 7 days stock 'in' vs 'out')
        $labels = [];
        $dataIns = [];
        $dataOuts = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labels[] = $date->format('d M');
            $dataIns[] = Stock::where('type', 'in')->whereDate('created_at', $date)->sum('quantity');
            $dataOuts[] = Stock::where('type', 'out')->whereDate('created_at', $date)->sum('quantity');
        }

        return view('dashboard', compact('totalItems', 'totalCategories', 'stockInToday', 'labels', 'dataIns', 'dataOuts', 'totalAssetValue', 'lowStockItems'));
    }
}
