<?php

namespace App\Repositories\Eloquent;

use App\Models\Section;
use App\Repositories\Contracts\SectionRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class EloquentSectionRepository implements SectionRepositoryInterface
{
    public function paginate(array $filters, string $locale, int $perPage): LengthAwarePaginator
    {
        $jsonPath = '$.' . $locale;
        $search = $filters['search'] ?? null;

        $key = 'sections:'.hash('sha256', json_encode([$filters, $locale, $perPage, request()->query('page', 1)]));

        return Cache::tags(['catalog'])->remember($key, now()->addMinutes(5), fn () => Section::query()
            ->when($search, function ($query) use ($search, $jsonPath) {
                $query->where(function ($nestedQuery) use ($jsonPath, $search) {
                    $nestedQuery
                        ->whereRaw('JSON_UNQUOTE(JSON_EXTRACT(name, ?)) LIKE ?', [$jsonPath, "%{$search}%"])
                        ->orWhereRaw('JSON_UNQUOTE(JSON_EXTRACT(description, ?)) LIKE ?', [$jsonPath, "%{$search}%"]);
                });
            })
            ->paginate($perPage));
    }

    public function latest(int $limit): \Illuminate\Database\Eloquent\Collection
    {
        return Section::latest()->take($limit)->get();
    }

    public function create(array $attributes): Section
    {
        $section = Section::create($attributes);
        Cache::tags(['catalog'])->flush();
        return $section;
    }

    public function save(Section $section): Section
    {
        $section->save();
        Cache::tags(['catalog'])->flush();

        return $section->fresh();
    }

    public function delete(Section $section): bool
    {
        $deleted = (bool) $section->delete();
        Cache::tags(['catalog'])->flush();
        return $deleted;
    }
}
