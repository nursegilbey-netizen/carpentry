<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function consents(): HasMany
    {
        return $this->hasMany(ContactConsent::class);
    }

    /** Latest recorded decision for a channel + scope; false when none exists. */
    public function hasConsent(string $channel, string $scope): bool
    {
        $latest = $this->consents()
            ->where('channel', $channel)->where('scope', $scope)
            ->orderByDesc('captured_at')->orderByDesc('id')->first();

        return (bool) $latest?->granted;
    }
}
