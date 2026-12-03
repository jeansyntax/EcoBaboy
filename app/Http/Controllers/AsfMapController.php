<?php

namespace App\Http\Controllers;

use App\Models\HealthReport;
use App\Support\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AsfMapController extends Controller
{
    public function index()
    {
        $years = HealthReport::whereNotNull('asf_status')->distinct()->pluck('reported_on')
            ->map(fn ($d) => (int) substr((string) $d, 0, 4))->push((int) now()->format('Y'))->unique()->sortDesc()->values();

        return view('asf.map', ['years' => $years, 'settings' => Setting::asf()]);
    }

    /**
     * JSON feed for the map. Admins see exact pins and farm names. Everyone else
     * sees their own farm exactly and other farms only as approximate (~1 km) points.
     */
    public function data(Request $r)
    {
        $viewer = $r->user();
        $isAdmin = $viewer->isAdmin();
        $settings = Setting::asf();

        $year = (int) ($r->input('year') ?: now()->format('Y'));
        $month = $r->filled('month') ? (int) $r->input('month') : null;
        $status = in_array($r->input('status'), ['confirmed', 'suspected', 'ruled_out'], true) ? $r->input('status') : null;
        $showClosed = $r->boolean('closed');

        $reports = HealthReport::with('user:id,farm_code')
            ->whereNotNull('asf_status')->whereNotNull('latitude')->whereNotNull('longitude')
            ->whereYear('reported_on', $year)
            ->when($month, fn ($q) => $q->whereMonth('reported_on', $month))
            ->when($status, fn ($q) => $q->where('asf_status', $status), fn ($q) => $q->where('asf_status', '!=', 'ruled_out'))
            ->when(! $showClosed, fn ($q) => $q->where('status', 'open'))
            ->latest('reported_on')->get();

        $features = $reports->map(function (HealthReport $c) use ($viewer, $isAdmin) {
            $mine = $c->user_id === $viewer->id;
            $exact = $isAdmin || $mine;
            $lat = $exact ? $c->latitude : round($c->latitude, 2);
            $lng = $exact ? $c->longitude : round($c->longitude, 2);

            return [
                'type' => 'Feature',
                'geometry' => ['type' => 'Point', 'coordinates' => [$lng, $lat]],
                'properties' => [
                    'id' => $c->id,
                    'barangay' => $c->barangay,
                    'asf_status' => $c->asf_status,
                    'label' => $c->asfLabel(),
                    'date' => $c->reported_on->format('M d, Y'),
                    'pigs_affected' => $c->pigs_affected,
                    'pigs_dead' => $c->pigs_dead,
                    'closed' => $c->status !== 'open',
                    'mine' => $mine,
                    'approx' => ! $exact,
                    'code' => $c->user->farm_code,
                    'stage' => $c->stageLabel(),
                ],
            ];
        })->values();

        // barangay summary: confirmed + suspected only (ruled-out cases never count)
        $counted = $reports->whereIn('asf_status', ['confirmed', 'suspected']);
        $barangays = $counted->groupBy(fn ($c) => Str::title(trim($c->barangay)))->map(function ($rows, $name) use ($settings) {
            $n = $rows->count();

            return [
                'name' => $name,
                'cases' => $n,
                'confirmed' => $rows->where('asf_status', 'confirmed')->count(),
                'pigs_dead' => (int) $rows->sum('pigs_dead'),
                'risk' => $n >= $settings['high_min'] ? 'high' : ($n >= $settings['moderate_min'] ? 'moderate' : 'low'),
            ];
        })->sortByDesc('cases')->values();

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features,
            'barangays' => $barangays,
            'settings' => $settings,
            'stats' => [
                'confirmed' => $counted->where('asf_status', 'confirmed')->count(),
                'suspected' => $counted->where('asf_status', 'suspected')->count(),
                'barangays' => $barangays->count(),
                'high_risk' => $barangays->where('risk', 'high')->count(),
            ],
        ])->header('Cache-Control', 'no-store');
    }
}
