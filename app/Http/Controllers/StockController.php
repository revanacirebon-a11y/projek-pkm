<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index()
    {
        $transactions = Stock::with('item')->latest()->paginate(15);
        return view('stocks.index', compact('transactions'));
    }

    public function create()
    {
        $items = Item::orderBy('name')->get();
        return view('stocks.create', compact('items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string'
        ]);

        try {
            DB::beginTransaction();

            if ($validated['type'] === 'out') {
                $stockIn = Stock::where('item_id', $validated['item_id'])->where('type', 'in')->sum('quantity');
                $stockOut = Stock::where('item_id', $validated['item_id'])->where('type', 'out')->sum('quantity');
                $availableStock = $stockIn - $stockOut;

                if ($validated['quantity'] > $availableStock) {
                    DB::rollBack();
                    return back()->withErrors(['quantity' => "Stok tidak mencukupi! Sisa stok saat ini: {$availableStock}"])->withInput();
                }
            }

            Stock::create($validated);

            DB::commit();
            return redirect()->route('stocks.index')->with('success', 'Transaksi stok berhasil direkam.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal menyimpan transaksi: ' . $e->getMessage()])->withInput();
        }
    }
}
