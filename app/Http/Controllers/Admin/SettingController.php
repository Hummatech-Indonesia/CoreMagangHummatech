<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $journalStartTime = Setting::getValue('journal_start_time', '15:30');
        $journalEndTime   = Setting::getValue('journal_end_time', '20:00');

        return view('admin.page.setting.index', compact('journalStartTime', 'journalEndTime'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'journal_start_time' => 'required|date_format:H:i',
            'journal_end_time'   => 'required|date_format:H:i|after:journal_start_time',
        ], [
            'journal_start_time.date_format' => 'Format jam mulai tidak valid (HH:MM)',
            'journal_end_time.date_format'   => 'Format jam akhir tidak valid (HH:MM)',
            'journal_end_time.after'         => 'Jam akhir harus setelah jam mulai',
        ]);

        Setting::updateOrCreate(['key' => 'journal_start_time'], ['value' => $request->journal_start_time]);
        Setting::updateOrCreate(['key' => 'journal_end_time'],   ['value' => $request->journal_end_time]);

        return back()->with('success', 'Setting jam jurnal berhasil disimpan');
    }
}
