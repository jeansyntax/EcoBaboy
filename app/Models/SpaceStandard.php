<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpaceStandard extends Model
{
    protected $fillable = ['stage', 'label', 'weight_range', 'space_per_pig'];

    # stage => label, space, range (used by forms and the 3D simulator)
    public static function map(): array
    {
        $order = ['weaner' => 1, 'grower' => 2, 'finisher' => 3, 'sow' => 4];
        return static::all()
            ->sortBy(fn ($s) => $order[$s->stage] ?? 9)
            ->mapWithKeys(fn ($s) => [$s->stage => [
                'label' => $s->label,
                'space' => (float) $s->space_per_pig,
                'range' => $s->weight_range,
            ]])->all();
    }
}
