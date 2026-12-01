<?php

namespace App\Http\Controllers;

use App\Models\BeddingLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BeddingLogController extends Controller
{
    public function index(Request $r)
    {
        $q = auth()->user()->pens()->pluck('id');
        $logs = BeddingLog::with('pen')->whereIn('pen_id', $q)
            ->when($r->pen, fn ($x) => $x->where('pen_id', $r->pen))
            ->latest('logged_at')->latest('id')->take(100)->get();

        return view('bedding.index', ['logs' => $logs, 'pens' => auth()->user()->pens]);
    }

    public function create(Request $r)
    {
        return view('bedding.create', ['pens' => auth()->user()->pens, 'selected' => $r->pen]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'pen_id' => ['required', Rule::exists('pens', 'id')->where('user_id', auth()->id())],
            'logged_at' => 'required|date',
            'depth_cm' => 'required|integer|min:0|max:100',
            'moisture' => 'required|in:dry,good,wet',
            'temperature_c' => 'nullable|numeric|min:0|max:80',
            'action' => 'required|in:none,turned,added,replaced',
            'notes' => 'nullable|string|max:1000',
        ]);
        $r->user()->hasMany(BeddingLog::class)->create($data);

        return redirect()->route('bedding.index', ['pen' => $data['pen_id']])->with('ok', 'Bedding log saved.');
    }

    public function destroy(BeddingLog $bedding)
    {
        abort_unless($bedding->user_id === auth()->id(), 403);
        $bedding->delete();

        return back()->with('ok', 'Log deleted.');
    }
}
