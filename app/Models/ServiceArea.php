<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceArea extends Model
{
    protected $guarded = ['id'];

    /** True when areas have ZIPs configured and this ZIP is in none of them. */
    public static function isOutside(string $zip): bool
    {
        $all = self::where('published', true)->pluck('zips')->filter()->flatten();

        return $all->isNotEmpty() && ! $all->contains($zip);
    }

    protected function casts(): array
    {
        return ['published' => 'boolean', 'zips' => 'array'];
    }
}
