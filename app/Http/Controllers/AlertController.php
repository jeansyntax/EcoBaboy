<?php

namespace App\Http\Controllers;

class AlertController extends Controller
{
    public function index()
    {
        $alerts = auth()->user()->farmAlerts()->latest()->take(50)->get();

        return view('alerts.index', compact('alerts'));
    }

    public function readAll()
    {
        auth()->user()->farmAlerts()->whereNull('read_at')->update(['read_at' => now()]);

        return back();
    }
}
