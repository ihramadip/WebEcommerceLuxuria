<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat 1 user utama
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);

        // Buat 8 Kategori & 8 Brand, pastikan tidak ada duplikat
        $categories = Category::factory(8)->create();
        $brands = Brand::factory(8)->create();

        // Buat 30 Produk, dan untuk setiap produk, buat juga gambar dan variannya
        Product::factory(30)
            ->sequence(fn ($sequence) => [
                'category_id' => $categories->random(),
                'brand_id' => $brands->random(),
            ])
            ->has(
                ProductImage::factory(3), 'images' // <-- Menentukan nama relasi secara eksplisit
            )
            ->has(
                ProductVariant::factory(4), 'variants' // <-- Menentukan nama relasi secara eksplisit
            )
            ->create();
    }
}
