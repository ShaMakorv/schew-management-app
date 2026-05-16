<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with(['order', 'user'])->latest();

        if ($request->search) {
            $query->where('sale_number', 'like', '%' . $request->search . '%');
        }

        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $sales = $query->paginate(15);

        $totalRevenue = Sale::whereDate('created_at', today())->sum('total');
        $totalTransactions = Sale::whereDate('created_at', today())->count();
        $averageTransaction = $totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0;
        $totalRevenueMonth = Sale::whereMonth('created_at', now()->month)->sum('total');

        $paymentMethods = Sale::selectRaw('payment_method, COUNT(*) as count, SUM(total) as total')
            ->whereDate('created_at', today())
            ->groupBy('payment_method')
            ->get();

        return view('sales.index', compact(
            'sales',
            'totalRevenue',
            'totalTransactions',
            'averageTransaction',
            'totalRevenueMonth',
            'paymentMethods'
        ));
    }

    public function create()
    {
        $products = Product::where('is_active', true)->where('stock', '>', 0)->get();

        return view('sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'tax' => ['nullable', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:cash,card,transfer,qris'],
            'amount_paid' => ['required', 'numeric', 'min:0'],
        ]);

        DB::beginTransaction();

        try {
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'customer_name' => 'Walk-in Customer',
                'discount' => $validated['discount'] ?? 0,
                'tax' => $validated['tax'] ?? 0,
                'user_id' => auth()->id(),
                'status' => 'completed',
                'payment_method' => $validated['payment_method'],
            ]);

            $subtotal = 0;

            foreach ($validated['items'] as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);

                if ($product->stock < $itemData['quantity']) {
                    throw new \Exception("Insufficient stock for {$product->name}");
                }

                $total = $product->selling_price * $itemData['quantity'];
                $subtotal += $total;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $product->selling_price,
                    'total' => $total,
                ]);

                $product->decrement('stock', $itemData['quantity']);
            }

            $orderTotal = $subtotal - ($validated['discount'] ?? 0) + ($validated['tax'] ?? 0);

            $order->update([
                'subtotal' => $subtotal,
                'total' => $orderTotal,
            ]);

            $sale = Sale::create([
                'sale_number' => Sale::generateSaleNumber(),
                'order_id' => $order->id,
                'subtotal' => $subtotal,
                'discount' => $validated['discount'] ?? 0,
                'tax' => $validated['tax'] ?? 0,
                'total' => $orderTotal,
                'payment_method' => $validated['payment_method'],
                'amount_paid' => $validated['amount_paid'],
                'change' => $validated['amount_paid'] - $orderTotal,
                'user_id' => auth()->id(),
            ]);

            DB::commit();

            return redirect()->route('sales.index')->with('success', 'Sale completed successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function show(Sale $sale)
    {
        $sale->load(['order.items.product', 'user']);

        return view('sales.show', compact('sale'));
    }
}
