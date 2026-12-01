<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $pens = $user->pens()->with('batches')->get();

        $alerts = [];
        foreach ($pens as $pen) {
            if ($pen->fit_status === 'overcrowded') {
                $alerts[] = ['pen' => $pen, 'text' => "Overcrowded: {$pen->pig_count} pigs, room for {$pen->capacity}"];
            }
            if ($msg = $pen->beddingAlert()) {
                $alerts[] = ['pen' => $pen, 'text' => $msg];
            }
        }

        $stats = [
            'pens' => $pens->count(),
            'pigs' => $pens->sum('pig_count'),
            'overcrowded' => $pens->where('fit_status', 'overcrowded')->count(),
            'open_reports' => $user->healthReports()->where('status', 'open')->count(),
        ];

        $reports = $user->healthReports()->latest()->take(5)->get();

        return view('dashboard', compact('pens', 'stats', 'alerts', 'reports'));
    }
}
