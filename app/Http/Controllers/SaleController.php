<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Item;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with('saleItems')->latest()->paginate(15);
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $items = Item::orderBy('name')->get();
        // Calculate available stock for each item
        $itemsWithStock = $items->map(function ($item) {
            $stockIn = Stock::where('item_id', $item->id)->where('type', 'in')->sum('quantity');
            $stockOut = Stock::where('item_id', $item->id)->where('type', 'out')->sum('quantity');
            $item->available_stock = $stockIn - $stockOut;
            return $item;
        });

        return view('sales.create', compact('itemsWithStock'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $totalAmount = 0;

            // Prepare the sale record
            $sale = Sale::create([
                'customer_name' => $validated['customer_name'] ?? 'Guest',
                'notes' => $validated['notes'] ?? '',
                'total_amount' => 0, // We will update this after calculating items
            ]);

            foreach ($validated['items'] as $itemData) {
                // Check stock availability
                $stockIn = Stock::where('item_id', $itemData['item_id'])->where('type', 'in')->sum('quantity');
                $stockOut = Stock::where('item_id', $itemData['item_id'])->where('type', 'out')->sum('quantity');
                $availableStock = $stockIn - $stockOut;

                if ($itemData['quantity'] > $availableStock) {
                    $item = Item::find($itemData['item_id']);
                    throw new \Exception("Stok tidak mencukupi untuk item: {$item->name}. Sisa stok: {$availableStock}");
                }

                $subtotal = $itemData['quantity'] * $itemData['price'];
                $totalAmount += $subtotal;

                // Create Sale Item
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'item_id' => $itemData['item_id'],
                    'quantity' => $itemData['quantity'],
                    'price' => $itemData['price'],
                    'subtotal' => $subtotal,
                ]);

                // Record stock out for this sale
                Stock::create([
                    'item_id' => $itemData['item_id'],
                    'type' => 'out',
                    'quantity' => $itemData['quantity'],
                    'note' => "Penjualan kepada " . ($validated['customer_name'] ?? 'Guest') . " - Ref Sale #{$sale->id}",
                ]);
            }

            // Update total amount
            $sale->update(['total_amount' => $totalAmount]);

            DB::commit();
            return redirect()->route('sales.index')->with('success', 'Transaksi penjualan berhasil disimpan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal menyimpan transaksi: ' . $e->getMessage()])->withInput();
        }
    }

    public function show(Sale $sale)
    {
        $sale->load('saleItems.item');
        return view('sales.show', compact('sale'));
    }
}
