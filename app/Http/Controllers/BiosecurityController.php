<?php

namespace App\Http\Controllers;

use App\Models\BiosecurityCheck;
use Illuminate\Http\Request;

class BiosecurityController extends Controller
{
    public function index()
    {
        $week = BiosecurityCheck::weekStart();
        $u = auth()->user();

        return view('biosecurity.index', [
            'week' => $week,
            'current' => $u->hasMany(BiosecurityCheck::class)->where('week_of', $week->toDateString())->first(),
            'history' => $u->hasMany(BiosecurityCheck::class)->orderByDesc('week_of')->take(12)->get(),
        ]);
    }

    public function store(Request $r)
    {
        $answers = [];
        foreach (array_keys(BiosecurityCheck::QUESTIONS) as $k) {
            $answers[$k] = $r->boolean("a.$k");
        }
        BiosecurityCheck::updateOrCreate(
            ['user_id' => $r->user()->id, 'week_of' => BiosecurityCheck::weekStart()->toDateString()],
            ['answers' => $answers, 'score' => BiosecurityCheck::scoreFor($answers)]
        );

        return redirect()->route('biosecurity')->with('ok', 'This week\'s biosecurity check is saved.');
    }
}
