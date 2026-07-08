<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'الذكاء الاصطناعي',
                'slug' => 'artificial-intelligence',
                'color' => '#8b5cf6',
                'description' => 'آخر أخبار وتطورات الذكاء الاصطناعي والتعلم الآلي',
            ],
            [
                'name' => 'البرمجيات',
                'slug' => 'software',
                'color' => '#3b82f6',
                'description' => 'مقالات عن تطوير البرمجيات وأفضل الممارسات',
            ],
            [
                'name' => 'الأجهزة',
                'slug' => 'hardware',
                'color' => '#10b981',
                'description' => 'مراجعات وأخبار الأجهزة التقنية',
            ],
            [
                'name' => 'الأمن السيبراني',
                'slug' => 'cybersecurity',
                'color' => '#ef4444',
                'description' => 'حماية البيانات والأمن الرقمي',
            ],
            [
                'name' => 'التقنيات الناشئة',
                'slug' => 'emerging-tech',
                'color' => '#f59e0b',
                'description' => 'Blockchain, IoT, VR/AR والتقنيات المستقبلية',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
