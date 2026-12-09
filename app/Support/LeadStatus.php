<?php

namespace App\Support;

/**
 * Lead pipeline (spec §5). Quotes, payments and jobs get their own state machines in M2.
 */
final class LeadStatus
{
    public const NEW = 'new';
    public const NEEDS_INFORMATION = 'needs_information';
    public const QUALIFIED = 'qualified';
    public const CONSULTATION_REQUESTED = 'consultation_requested';
    public const CONSULTATION_SCHEDULED = 'consultation_scheduled';
    public const ESTIMATE_DRAFT = 'estimate_draft';
    public const ON_HOLD = 'on_hold';
    public const DECLINED = 'declined';
    public const CANCELLED = 'cancelled';
    public const CONVERTED = 'converted'; // handed to the estimate/project pipeline

    public const REQUIRES_REASON = [self::ON_HOLD, self::DECLINED, self::CANCELLED];

    private const TRANSITIONS = [
        self::NEW => [self::NEEDS_INFORMATION, self::QUALIFIED, self::DECLINED, self::CANCELLED, self::ON_HOLD],
        self::NEEDS_INFORMATION => [self::QUALIFIED, self::DECLINED, self::CANCELLED, self::ON_HOLD],
        self::QUALIFIED => [self::CONSULTATION_REQUESTED, self::ESTIMATE_DRAFT, self::DECLINED, self::CANCELLED, self::ON_HOLD],
        self::CONSULTATION_REQUESTED => [self::CONSULTATION_SCHEDULED, self::CANCELLED, self::ON_HOLD],
        self::CONSULTATION_SCHEDULED => [self::ESTIMATE_DRAFT, self::CANCELLED, self::ON_HOLD],
        self::ESTIMATE_DRAFT => [self::CONVERTED, self::CANCELLED, self::ON_HOLD],
        self::ON_HOLD => [self::NEW, self::NEEDS_INFORMATION, self::QUALIFIED, self::CANCELLED],
        self::DECLINED => [],
        self::CANCELLED => [],
        self::CONVERTED => [],
    ];

    public const LABELS = [
        self::NEW => 'New', self::NEEDS_INFORMATION => 'Needs information', self::QUALIFIED => 'Qualified',
        self::CONSULTATION_REQUESTED => 'Consultation requested', self::CONSULTATION_SCHEDULED => 'Consultation scheduled',
        self::ESTIMATE_DRAFT => 'Estimate draft', self::ON_HOLD => 'On hold', self::DECLINED => 'Declined',
        self::CANCELLED => 'Cancelled', self::CONVERTED => 'Converted to project',
    ];

    /** @return array<string, string> allowed next states with labels */
    public static function nextOptions(string $from): array
    {
        return array_intersect_key(self::LABELS, array_flip(self::TRANSITIONS[$from] ?? []));
    }

    public static function canTransition(string $from, string $to): bool
    {
        return in_array($to, self::TRANSITIONS[$from] ?? [], true);
    }

    /** @return string[] */
    public static function all(): array
    {
        return array_keys(self::TRANSITIONS);
    }
}
