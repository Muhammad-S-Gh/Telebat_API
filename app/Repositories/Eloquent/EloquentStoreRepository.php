<?php

namespace App\Repositories\Eloquent;

use App\Models\Store;
use App\Repositories\Contracts\StoreRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class EloquentStoreRepository implements StoreRepositoryInterface
{
    public function findForVendor(int $storeId, int $vendorId): ?Store
    {
        return Store::where('id', $storeId)
            ->where('vendor_id', $vendorId)
            ->first();
    }

    public function paginate(array $filters, string $locale, int $perPage): LengthAwarePaginator
    {
        $jsonPath = '$.' . $locale;
        $search = $filters['search'] ?? null;

        $key = 'stores:'.hash('sha256', json_encode([$filters, $locale, $perPage, request()->query('page', 1)]));

        return Cache::tags(['catalog'])->remember($key, now()->addMinutes(5), fn () => Store::query()
            ->when($search, function ($query) use ($jsonPath, $search) {
                $query->whereRaw(
                    'JSON_UNQUOTE(JSON_EXTRACT(name, ?)) LIKE ?',
                    [$jsonPath, "%{$search}%"]
                );
            })
            ->paginate($perPage));
    }

    public function latest(int $limit): Collection
    {
        return Store::latest()->take($limit)->get();
    }

    public function create(array $attributes): Store
    {
        $store = Store::create($attributes);
        Cache::tags(['catalog'])->flush();
        return $store;
    }

    public function save(Store $store): Store
    {
        $store->save();
        Cache::tags(['catalog'])->flush();

        return $store->fresh();
    }

    public function delete(Store $store): bool
    {
        $deleted = (bool) $store->delete();
        Cache::tags(['catalog'])->flush();
        return $deleted;
    }

    public function forVendor(int $vendorId): Collection
    {
        return Store::where('vendor_id', $vendorId)->get();
    }
}
