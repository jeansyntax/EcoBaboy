<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiosecurityCheck extends Model
{
    protected $fillable = ['user_id', 'week_of', 'answers', 'score'];

    protected $casts = ['answers' => 'array'];

    // keep week_of as a plain Y-m-d string so "this week" lookups match exactly
    protected function weekOf(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return \Illuminate\Database\Eloquent\Casts\Attribute::make(
            get: fn ($v) => $v ? \Carbon\Carbon::parse($v) : null,
            set: fn ($v) => $v ? \Carbon\Carbon::parse($v)->toDateString() : null,
        );
    }

    /** Common ASF biosecurity practices. Wording is plain on purpose. */
    public const QUESTIONS = [
        'footbath' => 'Boots or feet are disinfected at the farm gate, every time',
        'visitors' => 'Visitors are limited and written in a logbook',
        'no_swill' => 'Pigs are NOT fed kitchen leftovers or swill',
        'safe_feed' => 'Feed and water come from a safe, known source',
        'farm_clothes' => 'Workers use farm-only boots and clothes',
        'no_pork' => 'No pork or pork products were brought into the farm',
        'fence' => 'The farm is fenced and dogs, cats and wild animals are kept out',
        'isolation' => 'New or sick pigs are kept separate from the others',
        'pests' => 'Rats and flies were controlled this week',
        'disinfect' => 'Pens, tools and vehicles were disinfected this week',
    ];

    public static function weekStart($date = null): \Carbon\Carbon
    {
        return \Carbon\Carbon::parse($date ?? now())->startOfWeek();
    }

    public static function scoreFor(array $answers): int
    {
        $yes = collect(self::QUESTIONS)->keys()->filter(fn ($k) => ! empty($answers[$k]))->count();

        return (int) round($yes / count(self::QUESTIONS) * 100);
    }

    public static function rating(int $score): array
    {
        return $score >= 80 ? ['Good', 'comfortable'] : ($score >= 50 ? ['Fair', 'tight'] : ['Needs work', 'overcrowded']);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
