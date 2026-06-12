<?php

namespace App\Http\Controllers;

use App\Models\FeeType;
use App\Models\ReminderSetting;
use Illuminate\Http\Request;

class ReminderSettingController extends Controller
{
    public function index()
    {
        $settings = ReminderSetting::with('feeType')->latest()->paginate(10);

        return view('reminder-settings.index', compact('settings'));
    }

    public function create()
    {
        $feeTypes = FeeType::where('is_active', true)->orderBy('name')->get();

        return view('reminder-settings.create', compact('feeTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fee_type_id' => 'nullable|exists:fee_types,id',
            'first_reminder_day' => 'nullable|integer|min:1|max:31',
            'second_reminder_day' => 'nullable|integer|min:1|max:31',
            'third_reminder_day' => 'nullable|integer|min:1|max:31',
            'message_template' => 'required|string',
        ]);

        ReminderSetting::create([
            'fee_type_id' => $request->fee_type_id,
            'first_reminder_day' => $request->first_reminder_day,
            'second_reminder_day' => $request->second_reminder_day,
            'third_reminder_day' => $request->third_reminder_day,
            'message_template' => $request->message_template,
            'is_active' => true,
        ]);

        return redirect()->route('reminder-settings.index')->with('success', 'Pengaturan reminder berhasil ditambahkan.');
    }

    public function edit(ReminderSetting $reminderSetting)
    {
        $feeTypes = FeeType::where('is_active', true)->orderBy('name')->get();

        return view('reminder-settings.edit', compact('reminderSetting', 'feeTypes'));
    }

    public function update(Request $request, ReminderSetting $reminderSetting)
    {
        $request->validate([
            'fee_type_id' => 'nullable|exists:fee_types,id',
            'first_reminder_day' => 'nullable|integer|min:1|max:31',
            'second_reminder_day' => 'nullable|integer|min:1|max:31',
            'third_reminder_day' => 'nullable|integer|min:1|max:31',
            'message_template' => 'required|string',
            'is_active' => 'nullable|boolean',
        ]);

        $reminderSetting->update([
            'fee_type_id' => $request->fee_type_id,
            'first_reminder_day' => $request->first_reminder_day,
            'second_reminder_day' => $request->second_reminder_day,
            'third_reminder_day' => $request->third_reminder_day,
            'message_template' => $request->message_template,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('reminder-settings.index')->with('success', 'Pengaturan reminder berhasil diperbarui.');
    }

    public function destroy(ReminderSetting $reminderSetting)
    {
        $reminderSetting->delete();

        return redirect()->route('reminder-settings.index')->with('success', 'Pengaturan reminder berhasil dihapus.');
    }
}
