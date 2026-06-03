<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    public function edit()
    {
        $setting = Setting::first(); // single row
        return view('admin.setting.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'logo'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'banner' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        $setting = Setting::first() ?? new Setting();

        // Handle logo
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = time().'_logo_'.$file->getClientOriginalName();
            $file->move(public_path('assets/settings'), $filename);

            // Delete old logo
            if ($setting->logo && file_exists(public_path($setting->logo))) {
                unlink(public_path($setting->logo));
            }

            $setting->logo = 'assets/settings/' . $filename;
        }

        // Handle banner
        if ($request->hasFile('banner')) {
            $file = $request->file('banner');
            $filename = time().'_banner_'.$file->getClientOriginalName();
            $file->move(public_path('assets/settings'), $filename);

            // Delete old banner
            if ($setting->banner && file_exists(public_path($setting->banner))) {
                unlink(public_path($setting->banner));
            }

            $setting->banner = 'assets/settings/' . $filename;
        }

        $setting->save();

        return redirect()->back()->with('success', 'Settings updated successfully.');
    }
}

