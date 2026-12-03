<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthReport extends Model
{
    protected $fillable = ['user_id', 'pen_id', 'reported_on', 'barangay', 'latitude', 'longitude', 'symptoms', 'pigs_affected', 'pigs_dead', 'severity', 'status', 'asf_status', 'asf_stage', 'notes'];

    protected $casts = ['symptoms' => 'array', 'reported_on' => 'date', 'latitude' => 'float', 'longitude' => 'float'];

    public const ASF_STATUSES = [
        'suspected' => 'Suspected',
        'confirmed' => 'Confirmed',
        'ruled_out' => 'Ruled out',
    ];

    /** Workflow stages an administrator moves an ASF case through. */
    public const ASF_STAGES = [
        'reported' => 'Reported',
        'inspected' => 'Inspected by technician',
        'sample_sent' => 'Sample sent to lab',
        'confirmed' => 'Confirmed',
        'quarantined' => 'Quarantined',
        'cleared' => 'Cleared (case closed)',
        'ruled_out' => 'Ruled out',
    ];

    public const SYMPTOMS = [
        'fever' => 'High fever or shivering',
        'not_eating' => 'Not eating',
        'red_skin' => 'Red or purple skin patches',
        'bleeding' => 'Bleeding from nose or anus',
        'diarrhea' => 'Diarrhea or vomiting',
        'cough' => 'Coughing or hard breathing',
        'weak' => 'Weak, cannot stand',
    ];

    public function asfLabel(): ?string
    {
        return self::ASF_STATUSES[$this->asf_status] ?? null;
    }

    public function stageLabel(): ?string
    {
        return self::ASF_STAGES[$this->asf_stage] ?? null;
    }

    public function events()
    {
        return $this->hasMany(AsfCaseEvent::class)->latest('id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pen()
    {
        return $this->belongsTo(Pen::class);
    }

    # simple triage rules, not a diagnosis
    public static function severityFor(array $symptoms, int $dead): string
    {
        $red = array_intersect($symptoms, ['red_skin', 'bleeding']);
        if ($dead > 0 || $red || (in_array('fever', $symptoms) && in_array('not_eating', $symptoms))) {
            return 'urgent';
        }
        return count($symptoms) >= 2 ? 'watch' : 'low';
    }
}
