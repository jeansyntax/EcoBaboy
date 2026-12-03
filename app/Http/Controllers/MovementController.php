<?php

namespace App\Http\Controllers;

use App\Models\PigMovement;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MovementController extends Controller
{
    public function index()
    {
        $moves = PigMovement::with('batch')->where('user_id', auth()->id())->latest('moved_on')->latest('id')->take(200)->get();

        return view('movements.index', compact('moves'));
    }

    public function create()
    {
        return view('movements.create', ['batches' => auth()->user()->batches()->orderBy('batch_name')->get()]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'moved_on' => 'required|date|before_or_equal:today',
            'direction' => 'required|in:in,out',
            'kind' => 'required|in:pigs,pork,other',
            'quantity' => 'nullable|integer|min:1|max:100000',
            'party' => 'required|string|max:150',
            'barangay' => 'nullable|string|max:120',
            'vehicle' => 'nullable|string|max:40',
            'pig_batch_id' => ['nullable', Rule::exists('pig_batches', 'id')->where('user_id', auth()->id())],
            'note' => 'nullable|string|max:255',
        ]);
        $r->user()->hasMany(PigMovement::class)->create($d);

        $hint = ($d['kind'] === 'pigs' && $d['direction'] === 'out') ? ' If you sold these pigs, also record the sale on the batch page.' : '';

        return redirect()->route('movements.index')->with('ok', 'Movement saved.' . $hint);
    }

    public function destroy(PigMovement $movement)
    {
        abort_unless($movement->user_id === auth()->id(), 403);
        $movement->delete();

        return back()->with('ok', 'Movement deleted.');
    }
}
