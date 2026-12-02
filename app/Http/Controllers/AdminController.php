<?php

namespace App\Http\Controllers;

use App\Models\HealthReport;
use App\Models\Pen;
use App\Models\PigBatch;
use App\Models\SpaceStandard;
use App\Models\User;
use App\Support\Setting;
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
            'asf' => HealthReport::whereIn('asf_status', ['confirmed', 'suspected'])->where('status', 'open')->count(),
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
            ->when($r->asf, fn ($q) => $q->whereNotNull('asf_status'))
            ->latest()->take(200)->get();

        return view('admin.reports', compact('reports'));
    }

    public function resolve(HealthReport $report)
    {
        $report->update(['status' => 'resolved']);
        return back()->with('ok', 'Report marked resolved.');
    }

    public function setAsf(Request $r, HealthReport $report)
    {
        $data = $r->validate(['asf_status' => 'required|in:suspected,confirmed,ruled_out']);
        abort_if($report->asf_status === null, 422, 'This report was not flagged as ASF by the farmer.');

        $report->update(['asf_status' => $data['asf_status']]);

        return back()->with('ok', 'ASF status set to ' . strtolower(HealthReport::ASF_STATUSES[$data['asf_status']]) . '.');
    }

    public function standards()
    {
        return view('admin.standards', [
            'rows' => SpaceStandard::all()->sortBy('space_per_pig'),
            'asf' => Setting::asf(),
        ]);
    }

    public function saveAsfSettings(Request $r)
    {
        $d = $r->validate([
            'red_km' => 'required|numeric|min:0.1|max:50',
            'watch_km' => 'required|numeric|gte:red_km|max:100',
            'moderate_min' => 'required|integer|min:1|max:1000',
            'high_min' => 'required|integer|gt:moderate_min|max:5000',
        ]);
        foreach ($d as $k => $v) {
            Setting::set('asf.' . $k, $v);
        }

        return back()->with('ok', 'ASF map settings saved.');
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
