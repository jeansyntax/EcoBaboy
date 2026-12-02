<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tiny key/value settings store (table: settings). Admin-editable values live
 * here; the defaults below are only starting points.
 */
class Setting
{
    public const DEFAULTS = [
        'asf.red_km' => 1,        // quarantine radius around a confirmed farm (DA Admin Circular No. 11, s. 2019)
        'asf.watch_km' => 3,      // wider watch ring, starting value only
        'asf.moderate_min' => 3,  // cases in a barangay for "moderate" risk
        'asf.high_min' => 6,      // cases in a barangay for "high" risk
    ];

    public static function get(string $key, $default = null)
    {
        $fallback = $default ?? (self::DEFAULTS[$key] ?? null);
        if (! Schema::hasTable('settings')) {
            return $fallback;
        }
        $value = DB::table('settings')->where('key', $key)->value('value');

        return $value === null ? $fallback : $value;
    }

    public static function set(string $key, $value): void
    {
        DB::table('settings')->updateOrInsert(
            ['key' => $key],
            ['value' => (string) $value, 'updated_at' => now(), 'created_at' => now()]
        );
    }

    public static function asf(): array
    {
        return [
            'red_km' => (float) self::get('asf.red_km'),
            'watch_km' => (float) self::get('asf.watch_km'),
            'moderate_min' => (int) self::get('asf.moderate_min'),
            'high_min' => (int) self::get('asf.high_min'),
        ];
    }
}
