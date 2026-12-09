<?php

namespace App\Models;

use App\Support\LeadStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class Lead extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected $attributes = ['status' => LeadStatus::NEW];

    protected function casts(): array
    {
        return ['first_replied_at' => 'datetime', 'outside_service_area' => 'boolean', 'answers' => 'array', 'measurements' => 'array', 'liked_asset_ids' => 'array'];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(LeadEvent::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(LeadNote::class)->latest();
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Attachment::class, 'owner');
    }

    /** New and unanswered for more than two business days. */
    public function isOverdue(): bool
    {
        return $this->status === LeadStatus::NEW && $this->first_replied_at === null
            && $this->created_at->copy()->addWeekdays(2)->isPast();
    }

    /** Server-enforced status change with history. */
    public function transitionTo(string $to, ?int $actorId = null, ?string $reason = null): void
    {
        if (! LeadStatus::canTransition($this->status, $to)) {
            throw new InvalidArgumentException("Lead cannot move from {$this->status} to {$to}.");
        }
        if (in_array($to, LeadStatus::REQUIRES_REASON, true) && blank($reason)) {
            throw new InvalidArgumentException("A reason is required to move a lead to {$to}.");
        }

        DB::transaction(function () use ($to, $actorId, $reason) {
            $from = $this->status;
            $this->update(['status' => $to]);
            $this->events()->create(['from_status' => $from, 'to_status' => $to, 'actor_id' => $actorId, 'reason' => $reason]);
        });
    }
}
