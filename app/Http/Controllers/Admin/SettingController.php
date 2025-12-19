<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'site_name' => Setting::getValue('site_name', 'مكتب عناني للتدقيق والمراجعة'),
            'site_email' => Setting::getValue('site_email', 'info@ananyoffice.com'),
            'phone_number' => Setting::getValue('phone_number', '+966 XX XXX XXXX'),
        ];

        return view('admin.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255',
            'site_email' => 'required|email|max:255',
            'phone_number' => 'required|string|max:50',
        ]);

        Setting::setValue('site_name', $request->site_name);
        Setting::setValue('site_email', $request->site_email);
        Setting::setValue('phone_number', $request->phone_number);

        return redirect()->route('admin.settings')->with('success', __('admin.settings_saved'));
    }
}
