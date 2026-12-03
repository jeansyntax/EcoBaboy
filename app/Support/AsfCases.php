<?php

namespace App\Support;

use App\Models\AsfCaseEvent;
use App\Models\HealthReport;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AsfCases
{
    /** stage => resulting asf_status (null keeps the current one) */
    public const STATUS = [
        'reported' => 'suspected',
        'inspected' => 'suspected',
        'sample_sent' => 'suspected',
        'confirmed' => 'confirmed',
        'quarantined' => 'confirmed',
        'cleared' => null,
        'ruled_out' => 'ruled_out',
    ];

    public static function record(HealthReport $r, string $stage, ?string $note, ?User $actor): void
    {
        abort_unless(array_key_exists($stage, self::STATUS), 422, 'Unknown stage.');
        $before = $r->asf_status;

        DB::transaction(function () use ($r, $stage, $note, $actor) {
            $r->forceFill(['asf_stage' => $stage, 'asf_status' => self::STATUS[$stage] ?? $r->asf_status]);
            if (in_array($stage, ['cleared', 'ruled_out'], true)) {
                $r->status = 'resolved';
            } elseif ($r->status === 'resolved') {
                $r->status = 'open';
            }
            $r->save();
            AsfCaseEvent::create(['health_report_id' => $r->id, 'user_id' => $actor?->id, 'stage' => $stage, 'note' => $note]);
        });

        if ($r->asf_status === 'confirmed' && $before !== 'confirmed') {
            AsfAlerts::confirmed($r);
        }
    }

    /** Called when a farmer files a report flagged as suspected ASF. */
    public static function open(HealthReport $r): void
    {
        $r->forceFill(['asf_stage' => 'reported'])->save();
        AsfCaseEvent::create(['health_report_id' => $r->id, 'user_id' => $r->user_id, 'stage' => 'reported', 'note' => 'Reported by the farm.']);
        AsfAlerts::suspected($r);
    }
}
