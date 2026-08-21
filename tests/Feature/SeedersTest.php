<?php

use App\Models\Product;
use App\Models\Section;
use App\Models\Store;
use App\Models\User;
use Database\Seeders\ProductSeeder;
use Database\Seeders\SectionSeeder;
use Database\Seeders\StoreSeeder;
use Spatie\Permission\Models\Role;

it('seeds readable bilingual catalog data with matching store and section relationships', function () {
    Role::create(['name' => 'vendor', 'guard_name' => 'web']);
    User::factory()->create()->assignRole('vendor');

    $this->seed(SectionSeeder::class);
    $this->seed(StoreSeeder::class);
    $this->seed(ProductSeeder::class);

    $section = Section::query()->where('name->en', 'Groceries')->firstOrFail();
    $store = Store::query()->where('name->en', 'Al Sham Market')->firstOrFail();
    $product = Product::query()->where('name->en', 'Organic Apples')->firstOrFail();

    expect($section->getName('ar'))->toBe('البقالة')
        ->and($store->getName('ar'))->toBe('سوق الشام')
        ->and($product->getName('ar'))->toBe('تفاح عضوي')
        ->and($product->getDescription('ar'))->toContain('تفاح عضوي')
        ->and($product->store_id)->toBe($store->id)
        ->and($product->section_id)->toBe($section->id)
        ->and(Section::count())->toBe(10)
        ->and(Store::count())->toBe(30)
        ->and(Product::count())->toBe(40);
});
