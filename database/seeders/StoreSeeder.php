<?php

namespace Database\Seeders;

use App\Models\Section;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        $sections = Section::query()
            ->get()
            ->keyBy(fn (Section $section) => $section->getName('en'));
        $vendor = User::role('vendor')->firstOrFail();

        foreach (SampleCatalog::stores() as $store) {
            $section = $sections->get($store['section']);

            if (! $section) {
                throw new \RuntimeException("Missing section [{$store['section']}] for sample store.");
            }

            Store::create([
                'section_id' => $section->id,
                'vendor_id' => $vendor->id,
                'name' => $store['name'],
            ]);
        }
    }
}
