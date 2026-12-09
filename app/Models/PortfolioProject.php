<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PortfolioProject extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_personal_project' => 'boolean',
            'consent_on_file' => 'boolean',
            'featured' => 'boolean',
            'published' => 'boolean',
        ];
    }

    public function assets(): HasMany
    {
        return $this->hasMany(PortfolioAsset::class)->orderBy('sort');
    }

    /**
     * Only projects that are published AND either the owner's own work or backed by customer consent.
     */
    public function scopePublic(Builder $q): Builder
    {
        return $q->where('published', true)
            ->where(fn ($w) => $w->where('is_personal_project', true)->orWhere('consent_on_file', true))
            ->orderBy('sort');
    }

    public function cover(): ?PortfolioAsset
    {
        return $this->assets->firstWhere('role', 'cover') ?? $this->assets->firstWhere('role', 'after') ?? $this->assets->first();
    }

    /** @return array<int, array{before: PortfolioAsset, after: PortfolioAsset}> */
    public function beforeAfterPairs(): array
    {
        $pairs = [];
        foreach ($this->assets->whereNotNull('pair_key')->groupBy('pair_key') as $group) {
            $before = $group->firstWhere('role', 'before');
            $after = $group->firstWhere('role', 'after');
            if ($before && $after) {
                $pairs[] = ['before' => $before, 'after' => $after];
            }
        }

        return $pairs;
    }
}
