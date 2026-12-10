<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $guarded = ['id'];

    /** Business facts the owner can edit in the admin; they override config/gilbey.php. */
    public const EDITABLE = ['owner_first_name', 'email', 'phone', 'owner_notify_email', 'tagline', 'hours_note', 'response_note', 'insurance_statement',
        'header_logo', 'header_logo_size', 'header_subtext', 'footer_logo', 'home_hero_asset_id'];

    protected function casts(): array
    {
        return ['value' => 'json'];
    }

    /** @return array<string, mixed> */
    public static function overrides(): array
    {
        return Cache::rememberForever('settings:overrides', fn () => self::whereIn('key', self::EDITABLE)->pluck('value', 'key')->all());
    }

    public static function put(string $key, mixed $value, ?int $userId = null): void
    {
        self::updateOrCreate(['key' => $key], ['value' => $value, 'updated_by' => $userId]);
        Cache::forget('settings:overrides');
    }
}
