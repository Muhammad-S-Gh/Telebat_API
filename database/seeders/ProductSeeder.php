<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Store;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $stores = Store::query()
            ->get()
            ->keyBy(fn (Store $store) => $store->getName('en'));

        foreach (SampleCatalog::products() as $product) {
            $store = $stores->get($product['store']);

            if (! $store) {
                throw new \RuntimeException("Missing store [{$product['store']}] for sample product.");
            }

            Product::create([
                'store_id' => $store->id,
                'section_id' => $store->section_id,
                'name' => $product['name'],
                'description' => [
                    'en' => "A quality product for everyday use: {$product['name']['en']}.",
                    'ar' => "منتج عالي الجودة للاستخدام اليومي: {$product['name']['ar']}.",
                ],
                'price' => $product['price'],
                'quantity' => $product['quantity'],
            ]);
        }
    }
}
