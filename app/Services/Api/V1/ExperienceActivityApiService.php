<?php

namespace App\Services\Api\V1;

use App\Models\ExperienceActivity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ExperienceActivityApiService
{
    /**
     * Return a paginated list of published activities.
     */
    public function list(array $filters = []): LengthAwarePaginator
    {
        return ExperienceActivity::query()
            ->where('status', 'published')
            ->latest()
            ->paginate(5);
    }

    /**
     * Find a published activity by slug.
     */
    public function findBySlug(string $slug): ?ExperienceActivity
    {
        return ExperienceActivity::query()
            ->where('slug', $slug)
            ->where('status', 'published')
            ->first();
    }
}