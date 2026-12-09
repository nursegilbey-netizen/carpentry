<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PortfolioAsset extends Model
{
    protected $guarded = ['id'];

    public const SIZES = [480, 960, 1600];

    protected function casts(): array
    {
        return ['aligned' => 'boolean', 'show_in_planner' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::deleted(fn (self $a) => app(\App\Services\PortfolioImageProcessor::class)->deleteFiles($a->base_path));
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(PortfolioProject::class, 'portfolio_project_id');
    }

    public function url(int $size = 960): string
    {
        return asset("{$this->base_path}-{$size}.webp");
    }

    public function srcset(): string
    {
        return collect(self::SIZES)->map(fn ($s) => $this->url($s)." {$s}w")->implode(', ');
    }
}
