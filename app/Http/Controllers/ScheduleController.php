<?php

namespace App\Http\Controllers;

use App\Models\HealthTask;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ScheduleController extends Controller
{
    private function own(HealthTask $t): void
    {
        abort_unless($t->user_id === auth()->id(), 403);
    }

    public function index()
    {
        $q = HealthTask::with('batch')->where('user_id', auth()->id());

        return view('schedule.index', [
            'overdue' => (clone $q)->whereNull('done_on')->whereDate('due_on', '<', now())->orderBy('due_on')->get(),
            'upcoming' => (clone $q)->whereNull('done_on')->whereDate('due_on', '>=', now())->orderBy('due_on')->get(),
            'done' => (clone $q)->whereNotNull('done_on')->orderByDesc('done_on')->take(10)->get(),
            'batches' => auth()->user()->batches()->where('status', 'active')->orderBy('batch_name')->get(),
        ]);
    }

    public function create()
    {
        return view('schedule.create', ['batches' => auth()->user()->batches()->orderBy('batch_name')->get()]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'type' => 'required|in:' . implode(',', array_keys(HealthTask::TYPES)),
            'title' => 'required|string|max:150',
            'due_on' => 'required|date',
            'pig_batch_id' => ['nullable', Rule::exists('pig_batches', 'id')->where('user_id', auth()->id())],
            'note' => 'nullable|string|max:255',
        ]);
        $r->user()->hasMany(HealthTask::class)->create($d);

        return redirect()->route('schedule')->with('ok', 'Task added.');
    }

    /** Starting schedule counted from the batch's entry date. Doses and products are for the vet to decide. */
    public function template(Request $r)
    {
        $d = $r->validate(['pig_batch_id' => ['required', Rule::exists('pig_batches', 'id')->where('user_id', auth()->id())]]);
        $batch = $r->user()->batches()->findOrFail($d['pig_batch_id']);
        $in = $batch->date_in->copy();

        $items = [
            ['iron', 'Iron / vitamin check for ' . $batch->batch_name, $in->copy()->addDays(3)],
            ['deworming', 'Deworming for ' . $batch->batch_name, $in->copy()->addDays(14)],
            ['vaccine', 'Hog cholera (CSF) vaccination for ' . $batch->batch_name, $in->copy()->addDays(21)],
            ['other', 'Weigh and health-check ' . $batch->batch_name, $in->copy()->addDays(30)],
        ];
        $made = 0;
        foreach ($items as [$type, $title, $due]) {
            $t = HealthTask::firstOrCreate(
                ['user_id' => $r->user()->id, 'pig_batch_id' => $batch->id, 'title' => $title],
                ['type' => $type, 'due_on' => $due, 'note' => 'Suggested date. Ask your vet for the product and dose.']
            );
            $made += $t->wasRecentlyCreated ? 1 : 0;
        }

        return redirect()->route('schedule')->with('ok', $made ? "Added $made suggested tasks. Confirm the dates and products with your vet." : 'This batch already has the suggested tasks.');
    }

    public function done(HealthTask $task)
    {
        $this->own($task);
        $task->update(['done_on' => now()->toDateString()]);

        return back()->with('ok', 'Marked as done.');
    }

    public function destroy(HealthTask $task)
    {
        $this->own($task);
        $task->delete();

        return back()->with('ok', 'Task deleted.');
    }
}
