<?php

namespace App\Http\Controllers;

use App\Models\InventoryLog;
use App\Models\Product;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'supplier'])->latest();

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('sku', 'like', '%' . $request->search . '%');
        }

        if ($request->status === 'low_stock') {
            $query->whereColumn('stock', '<=', 'min_stock');
        } elseif ($request->status === 'out_of_stock') {
            $query->where('stock', 0);
        }

        $products = $query->paginate(20);
        $logs = InventoryLog::with(['product', 'user'])->latest()->take(20)->get();

        return view('inventory.index', compact('products', 'logs'));
    }

    public function adjust(Product $product)
    {
        return view('inventory.adjust', compact('product'));
    }

    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:restock,adjustment,damage,return'],
            'quantity' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string'],
        ]);

        $stockBefore = $product->stock;

        if ($validated['type'] === 'restock' || $validated['type'] === 'return') {
            $product->increment('stock', $validated['quantity']);
        } else {
            if ($validated['quantity'] > $product->stock) {
                return back()->with('error', 'Quantity exceeds current stock.');
            }
            $product->decrement('stock', $validated['quantity']);
        }

        InventoryLog::create([
            'product_id' => $product->id,
            'type' => $validated['type'],
            'quantity' => $validated['quantity'],
            'stock_before' => $stockBefore,
            'stock_after' => $product->stock,
            'notes' => $validated['notes'],
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('inventory.index')->with('success', 'Inventory adjusted successfully.');
    }
}
