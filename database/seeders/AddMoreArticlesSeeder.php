<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use App\Models\Tag;
use Carbon\Carbon;

class AddMoreArticlesSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@vision.tech')->first();
        $aiCategory = Category::where('slug', 'artificial-intelligence')->first();
        $softwareCategory = Category::where('slug', 'software')->first();
        $hardwareCategory = Category::where('slug', 'hardware')->first();
        $securityCategory = Category::where('slug', 'cybersecurity')->first();
        $emergingCategory = Category::where('slug', 'emerging-tech')->first();

        $pythonTag = Tag::where('slug', 'python')->first();
        $jsTag = Tag::where('slug', 'javascript')->first();
        $reactTag = Tag::where('slug', 'react')->first();
        $laravelTag = Tag::where('slug', 'laravel')->first();
        $mlTag = Tag::where('slug', 'machine-learning')->first();

        $articles = [
            // الذكاء الاصطناعي (1 مقالة إضافية)
            [
                'title' => 'كيف تستخدم ChatGPT في البرمجة؟',
                'slug' => 'how-to-use-chatgpt-for-coding',
                'excerpt' => 'دليل عملي لاستخدام ChatGPT لتحسين إنتاجيتك كمطور',
                'content' => '
                    <p>ChatGPT أداة رائعة للمطورين. إليك كيفية استخدامها بفعالية:</p>
                    
                    <h2>1. كتابة الكود</h2>
                    <p>اطلب من ChatGPT كتابة دوال أو فئات برمجية.</p>
                    
                    <h2>2. تصحيح الأخطاء</h2>
                    <p>الصق الكود الخاطئ واطلب منه تصحيحه.</p>
                    
                    <h2>3. شرح الكود</h2>
                    <p>اطلب شرح أي جزء من الكود غير مفهوم.</p>
                    
                    <h2>4. تحسين الأداء</h2>
                    <p>اطلب من ChatGPT تحسين كودك لزيادة الأداء.</p>
                ',
                'image' => 'https://images.unsplash.com/photo-1620712943543-bcc4688e7485?w=1200',
                'read_time' => 7,
                'views' => 1567,
                'status' => 'published',
                'featured' => false,
                'published_at' => Carbon::now()->subDays(11),
                'category_id' => $aiCategory->id,
                'author_id' => $admin->id,
                'tags' => [$mlTag?->id, $pythonTag?->id],
            ],

            // البرمجيات (1 مقالة إضافية)
            [
                'title' => 'أفضل 5 أدوات لتطوير المواقع في 2026',
                'slug' => 'best-5-web-development-tools',
                'excerpt' => 'أدوات ضرورية لكل مطور ويب لبناء مشاريع احترافية',
                'content' => '
                    <p>الأدوات المناسبة تجعل حياتك كمطور أسهل وأسرع:</p>
                    
                    <h2>1. VS Code</h2>
                    <p>أفضل محرر كود مفتوح المصدر مع ميزات لا نهائية.</p>
                    
                    <h2>2. Git</h2>
                    <p>نظام التحكم في الإصدارات الأساسي لكل مطور.</p>
                    
                    <h2>3. Docker</h2>
                    <p>لبناء وتشغيل التطبيقات في حاويات.</p>
                    
                    <h2>4. Postman</h2>
                    <p>لاختبار وتوثيق APIs.</p>
                    
                    <h2>5. Figma</h2>
                    <p>لتصميم واجهات المستخدم.</p>
                ',
                'image' => 'https://images.unsplash.com/photo-1555949963-aa79dcee981c?w=1200',
                'read_time' => 9,
                'views' => 2345,
                'status' => 'published',
                'featured' => false,
                'published_at' => Carbon::now()->subDays(12),
                'category_id' => $softwareCategory->id,
                'author_id' => $admin->id,
                'tags' => [$jsTag?->id],
            ],

            // الأجهزة (1 مقالة إضافية)
            [
                'title' => 'مراجعة Samsung Galaxy S26 Ultra',
                'slug' => 'samsung-galaxy-s26-ultra-review',
                'excerpt' => 'أقوى هاتف أندرويد في 2026 مع ميزات مذهلة',
                'content' => '
                    <p>Samsung Galaxy S26 Ultra هو أقوى هاتف أندرويد في 2026:</p>
                    
                    <h2>المواصفات</h2>
                    <ul>
                        <li>شاشة Dynamic AMOLED 2X</li>
                        <li>معالج Snapdragon 8 Gen 4</li>
                        <li>كاميرا 200 ميجابكسل</li>
                        <li>بطارية 5500 mAh</li>
                    </ul>
                    
                    <h2>المميزات</h2>
                    <ul>
                        <li>قلم S Pen مدمج</li>
                        <li>دعم 5G</li>
                        <li>مقاومة للماء</li>
                    </ul>
                ',
                'image' => 'https://images.unsplash.com/photo-1695048133142-1a20484d2569?w=1200',
                'read_time' => 11,
                'views' => 4567,
                'status' => 'published',
                'featured' => true,
                'published_at' => Carbon::now()->subDays(13),
                'category_id' => $hardwareCategory->id,
                'author_id' => $admin->id,
                'tags' => [],
            ],

            // الأمن السيبراني (1 مقالة إضافية)
            [
                'title' => 'التصيد الاحتيالي: كيف تحمي نفسك؟',
                'slug' => 'phishing-attacks-how-to-protect',
                'excerpt' => 'تعلم كيفية التعرف على هجمات التصيد وحماية نفسك منها',
                'content' => '
                    <p>التصيد الاحتيالي (Phishing) هو أحد أكثر الهجمات انتشاراً:</p>
                    
                    <h2>1. ابحث عن علامات التصيد</h2>
                    <ul>
                        <li>البريد من مرسيل مشبوه</li>
                        <li>أخطاء إملائية في الرسالة</li>
                        <li>روابط مشبوهة</li>
                    </ul>
                    
                    <h2>2. لا تنقر على الروابط</h2>
                    <p>تحقق من الرابط قبل النقر عليه.</p>
                    
                    <h2>3. استخدم أدوات الحماية</h2>
                    <p>برامج مكافحة الفيروسات وبرامج الحماية.</p>
                ',
                'image' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=1200',
                'read_time' => 6,
                'views' => 1890,
                'status' => 'published',
                'featured' => false,
                'published_at' => Carbon::now()->subDays(14),
                'category_id' => $securityCategory->id,
                'author_id' => $admin->id,
                'tags' => [],
            ],

            // التقنيات الناشئة (1 مقالة إضافية)
            [
                'title' => 'الواقع المعزز في المتاجر الإلكترونية',
                'slug' => 'augmented-reality-in-ecommerce',
                'excerpt' => 'كيف تغير AR تجربة التسوق عبر الإنترنت',
                'content' => '
                    <p>الواقع المعزز (AR) يغير طريقة تسوقنا:</p>
                    
                    <h2>1. تجربة المنتجات</h2>
                    <p>جرب الملابس والأثاث قبل الشراء.</p>
                    
                    <h2>2. تحسين تجربة العميل</h2>
                    <p>توفير معلومات تفاعلية عن المنتجات.</p>
                    
                    <h2>3. تقليل عمليات الإرجاع</h2>
                    <p>العملاء يرون المنتج قبل الشراء.</p>
                ',
                'image' => 'https://images.unsplash.com/photo-1554151228-14d9def656ec?w=1200',
                'read_time' => 8,
                'views' => 2678,
                'status' => 'published',
                'featured' => false,
                'published_at' => Carbon::now()->subDays(15),
                'category_id' => $emergingCategory->id,
                'author_id' => $admin->id,
                'tags' => [$reactTag?->id],
            ],

            // البرمجيات (1 مقالة إضافية)
            [
                'title' => 'DevOps: دمج التطوير والتشغيل',
                'slug' => 'devops-merging-dev-and-ops',
                'excerpt' => 'فهم مفهوم DevOps وأدواته الأساسية',
                'content' => '
                    <p>DevOps هو منهجية لتحسين التعاون بين الفرق:</p>
                    
                    <h2>1. الأتمتة</h2>
                    <p>أتمتة عمليات النشر والاختبار.</p>
                    
                    <h2>2. المراقبة المستمرة</h2>
                    <p>مراقبة الأداء في الوقت الفعلي.</p>
                    
                    <h2>3. التكامل المستمر</h2>
                    <p>دمج الكود بشكل مستمر وسريع.</p>
                ',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1200',
                'read_time' => 10,
                'views' => 3456,
                'status' => 'published',
                'featured' => false,
                'published_at' => Carbon::now()->subDays(16),
                'category_id' => $softwareCategory->id,
                'author_id' => $admin->id,
                'tags' => [$laravelTag?->id],
            ],
        ];

        foreach ($articles as $articleData) {
            $tags = $articleData['tags'] ?? [];
            unset($articleData['tags']);
            
            $article = Article::create($articleData);
            
            if (!empty($tags)) {
                $article->tags()->sync(array_filter($tags));
            }
        }
    }
}
