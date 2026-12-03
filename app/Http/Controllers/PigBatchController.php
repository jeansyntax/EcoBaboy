<?php

namespace App\Http\Controllers;

use App\Models\PigBatch;
use App\Models\SpaceStandard;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PigBatchController extends Controller
{
    private function own(PigBatch $pig): void
    {
        abort_unless($pig->user_id === auth()->id(), 403);
    }

    private function rules(): array
    {
        return [
            'batch_name' => 'required|string|max:100',
            'pen_id' => ['nullable', Rule::exists('pens', 'id')->where('user_id', auth()->id())],
            'stage' => 'required|in:weaner,grower,finisher,sow',
            'head_count' => 'required|integer|min:1|max:500',
            'avg_weight_kg' => 'nullable|numeric|min:0|max:400',
            'date_in' => 'required|date',
            'status' => 'required|in:active,sold,died',
            'notes' => 'nullable|string|max:1000',
        ];
    }

    private function formData(): array
    {
        return ['pens' => auth()->user()->pens()->orderBy('name')->get(), 'standards' => SpaceStandard::map()];
    }

    public function index()
    {
        $batches = auth()->user()->batches()->with('pen')->latest('date_in')->get();
        return view('pigs.index', compact('batches'));
    }

    public function create()
    {
        return view('pigs.create', $this->formData());
    }

    public function store(Request $r)
    {
        $data = $r->validate($this->rules());
        $data['initial_head_count'] = $data['head_count'];
        $r->user()->batches()->create($data);
        return redirect()->route('pigs.index')->with('ok', 'Pig batch saved.');
    }

    public function edit(PigBatch $pig)
    {
        $this->own($pig);
        return view('pigs.edit', $this->formData() + ['pig' => $pig]);
    }

    public function update(Request $r, PigBatch $pig)
    {
        $this->own($pig);
        $pig->update($r->validate($this->rules()));
        return redirect()->route('pigs.index')->with('ok', 'Pig batch updated.');
    }

    public function destroy(PigBatch $pig)
    {
        $this->own($pig);
        $pig->delete();
        return redirect()->route('pigs.index')->with('ok', 'Pig batch deleted.');
    }
}
