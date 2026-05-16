<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->word(),
            'sku' => 'SKU-' . strtoupper(fake()->unique()->bothify('??###')),
            'description' => fake()->paragraph(),
            'cost_price' => fake()->randomFloat(2, 10000, 100000),
            'selling_price' => fake()->randomFloat(2, 50000, 500000),
            'stock' => fake()->numberBetween(0, 200),
            'min_stock' => 10,
            'unit' => 'pcs',
            'is_active' => true,
        ];
    }
}
