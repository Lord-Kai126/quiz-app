<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings', [
            'timer_en' => Setting::seconds('timer_en', 15),
            'timer_km' => Setting::seconds('timer_km', 25),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'timer_en' => ['required', 'integer', 'between:5,120'],
            'timer_km' => ['required', 'integer', 'between:5,120'],
        ]);

        foreach ($data as $name => $value) {
            Setting::updateOrCreate(['name' => $name], ['value' => $value]);
        }

        return back()->with('status', 'Timer saved. It applies to the next question players see.');
    }
}
