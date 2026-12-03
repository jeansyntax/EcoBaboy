<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FarmLocationController extends Controller
{
    public function edit()
    {
        return view('farm.location', ['u' => auth()->user()]);
    }

    public function update(Request $r)
    {
        $d = $r->validate([
            'latitude' => 'required|numeric|between:4,22',
            'longitude' => 'required|numeric|between:116,128',
        ], ['latitude.required' => 'Tap the map to mark where your farm is.', 'longitude.required' => 'Tap the map to mark where your farm is.']);
        $r->user()->update($d);

        return redirect()->route('dashboard')->with('ok', 'Farm location saved. It stays private and is only used to send you ASF alerts.');
    }
}
