<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;

class StockReportController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        
        $query = Item::with('category');
        
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        
        $items = $query->get();
        
        $totalAssetValue = 0;
        foreach ($items as $item) {
            $totalAssetValue += $item->quantity * $item->price;
        }
        
        return view('reports.stock', compact('items', 'categories', 'totalAssetValue'));
    }
}
