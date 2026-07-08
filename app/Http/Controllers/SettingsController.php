<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::getAllSettings();
        
        return response()->json([
            'settings' => $settings,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'sometimes|string|max:255',
            'site_description' => 'sometimes|string|max:500',
            'primary_color' => 'sometimes|string|max:20',
            'font_family' => 'sometimes|string|max:100',
            'logo_url' => 'sometimes|string|nullable',
            'favicon_url' => 'sometimes|string|nullable',
        ]);

        $settingsMap = [
            'site_name' => 'اسم الموقع',
            'site_description' => 'وصف الموقع',
            'primary_color' => 'اللون الأساسي',
            'font_family' => 'نوع الخط',
            'logo_url' => 'رابط الشعار',
            'favicon_url' => 'رابط الأيقونة',
        ];

        foreach ($validated as $key => $value) {
            Setting::set($key, $value, 'string', $settingsMap[$key] ?? null);
        }

        return response()->json([
            'message' => 'تم حفظ الإعدادات بنجاح',
            'settings' => Setting::getAllSettings(),
        ]);
    }

    public function getPublic()
    {
        $settings = Setting::getAllSettings();
        
        return response()->json([
            'settings' => $settings,
        ]);
    }
}
