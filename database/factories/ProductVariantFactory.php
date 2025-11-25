<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductVariant>
 */
class ProductVariantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $size = $this->faker->randomElement(['S', 'M', 'L', 'XL']);
        $color = $this->faker->colorName();
        return [
            'size' => $size,
            'color' => $color,
            'stock' => $this->faker->numberBetween(5, 100),
            'sku' => strtoupper(Str::random(4)) . '-' . $this->faker->numberBetween(100, 999),
        ];
    }
}