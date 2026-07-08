<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaultSettings = [
            [
                'key' => 'site_name',
                'value' => 'Vision Tech',
                'type' => 'string',
                'description' => 'اسم الموقع',
            ],
            [
                'key' => 'site_description',
                'value' => 'موقع متخصص في أخبار التقنية وتطوير البرمجيات',
                'type' => 'string',
                'description' => 'وصف الموقع',
            ],
            [
                'key' => 'primary_color',
                'value' => '#6366f1',
                'type' => 'string',
                'description' => 'اللون الأساسي للموقع',
            ],
            [
                'key' => 'font_family',
                'value' => 'Cairo, sans-serif',
                'type' => 'string',
                'description' => 'نوع الخط المستخدم في الموقع',
            ],
            [
                'key' => 'logo_url',
                'value' => 'https://via.placeholder.com/150',
                'type' => 'string',
                'description' => 'رابط شعار الموقع',
            ],
            [
                'key' => 'favicon_url',
                'value' => 'https://via.placeholder.com/32',
                'type' => 'string',
                'description' => 'رابط أيقونة الموقع',
            ],
        ];

        foreach ($defaultSettings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                [
                    'value' => $setting['value'],
                    'type' => $setting['type'],
                    'description' => $setting['description'],
                ]
            );
        }
    }
}
