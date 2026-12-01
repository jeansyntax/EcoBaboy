<?php

namespace App\Http\Controllers;

use App\Models\HealthReport;
use App\Models\Pen;
use App\Models\PigBatch;
use App\Models\SpaceStandard;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $pens = Pen::with('batches')->get();
        $stats = [
            'farmers' => User::where('role', 'farmer')->count(),
            'pens' => $pens->count(),
            'pigs' => (int) PigBatch::where('status', 'active')->sum('head_count'),
            'overcrowded' => $pens->where('fit_status', 'overcrowded')->count(),
            'open' => HealthReport::where('status', 'open')->count(),
        ];
        $byBarangay = HealthReport::where('status', 'open')
            ->selectRaw('barangay, count(*) as reports, sum(pigs_affected) as affected, sum(pigs_dead) as dead')
            ->groupBy('barangay')->orderByDesc('reports')->get();
        $urgent = HealthReport::with('user')->where('status', 'open')->where('severity', 'urgent')->latest()->take(5)->get();

        return view('admin.index', compact('stats', 'byBarangay', 'urgent'));
    }

    public function reports(Request $r)
    {
        $reports = HealthReport::with(['user', 'pen'])
            ->when($r->status, fn ($q) => $q->where('status', $r->status))
            ->when($r->barangay, fn ($q) => $q->where('barangay', 'like', '%' . $r->barangay . '%'))
            ->latest()->take(200)->get();

        return view('admin.reports', compact('reports'));
    }

    public function resolve(HealthReport $report)
    {
        $report->update(['status' => 'resolved']);
        return back()->with('ok', 'Report marked resolved.');
    }

    public function standards()
    {
        return view('admin.standards', ['rows' => SpaceStandard::all()->sortBy('space_per_pig')]);
    }

    public function saveStandards(Request $r)
    {
        $r->validate([
            's.*.label' => 'required|string|max:80',
            's.*.weight_range' => 'nullable|string|max:40',
            's.*.space' => 'required|numeric|min:0.1|max:10',
        ]);
        foreach ($r->input('s', []) as $stage => $v) {
            SpaceStandard::where('stage', $stage)->update([
                'label' => $v['label'], 'weight_range' => $v['weight_range'] ?? null, 'space_per_pig' => $v['space'],
            ]);
        }

        return back()->with('ok', 'Space standards updated.');
    }
}
