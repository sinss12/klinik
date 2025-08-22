<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = config('settings'); // custom config
        return view('admin.settings.index', compact('settings'));
    }

    public function updateGeneral(Request $request)
    {
        $data = $request->only(['clinic_name', 'address', 'phone', 'email', 'whatsapp']);
        foreach ($data as $key => $value) {
            setting([$key => $value]);
        }
        return back()->with('success', 'Pengaturan umum diperbarui.');
    }

    public function updateSystem(Request $request)
    {
        $data = $request->only(['timezone', 'date_format', 'currency', 'auto_reminder', 'sms_notification']);
        $data['auto_reminder'] = $request->has('auto_reminder');
        $data['sms_notification'] = $request->has('sms_notification');

        foreach ($data as $key => $value) {
            setting([$key => $value]);
        }

        return back()->with('success', 'Pengaturan sistem diperbarui.');
    }

    public function updateNotification(Request $request)
    {
        $data = $request->only(['wa_template_confirmation', 'wa_template_reminder']);
        foreach ($data as $key => $value) {
            setting([$key => $value]);
        }

        return back()->with('success', 'Pengaturan notifikasi diperbarui.');
    }
}
