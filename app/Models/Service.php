<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'inclusions' => 'array',
            'exclusions' => 'array',
            'price_published' => 'boolean',
            'featured' => 'boolean',
            'published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('published', true)->orderBy('sort');
    }

    /** Public "from" price, or null when the owner has not approved publishing it. */
    public function publicStartingPrice(): ?string
    {
        if (! $this->price_published || $this->starting_price_cents === null) {
            return null;
        }

        return '$'.number_format(intdiv($this->starting_price_cents, 100));
    }
}
