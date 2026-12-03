<?php

namespace App\Http\Controllers;

use App\Models\BiosecurityCheck;
use App\Models\FarmAlert;
use App\Models\HealthReport;
use App\Models\PigMovement;
use App\Models\Pen;
use App\Models\PigBatch;
use App\Models\SpaceStandard;
use App\Models\User;
use App\Support\AsfCases;
use App\Support\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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
        $data = $r->validate([
            'stage' => 'required|in:' . implode(',', array_keys(HealthReport::ASF_STAGES)),
            'note' => 'nullable|string|max:500',
        ]);
        abort_if($report->asf_status === null, 422, 'This report was not flagged as ASF by the farmer.');

        AsfCases::record($report, $data['stage'], $data['note'] ?? null, $r->user());

        return back()->with('ok', 'Case updated: ' . HealthReport::ASF_STAGES[$data['stage']] . '.');
    }

    public function asfCase(HealthReport $report)
    {
        abort_if($report->asf_status === null, 404);
        $report->load(['user', 'events.user', 'pen']);

        // movements in and out of this farm from 30 days before the report: for tracing
        $movements = PigMovement::where('user_id', $report->user_id)
            ->whereDate('moved_on', '>=', $report->reported_on->copy()->subDays(30))
            ->orderByDesc('moved_on')->get();

        $alerted = FarmAlert::where('report_id', $report->id)->where('type', 'asf_confirmed')->count();

        return view('admin.asf_case', ['r' => $report, 'movements' => $movements, 'alerted' => $alerted, 's' => Setting::asf()]);
    }

    private function asfQuery(Request $r)
    {
        $year = (int) ($r->input('year') ?: now()->format('Y'));

        return HealthReport::with('user')->whereNotNull('asf_status')
            ->whereYear('reported_on', $year)
            ->when($r->filled('month'), fn ($q) => $q->whereMonth('reported_on', (int) $r->input('month')))
            ->when($r->filled('barangay'), fn ($q) => $q->where('barangay', 'like', '%' . $r->input('barangay') . '%'))
            ->orderBy('reported_on');
    }

    public function asfReport(Request $r)
    {
        $cases = $this->asfQuery($r)->get();
        $counted = $cases->where('asf_status', '!=', 'ruled_out');
        $byBarangay = $counted->groupBy(fn ($c) => Str::title(trim($c->barangay)))->map(fn ($rows, $name) => [
            'name' => $name, 'cases' => $rows->count(), 'confirmed' => $rows->where('asf_status', 'confirmed')->count(),
            'affected' => (int) $rows->sum('pigs_affected'), 'dead' => (int) $rows->sum('pigs_dead'),
        ])->sortByDesc('cases')->values();

        return view('admin.asf_report', [
            'cases' => $cases, 'byBarangay' => $byBarangay,
            'totals' => [
                'confirmed' => $cases->where('asf_status', 'confirmed')->count(),
                'suspected' => $cases->where('asf_status', 'suspected')->count(),
                'ruled_out' => $cases->where('asf_status', 'ruled_out')->count(),
                'affected' => (int) $counted->sum('pigs_affected'),
                'dead' => (int) $counted->sum('pigs_dead'),
            ],
            'years' => HealthReport::whereNotNull('asf_status')->pluck('reported_on')->map(fn ($d) => (int) $d->format('Y'))->push((int) now()->format('Y'))->unique()->sortDesc()->values(),
        ]);
    }

    /** Excel-friendly CSV. Contains farm names and exact coordinates: administrators only. */
    public function asfExport(Request $r)
    {
        $cases = $this->asfQuery($r)->get();
        $safe = fn ($v) => is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v; // stop spreadsheet formula injection
        $name = 'asf-cases-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($cases, $safe) {
            $o = fopen('php://output', 'w');
            fwrite($o, "\xEF\xBB\xBF");
            fputcsv($o, ['Farm code', 'Farm name', 'Owner', 'Phone', 'Barangay', 'Date reported', 'ASF status', 'Case stage', 'Pigs affected', 'Pigs dead', 'Latitude', 'Longitude', 'Report status', 'Last updated']);
            foreach ($cases as $c) {
                fputcsv($o, array_map($safe, [
                    $c->user->farm_code, $c->user->farm_name, $c->user->name, $c->user->phone, $c->barangay,
                    $c->reported_on->format('Y-m-d'), $c->asfLabel(), $c->stageLabel(), $c->pigs_affected, $c->pigs_dead,
                    $c->latitude, $c->longitude, $c->status, $c->updated_at?->format('Y-m-d H:i'),
                ]));
            }
            fclose($o);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function biosecurity()
    {
        $latest = BiosecurityCheck::with('user')->whereIn('id', BiosecurityCheck::selectRaw('max(id)')->groupBy('user_id'))
            ->orderBy('score')->get();
        $never = User::where('role', '!=', 'admin')->whereNotIn('id', $latest->pluck('user_id'))->get();

        return view('admin.biosecurity', compact('latest', 'never'));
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
