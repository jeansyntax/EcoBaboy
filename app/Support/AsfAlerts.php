<?php

namespace App\Support;

use App\Models\FarmAlert;
use App\Models\HealthReport;
use App\Models\User;

/**
 * Early warning. Messages only name the anonymous case code and the zone the
 * receiving farm is in, never the infected farm's name or exact distance.
 */
class AsfAlerts
{
    public static function confirmed(HealthReport $r): int
    {
        $r->loadMissing('user');
        $s = Setting::asf();
        $code = $r->user->farm_code;
        $sent = 0;

        foreach (User::where('id', '!=', $r->user_id)->where('role', '!=', 'admin')->get() as $u) {
            $zone = null;
            if ($u->hasLocation() && $r->latitude !== null && $r->longitude !== null) {
                $d = Geo::km($u->latitude, $u->longitude, $r->latitude, $r->longitude);
                $zone = $d <= $s['red_km'] ? 'quarantine' : ($d <= $s['watch_km'] ? 'watch' : null);
            }
            if (! $zone && filled($u->barangay) && mb_strtolower(trim($u->barangay)) === mb_strtolower(trim($r->barangay))) {
                $zone = 'barangay';
            }
            if (! $zone) {
                continue;
            }

            [$title, $body] = match ($zone) {
                'quarantine' => ['ASF confirmed inside your quarantine radius',
                    "Case {$code} was confirmed within {$s['red_km']} km of your farm. Stop moving pigs, pork and people on and off the farm, disinfect, and contact your municipal agriculture office or the BAI now."],
                'watch' => ['ASF confirmed near your farm',
                    "Case {$code} was confirmed within {$s['watch_km']} km of your farm. Limit visitors, disinfect at the gate, check your pigs every day and report sick pigs right away."],
                default => ['ASF confirmed in your barangay',
                    "Case {$code} was confirmed in {$r->barangay}. Tighten biosecurity, limit visitors and report any sick pigs right away."],
            };

            $a = FarmAlert::firstOrCreate(
                ['user_id' => $u->id, 'report_id' => $r->id, 'type' => 'asf_confirmed'],
                ['title' => $title, 'body' => $body, 'url' => route('asf.map')]
            );
            $sent += $a->wasRecentlyCreated ? 1 : 0;
        }

        return $sent;
    }

    public static function suspected(HealthReport $r): void
    {
        $r->loadMissing('user');
        foreach (User::where('role', 'admin')->get() as $a) {
            FarmAlert::firstOrCreate(
                ['user_id' => $a->id, 'report_id' => $r->id, 'type' => 'asf_suspected'],
                [
                    'title' => "New suspected ASF report: {$r->user->farm_code}",
                    'body' => "{$r->barangay}: {$r->pigs_affected} pigs affected, {$r->pigs_dead} dead. Please inspect and update the case.",
                    'url' => route('admin.asf.case', $r),
                ]
            );
        }
    }
}
