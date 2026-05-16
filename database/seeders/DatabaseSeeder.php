<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Employee;
use App\Models\InventoryLog;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@schew.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Manager User',
            'email' => 'manager@schew.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
        ]);

        User::factory(5)->create();

        $categories = Category::factory()->count(6)->create();

        $suppliers = Supplier::factory()->count(4)->create();

        foreach ($categories as $category) {
            Product::factory()->count(rand(3, 8))->create([
                'category_id' => $category->id,
                'supplier_id' => $suppliers->random()->id,
            ]);
        }

        $products = Product::all();
        $users = User::all();

        foreach ($products->take(5) as $product) {
            InventoryLog::create([
                'product_id' => $product->id,
                'type' => 'restock',
                'quantity' => $product->stock,
                'stock_before' => 0,
                'stock_after' => $product->stock,
                'notes' => 'Initial stock',
                'user_id' => $users->random()->id,
            ]);
        }

        for ($i = 0; $i < 20; $i++) {
            $order = Order::create([
                'order_number' => 'ORD-' . now()->subDays(rand(0, 30))->format('Ymd') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'customer_name' => fake()->name(),
                'customer_phone' => fake()->phoneNumber(),
                'customer_address' => fake()->address(),
                'subtotal' => 0,
                'discount' => rand(0, 5) > 3 ? rand(10000, 100000) : 0,
                'tax' => 0,
                'total' => 0,
                'status' => ['pending', 'processing', 'completed', 'completed', 'completed'][rand(0, 4)],
                'payment_method' => ['cash', 'card', 'transfer'][rand(0, 2)],
                'user_id' => $users->random()->id,
                'created_at' => now()->subDays(rand(0, 30)),
                'updated_at' => now()->subDays(rand(0, 30)),
            ]);

            $numItems = rand(1, 3);
            $selectedProducts = $products->random($numItems);
            $subtotal = 0;

            foreach ($selectedProducts as $product) {
                $qty = rand(1, 5);
                $total = $product->selling_price * $qty;
                $subtotal += $total;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $qty,
                    'unit_price' => $product->selling_price,
                    'total' => $total,
                    'created_at' => $order->created_at,
                    'updated_at' => $order->updated_at,
                ]);
            }

            $order->update([
                'subtotal' => $subtotal,
                'total' => $subtotal - $order->discount,
            ]);

            if ($order->status === 'completed') {
                Sale::create([
                    'sale_number' => 'SL-' . $order->created_at->format('Ymd') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                    'order_id' => $order->id,
                    'subtotal' => $subtotal,
                    'discount' => $order->discount,
                    'tax' => 0,
                    'total' => $order->total,
                    'payment_method' => $order->payment_method,
                    'amount_paid' => $order->total,
                    'change' => 0,
                    'user_id' => $order->user_id,
                    'created_at' => $order->created_at,
                    'updated_at' => $order->updated_at,
                ]);
            }
        }

        $positions = ['Sales Associate', 'Cashier', 'Warehouse Staff', 'Store Manager', 'Inventory Clerk'];
        $departments = ['sales', 'warehouse', 'admin'];

        foreach (range(1, 8) as $index) {
            Employee::create([
                'user_id' => $index <= 5 ? $index : null,
                'employee_id' => 'EMP-' . str_pad($index, 4, '0', STR_PAD_LEFT),
                'name' => fake()->name(),
                'position' => $positions[array_rand($positions)],
                'department' => $departments[array_rand($departments)],
                'phone' => fake()->phoneNumber(),
                'email' => fake()->safeEmail(),
                'address' => fake()->address(),
                'hire_date' => fake()->dateTimeBetween('-2 years', '-1 month'),
                'salary' => rand(3000000, 8000000),
                'status' => ['active', 'active', 'active', 'on_leave', 'inactive'][rand(0, 4)],
            ]);
        }
    }
}
