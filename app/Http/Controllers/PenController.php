<?php

namespace App\Http\Controllers;

use App\Models\Pen;
use App\Models\SpaceStandard;
use Illuminate\Http\Request;

class PenController extends Controller
{
    private function own(Pen $pen): void
    {
        abort_unless($pen->user_id === auth()->id() || auth()->user()->isAdmin(), 403);
    }

    private function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'length_m' => 'required|numeric|min:1|max:50',
            'width_m' => 'required|numeric|min:1|max:50',
            'stage' => 'required|in:weaner,grower,finisher,sow',
            'space_per_pig' => 'nullable|numeric|min:0.1|max:10',
            'notes' => 'nullable|string|max:1000',
        ];
    }

    public function index()
    {
        $pens = auth()->user()->pens()->with('batches')->latest()->get();
        return view('pens.index', compact('pens'));
    }

    public function create()
    {
        return view('pens.create', ['standards' => SpaceStandard::map()]);
    }

    public function store(Request $r)
    {
        $data = $r->validate($this->rules());
        $data['space_per_pig'] = $data['space_per_pig'] ?? (SpaceStandard::map()[$data['stage']]['space'] ?? 1);
        $pen = $r->user()->pens()->create($data);

        return redirect()->route('pens.show', $pen)->with('ok', 'Pen saved.');
    }

    public function show(Pen $pen)
    {
        $this->own($pen);
        $pen->load('batches');
        $logs = $pen->beddingLogs()->latest('logged_at')->take(5)->get();

        return view('pens.show', [
            'pen' => $pen,
            'logs' => $logs,
            'standards' => SpaceStandard::map(),
            'alert' => $pen->beddingAlert(),
        ]);
    }

    public function edit(Pen $pen)
    {
        $this->own($pen);
        return view('pens.edit', ['pen' => $pen, 'standards' => SpaceStandard::map()]);
    }

    public function update(Request $r, Pen $pen)
    {
        $this->own($pen);
        $data = $r->validate($this->rules());
        $data['space_per_pig'] = $data['space_per_pig'] ?? (SpaceStandard::map()[$data['stage']]['space'] ?? 1);
        $pen->update($data);

        return redirect()->route('pens.show', $pen)->with('ok', 'Pen updated.');
    }

    public function destroy(Pen $pen)
    {
        $this->own($pen);
        $pen->delete();

        return redirect()->route('pens.index')->with('ok', 'Pen deleted.');
    }
}
