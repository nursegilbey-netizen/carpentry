<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use LogicException;

/** Append-only audit trail. */
class AuditEvent extends Model
{
    public const UPDATED_AT = null;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['details' => 'array'];
    }

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Audit events are append-only.'));
    }

    public static function record(string $action, Model $entity, array $details = [], ?int $actorId = null, ?string $correlationId = null): self
    {
        return self::create([
            'actor_id' => $actorId,
            'action' => $action,
            'entity_type' => class_basename($entity),
            'entity_id' => $entity->getKey(),
            'correlation_id' => $correlationId,
            'details' => $details,
        ]);
    }
}
