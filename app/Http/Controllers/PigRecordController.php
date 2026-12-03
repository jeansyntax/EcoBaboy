<?php

namespace App\Http\Controllers;

use App\Models\BatchRecord;
use App\Models\PigBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PigRecordController extends Controller
{
    private function own(PigBatch $pig): void
    {
        abort_unless($pig->user_id === auth()->id(), 403);
    }

    public function show(PigBatch $pig)
    {
        $this->own($pig);
        $recs = $pig->records()->latest('recorded_on')->latest('id')->get();
        $sum = fn (string $t, string $col) => (float) $recs->where('type', $t)->sum($col);

        $initial = (int) ($pig->initial_head_count ?: $pig->head_count);
        $deaths = (int) $sum('death', 'quantity');
        $sales = $sum('sale', 'amount');
        $cost = $sum('feed', 'amount') + $sum('expense', 'amount');

        $stats = [
            'initial' => $initial,
            'current' => $pig->head_count,
            'deaths' => $deaths,
            'sold' => (int) $sum('sale', 'quantity'),
            'mortality' => $initial > 0 ? round($deaths / $initial * 100, 1) : 0,
            'feed_kg' => $sum('feed', 'quantity'),
            'feed_cost' => $sum('feed', 'amount'),
            'expenses' => $sum('expense', 'amount'),
            'sales' => $sales,
            'profit' => $sales - $cost,
            'weight' => optional($recs->where('type', 'weight')->first())->quantity,
            'recent_deaths' => (int) $recs->where('type', 'death')->where('recorded_on', '>=', now()->subDays(7)->startOfDay())->sum('quantity'),
        ];

        return view('pigs.show', ['pig' => $pig, 'recs' => $recs, 's' => $stats]);
    }

    public function store(Request $r, PigBatch $pig)
    {
        $this->own($pig);
        $d = $r->validate([
            'type' => 'required|in:' . implode(',', array_keys(BatchRecord::TYPES)),
            'recorded_on' => 'required|date|before_or_equal:today',
            'quantity' => 'nullable|numeric|min:0|max:1000000',
            'amount' => 'nullable|numeric|min:0|max:100000000',
            'note' => 'nullable|string|max:255',
        ]);
        $t = $d['type'];
        $heads = in_array($t, ['death', 'sale'], true);

        $need = ['feed' => 'quantity', 'weight' => 'quantity', 'death' => 'quantity', 'sale' => 'quantity', 'expense' => 'amount'][$t];
        if (blank($d[$need] ?? null) || (float) $d[$need] <= 0) {
            return back()->withInput()->withErrors([$need => $need === 'amount' ? 'Enter the amount spent.' : 'Enter a number greater than zero.']);
        }
        if ($t === 'sale' && blank($d['amount'] ?? null)) {
            return back()->withInput()->withErrors(['amount' => 'Enter how much you were paid for the sale.']);
        }
        if ($heads) {
            if ((float) $d['quantity'] != (int) $d['quantity'] || (int) $d['quantity'] > $pig->head_count) {
                return back()->withInput()->withErrors(['quantity' => "Enter a whole number up to {$pig->head_count} (pigs left in this batch)."]);
            }
        }

        DB::transaction(function () use ($r, $pig, $d, $t, $heads) {
            $pig->records()->create($d + ['user_id' => $r->user()->id]);
            if ($heads) {
                $pig->head_count -= (int) $d['quantity'];
                if ($pig->head_count === 0) {
                    $pig->status = $t === 'sale' ? 'sold' : 'died';
                }
            } elseif ($t === 'weight') {
                $pig->avg_weight_kg = $d['quantity'];
            }
            $pig->save();
        });

        $msg = 'Record saved.';
        if ($t === 'death' && $pig->records()->where('type', 'death')->where('recorded_on', '>=', now()->subDays(7)->startOfDay())->sum('quantity') >= 3) {
            return redirect()->route('pigs.show', $pig)->with('warn', 'Several pigs have died this week. If they showed fever, red skin or bleeding, file a health report and tick ASF right away.');
        }

        return redirect()->route('pigs.show', $pig)->with('ok', $msg);
    }

    public function destroy(PigBatch $pig, BatchRecord $record)
    {
        $this->own($pig);
        abort_unless($record->pig_batch_id === $pig->id, 404);

        DB::transaction(function () use ($pig, $record) {
            if (in_array($record->type, ['death', 'sale'], true)) {
                $pig->head_count += (int) $record->quantity;
                if ($pig->head_count > 0 && $pig->status !== 'active') {
                    $pig->status = 'active';
                }
                $pig->save();
            }
            $record->delete();
        });

        return redirect()->route('pigs.show', $pig)->with('ok', 'Record deleted.');
    }
}
