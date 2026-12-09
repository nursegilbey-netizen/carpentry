<?php

namespace App\Support;

use App\Models\Service;

/** Reads the guided questions in config/planner.php and turns stored answers back into labels. */
final class Planner
{
    public const MAX_MEASURE_ITEMS = 6;

    private const FIELD_DEFAULTS = [
        'room' => ['length' => 'Length', 'width' => 'Width', 'height' => 'Ceiling height'],
        'piece' => ['width' => 'Width', 'height' => 'Height', 'depth' => 'Depth'],
    ];

    /** @return array{measure: array, questions: array<int, array>} */
    public static function forService(?string $slug): array
    {
        return config("planner.{$slug}") ?? ['measure' => ['mode' => 'piece', 'item' => 'Area'], 'questions' => []];
    }

    /**
     * What to measure for a service, with field labels resolved.
     *
     * @return array{mode: string, item: string, multiple: bool, max: int, add_label: ?string, fields: array<string, string>}
     */
    public static function measureFor(?string $slug): array
    {
        $m = self::forService($slug)['measure'];
        $fields = [];
        foreach (self::FIELD_DEFAULTS[$m['mode']] ?? [] as $key => $label) {
            $override = $m['fields'][$key] ?? null;
            if ($override !== false) {
                $fields[$key] = $override ?? $label;
            }
        }

        $multiple = (bool) ($m['multiple'] ?? false);

        return ['mode' => $m['mode'], 'item' => $m['item'] ?? 'Area', 'multiple' => $multiple,
            'max' => $multiple ? min(self::MAX_MEASURE_ITEMS, (int) ($m['max'] ?? self::MAX_MEASURE_ITEMS)) : 1,
            'add_label' => $m['add_label'] ?? null, 'fields' => $fields];
    }

    /**
     * Turns posted m[i][field][ft|in] into stored measurements.
     *
     * @return array{unsure: true}|array{items: array<int, array>}|null
     */
    public static function parseMeasurements(?string $slug, array $posted, bool $unsure): ?array
    {
        if ($unsure) {
            return ['unsure' => true];
        }
        $cfg = self::measureFor($slug);
        if ($cfg['mode'] === 'none') {
            return null;
        }
        $items = [];
        foreach (array_slice(array_values($posted), 0, $cfg['max']) as $i => $row) {
            $item = [];
            foreach (array_keys($cfg['fields']) as $f) {
                $ft = $row[$f]['ft'] ?? null;
                $in = $row[$f]['in'] ?? null;
                if (($ft === null || $ft === '') && ($in === null || $in === '')) {
                    continue;
                }
                $total = round(((float) $ft) * 12 + (float) $in, 1);
                if ($total > 0) {
                    $item["{$f}_in"] = $total;
                }
            }
            if ($item) {
                $items[] = ['label' => $cfg['multiple'] ? "{$cfg['item']} ".($i + 1) : $cfg['item'], 'mode' => $cfg['mode']] + $item;
            }
        }

        return $items ? ['items' => $items] : null;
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
        $items = $m['items'] ?? [$m]; // older inquiries stored a single flat item
        $lines = [];
        foreach ($items as $item) {
            $words = ($item['mode'] ?? 'piece') === 'room'
                ? ['length_in' => 'long', 'width_in' => 'wide', 'height_in' => 'ceiling']
                : ['width_in' => 'wide', 'height_in' => 'high', 'depth_in' => 'deep'];
            $parts = [];
            foreach ($words as $k => $word) {
                if (! empty($item[$k])) {
                    $parts[] = self::feetInches((float) $item[$k])." {$word}";
                }
            }
            if ($parts) {
                $lines[] = (isset($item['label']) && count($items) > 1 ? $item['label'].': ' : (isset($item['label']) ? $item['label'].': ' : '')).implode(' × ', $parts);
            }
        }

        return $lines ? implode('; ', $lines) : null;
    }

    private static function feetInches(float $inches): string
    {
        $ft = intdiv((int) round($inches), 12);
        $in = (int) round($inches) % 12;

        return $ft ? ($in ? "{$ft}′ {$in}″" : "{$ft}′") : "{$in}″";
    }
}
