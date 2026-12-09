<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\ServiceArea;

/**
 * Deterministic 0–100 fit score from service fit, geography, budget, timing and photos (spec §6).
 * Uses no personal traits. The owner can override it with a reason.
 */
class LeadScorer
{
    /** @return array{score: int, parts: array<string, int>} */
    public function score(Lead $lead): array
    {
        $tier = ServiceArea::where('published', true)->get()
            ->first(fn ($a) => in_array($lead->zip, $a->zips ?? [], true))?->tier;

        $parts = [
            'service' => $lead->service_id ? ($lead->service?->featured ? 20 : 15) : 8,
            'geography' => match ($tier) { 'primary' => 30, 'selective' => 18, 'approval' => 8, default => $lead->outside_service_area ? 0 : 12 },
            'budget' => match ($lead->budget_band) { '15k_plus', '7k_15k' => 25, '3k_7k' => 18, 'unsure' => 10, 'under_3k' => 6, default => 8 },
            'timing' => match ($lead->timing) { '1_3_months' => 15, '3_6_months' => 12, 'asap' => 10, 'flexible' => 6, default => 6 },
            'photos' => $lead->attachments()->exists() ? 10 : 0,
        ];

        return ['score' => min(100, array_sum($parts)), 'parts' => $parts];
    }
}
