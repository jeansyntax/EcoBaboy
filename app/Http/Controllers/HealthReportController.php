<?php

namespace App\Http\Controllers;

use App\Models\HealthReport;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HealthReportController extends Controller
{
    public function index()
    {
        $reports = auth()->user()->healthReports()->with('pen')->latest()->get();
        return view('health.index', compact('reports'));
    }

    public function create()
    {
        return view('health.create', ['pens' => auth()->user()->pens, 'symptoms' => HealthReport::SYMPTOMS]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'pen_id' => ['nullable', Rule::exists('pens', 'id')->where('user_id', auth()->id())],
            'reported_on' => 'required|date',
            'barangay' => 'required|string|max:120',
            'symptoms' => 'nullable|array',
            'symptoms.*' => 'in:' . implode(',', array_keys(HealthReport::SYMPTOMS)),
            'pigs_affected' => 'required|integer|min:1|max:500',
            'pigs_dead' => 'required|integer|min:0|max:500',
            'notes' => 'nullable|string|max:1000',
            'asf_suspected' => 'nullable|boolean',
            // the farm pin is only asked for (and only kept) when ASF is suspected
            'latitude' => ['nullable', 'required_if:asf_suspected,1', 'numeric', 'between:4,22'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:116,128'],
        ], [
            'latitude.required_if' => 'Tap the map to mark where your farm is, so the ASF report can be placed.',
            'longitude.required_with' => 'Tap the map to mark where your farm is, so the ASF report can be placed.',
        ]);

        $asf = $r->boolean('asf_suspected');
        $data['asf_status'] = $asf ? 'suspected' : null;
        if (! $asf) {
            unset($data['latitude'], $data['longitude']);
        }
        unset($data['asf_suspected']);

        $data['symptoms'] = $data['symptoms'] ?? [];
        $data['severity'] = HealthReport::severityFor($data['symptoms'], (int) $data['pigs_dead']);
        $report = $r->user()->healthReports()->create($data);
        if ($asf) {
            \App\Support\AsfCases::open($report);
            // remember the farm location (private) so alerts can reach this farm too
            if (! $r->user()->hasLocation()) {
                $r->user()->update(['latitude' => $data['latitude'], 'longitude' => $data['longitude']]);
            }
        }

        if ($asf) {
            $msg = 'Report saved and marked as suspected ASF. Separate the sick pigs, stop the movement of pigs, pork and visitors, and contact your municipal agriculture office or the BAI right away.';
        } elseif ($data['severity'] === 'urgent') {
            $msg = 'Report saved. URGENT: separate the sick pigs, stop animal and visitor movement, and contact your municipal vet or BAI right away.';
        } else {
            $msg = 'Report saved. Watch the pigs and contact your vet if signs get worse.';
        }

        return redirect()->route('health.index')->with($asf || $data['severity'] === 'urgent' ? 'warn' : 'ok', $msg);
    }
}
