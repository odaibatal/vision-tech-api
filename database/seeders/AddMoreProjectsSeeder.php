<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class AddMoreProjectsSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'نظام إدارة الموارد البشرية',
                'slug' => 'hr-management-system',
                'description' => 'حل شامل لإدارة الموظفين والرواتب والإجازات',
                'content' => '
                    <p>نظام متطور لإدارة الموارد البشرية في الشركات الكبيرة.</p>
                    
                    <h2>الميزات</h2>
                    <ul>
                        <li>إدارة بيانات الموظفين</li>
                        <li>حساب الرواتب تلقائياً</li>
                        <li>نظام الإجازات والموافقات</li>
                        <li>تقييم الأداء</li>
                    </ul>
                ',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1200',
                'client' => 'شركة التقنية المتقدمة',
                'status' => 'active',
                'tech_stack' => ['Angular', '.NET Core', 'SQL Server', 'Azure'],
                'views' => 678,
            ],
            [
                'title' => 'تطبيق توصيل الطعام',
                'slug' => 'food-delivery-app',
                'description' => 'منصة توصيل طعام مع تتبع مباشر و نظام ولاء',
                'content' => '
                    <p>تطبيق توصيل طعام شامل مع ميزات متقدمة.</p>
                    
                    <h2>الميزات</h2>
                    <ul>
                        <li>تصفح المطاعم والوجبات</li>
                        <li>تتبع الطلب لحظياً</li>
                        <li>نظام نقاط ولاء</li>
                        <li>دفع إلكتروني آمن</li>
                    </ul>
                ',
                'image' => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=1200',
                'client' => 'مطاعم سريعة',
                'status' => 'active',
                'tech_stack' => ['React Native', 'Firebase', 'Node.js', 'MongoDB'],
                'views' => 2345,
            ],
            [
                'title' => 'منصة الاستشارات القانونية',
                'slug' => 'legal-consultation-platform',
                'description' => 'منصة تربط العملاء بالمحامين عبر مكالمات الفيديو',
                'content' => '
                    <p>منصة متكاملة لتقديم الاستشارات القانونية عن بعد.</p>
                    
                    <h2>الميزات</h2>
                    <ul>
                        <li>حجز مواعيد مع المحامين</li>
                        <li>مكالمات فيديو مشفرة</li>
                        <li>تخزين الوثائق</li>
                        <li>دفع إلكتروني آمن</li>
                    </ul>
                ',
                'image' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=1200',
                'client' => 'شركة القانون الحديث',
                'status' => 'active',
                'tech_stack' => ['Vue.js', 'Node.js', 'PostgreSQL', 'Twilio'],
                'views' => 567,
            ],
            [
                'title' => 'تطبيق اللياقة البدنية',
                'slug' => 'fitness-tracking-app',
                'description' => 'تطبيق ل-track النشاط البدني وحساب السعرات',
                'content' => '
                    <p>تطبيق شامل لمحبي اللياقة البدنية.</p>
                    
                    <h2>الميزات</h2>
                    <ul>
                        <li>track الخطوات والمسافة</li>
                        <li>حساب السعرات المحروقة</li>
                        <li>خطة غذائية مخصصة</li>
                        <li>تتبع النوم</li>
                    </ul>
                ',
                'image' => 'https://images.unsplash.com/photo-1571019613319-247d9190793c?w=1200',
                'client' => 'شركة الصحة واللياقة',
                'status' => 'archived',
                'tech_stack' => ['Flutter', 'Firebase', 'Node.js', 'MongoDB'],
                'views' => 1890,
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}
