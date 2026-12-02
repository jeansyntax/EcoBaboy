<?php

namespace App\Http\Controllers;

use App\Models\HealthReport;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $pens = $user->pens()->with('batches')->get();

        $alerts = [];
        foreach ($pens as $pen) {
            if ($pen->fit_status === 'overcrowded') {
                $alerts[] = ['pen' => $pen, 'text' => "Overcrowded: {$pen->pig_count} pigs, room for {$pen->capacity}", 'level' => 'bad'];
            }
            if ($msg = $pen->beddingAlert()) {
                $alerts[] = ['pen' => $pen, 'text' => $msg, 'level' => 'warn'];
            }
        }

        $totalPigs = (int) $pens->sum('pig_count');
        $totalCapacity = (int) $pens->sum('capacity');

        $stats = [
            'pens' => $pens->count(),
            'pigs' => $totalPigs,
            'capacity' => $totalCapacity,
            'utilization' => $totalCapacity > 0 ? (int) round($totalPigs / $totalCapacity * 100) : 0,
            'overcrowded' => $pens->where('fit_status', 'overcrowded')->count(),
            'open_reports' => $user->healthReports()->where('status', 'open')->count(),
        ];

        // Pen occupancy: pigs vs. recommended capacity for each pen
        $occupancy = $pens->map(function ($pen) {
            $cap = max($pen->capacity, 1);

            return [
                'pen' => $pen,
                'count' => $pen->pig_count,
                'capacity' => $pen->capacity,
                'pct' => min((int) round($pen->pig_count / $cap * 100), 100),
                'raw_pct' => (int) round($pen->pig_count / $cap * 100),
            ];
        });

        // Active pigs by growth stage (for the donut chart)
        $byStage = $user->batches()->where('status', 'active')
            ->selectRaw('stage, SUM(head_count) as total')
            ->groupBy('stage')->pluck('total', 'stage')
            ->map(fn ($n) => (int) $n)->filter()->sortDesc();

        $reports = $user->healthReports()->latest()->take(5)->get();

        // open ASF cases from other farms in the same barangay
        $asfNearby = filled($user->barangay)
            ? HealthReport::whereIn('asf_status', ['confirmed', 'suspected'])->where('status', 'open')
                ->where('user_id', '!=', $user->id)
                ->whereRaw('lower(trim(barangay)) = ?', [mb_strtolower(trim($user->barangay))])->count()
            : 0;

        return view('dashboard', compact('pens', 'stats', 'alerts', 'reports', 'occupancy', 'byStage', 'asfNearby'));
    }
}
