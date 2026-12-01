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
        ]);

        $data['symptoms'] = $data['symptoms'] ?? [];
        $data['severity'] = HealthReport::severityFor($data['symptoms'], (int) $data['pigs_dead']);
        $r->user()->healthReports()->create($data);

        $msg = $data['severity'] === 'urgent'
            ? 'Report saved. URGENT: separate the sick pigs, stop animal and visitor movement, and contact your municipal vet or BAI right away.'
            : 'Report saved. Watch the pigs and contact your vet if signs get worse.';

        return redirect()->route('health.index')->with($data['severity'] === 'urgent' ? 'warn' : 'ok', $msg);
    }
}
