<?php

namespace App\Support;

use App\Models\Service;

/** Reads the guided questions in config/planner.php and turns stored answers back into labels. */
final class Planner
{
    /** @return array{measure: string, questions: array<int, array>} */
    public static function forService(?string $slug): array
    {
        return config("planner.{$slug}") ?? ['measure' => 'wall', 'questions' => []];
    }

    /**
     * Keep only answers that are valid for this service; returns null when nothing usable remains.
     *
     * @return array<string, string|array<int, string>>|null
     */
    public static function clean(?string $slug, array $answers): ?array
    {
        $clean = [];
        foreach (self::forService($slug)['questions'] as $q) {
            $given = $answers[$q['key']] ?? null;
            if ($given === null || $given === '' || $given === []) {
                continue;
            }
            $valid = array_map('strval', array_keys($q['options'])); // numeric keys like '36' become ints in PHP arrays
            if (! empty($q['multiple'])) {
                $vals = array_values(array_intersect(array_map('strval', (array) $given), $valid));
                if ($vals) {
                    $clean[$q['key']] = $vals;
                }
            } elseif (is_string($given) && in_array((string) $given, $valid, true)) {
                $clean[$q['key']] = $given;
            }
        }

        return $clean ?: null;
    }

    /**
     * Invalid values for a service (used by validation).
     *
     * @return string[] question keys with values that are not offered
     */
    public static function invalidKeys(?string $slug, array $answers): array
    {
        $bad = [];
        $questions = collect(self::forService($slug)['questions'])->keyBy('key');
        foreach ($answers as $key => $given) {
            if ($given === null || $given === '' || $given === []) {
                continue;
            }
            $q = $questions->get($key);
            if (! $q) {
                continue; // answers for another service are ignored, not errors
            }
            $valid = array_map('strval', array_keys($q['options'])); // numeric keys like '36' become ints in PHP arrays
            $vals = array_map('strval', (array) $given);
            if ((empty($q['multiple']) && count($vals) > 1) || array_diff($vals, $valid)) {
                $bad[] = $key;
            }
        }

        return $bad;
    }

    /** @return array<string, string> question label => readable answer */
    public static function describe(?Service $service, ?array $answers): array
    {
        $out = [];
        foreach (self::forService($service?->slug)['questions'] as $q) {
            if (! isset($answers[$q['key']])) {
                continue;
            }
            $labels = array_map(fn ($v) => $q['options'][$v]['label'] ?? $v, (array) $answers[$q['key']]);
            $out[$q['label']] = implode(', ', $labels);
        }

        return $out;
    }

    public static function describeMeasurements(?array $m): ?string
    {
        if (! $m) {
            return null;
        }
        if (! empty($m['unsure'])) {
            return 'Customer is not sure yet';
        }
        $parts = [];
        foreach (['width_in' => 'wide', 'height_in' => 'high', 'depth_in' => 'deep'] as $k => $word) {
            if (! empty($m[$k])) {
                $in = (float) $m[$k];
                $parts[] = self::feetInches($in)." {$word}";
            }
        }

        return $parts ? implode(' × ', $parts) : null;
    }

    private static function feetInches(float $inches): string
    {
        $ft = intdiv((int) round($inches), 12);
        $in = (int) round($inches) % 12;

        return $ft ? ($in ? "{$ft}′ {$in}″" : "{$ft}′") : "{$in}″";
    }
}
