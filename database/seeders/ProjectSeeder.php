<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'منصة التعليم الذكي',
                'slug' => 'smart-education-platform',
                'description' => 'حل متكامل للتعليم عن بعد يستخدم الذكاء الاصطناعي لتخصيص التجربة التعليمية لكل طالب',
                'content' => '
                    <p>منصة تعليمية متطورة تستخدم الذكاء الاصطناعي لتقديم تجربة تعليمية مخصصة لكل طالب. تم تطويرها لخدمة أكثر من 50,000 طالب في 120 مدرسة.</p>

                    <h2>المميزات الرئيسية</h2>
                    <ul>
                        <li><strong>نظام إدارة تعلم (LMS) متكامل:</strong> يدعم الفيديو، الاختبارات، الواجبات، والمناقشات</li>
                        <li><strong>تحليل أداء بالذكاء الاصطناعي:</strong> يحدد نقاط القوة والضعف لكل طالب ويقترح مسارات تعلم مخصصة</li>
                        <li><strong>فصول افتراضية تفاعلية:</strong> مع دعم السبورة الذكية والمشاركة المباشرة</li>
                        <li><strong>نظام اختبارات ذكي:</strong> يصعب أو يسهل الأسئلة حسب مستوى الطالب</li>
                        <li><strong>تقارير تفصيلية:</strong> للأهل والمعلمين والإدارة</li>
                        <li><strong>دعم متعدد اللغات:</strong> العربية، الإنجليزية، الفرنسية</li>
                    </ul>

                    <h2>النتائج</h2>
                    <ul>
                        <li>زيادة تحصيل الطلاب بنسبة 35%</li>
                        <li>تقليل وقت التصحيح للمعلمين بنسبة 60%</li>
                        <li>رضا الطلاب بنسبة 92%</li>
                    </ul>

                    <h2>التقنيات المستخدمة</h2>
                    <p>React, Laravel, AWS, TensorFlow, MySQL, Redis, Docker</p>
                ',
                'image' => 'https://images.unsplash.com/photo-1501504905252-473c47e087f8?w=1200',
                'client' => 'وزارة التعليم',
                'status' => 'active',
                'tech_stack' => ['React', 'Laravel', 'AWS', 'TensorFlow', 'MySQL', 'Redis', 'Docker'],
                'views' => 890,
            ],
            [
                'title' => 'تطبيق الخدمات اللوجستية',
                'slug' => 'logistics-tracking-app',
                'description' => 'نظام تتبع شحنات ذكي يربط بين الموردين والعملاء مع تحديثات فورية على الخريطة',
                'content' => '
                    <p>تطبيق متكامل لإدارة سلسلة التوريد والشحن مع تتبع في الوقت الفعلي. يخدم أكثر من 200 شركة شحن في 8 دول.</p>

                    <h2>المميزات الرئيسية</h2>
                    <ul>
                        <li><strong>تتبع لحظي:</strong> على الخريطة مع تحديثات كل 30 ثانية</li>
                        <li><strong>إشعارات فورية:</strong> عبر SMS والبريد الإلكتروني والتطبيق</li>
                        <li><strong>إدارة المخزون الذكية:</strong> تنبيهات عند انخفاض المخزون</li>
                        <li><strong>تحسين المسارات:</strong> باستخدام خوارزميات الذكاء الاصطناعي</li>
                        <li><strong>تقارير تحليلية:</strong> عن الأداء والكفاءة</li>
                        <li><strong>تكامل مع أنظمة ERP:</strong> مثل SAP و Oracle</li>
                    </ul>

                    <h2>النتائج</h2>
                    <ul>
                        <li>تقليل وقت التسليم بنسبة 25%</li>
                        <li>تخفيض التكاليف التشغيلية بنسبة 18%</li>
                        <li>زيادة رضا العملاء بنسبة 40%</li>
                    </ul>

                    <h2>التقنيات المستخدمة</h2>
                    <p>Flutter, Node.js, MongoDB, Google Maps API, Firebase</p>
                ',
                'image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=1200',
                'client' => 'شركة الشحن السريع',
                'status' => 'active',
                'tech_stack' => ['Flutter', 'Node.js', 'MongoDB', 'Google Maps API', 'Firebase'],
                'views' => 567,
            ],
            [
                'title' => 'نظام الإدارة الصحية',
                'slug' => 'healthcare-management-system',
                'description' => 'منصة متكاملة لإدارة المواعيد والسجلات الطبية للمراكز الصحية والمستشفيات',
                'content' => '
                    <p>نظام شامل للمراكز الصحية لإدارة المرضى والمواعيد والسجلات الطبية. يستخدم في 15 مركز صحي و 3 مستشفيات.</p>

                    <h2>المميزات الرئيسية</h2>
                    <ul>
                        <li><strong>حجز المواعيد أونلاين:</strong> مع تذكير تلقائي للمرضى</li>
                        <li><strong>السجلات الطبية الإلكترونية:</strong> آمنة ومشفرة</li>
                        <li><strong>إدارة الوصفات الطبية:</strong> مع تنبيهات التفاعلات الدوائية</li>
                        <li><strong>الفواتير والتأمين:</strong> تكامل مع شركات التأمين</li>
                        <li><strong>التقارير الطبية:</strong> للمرضى والأطباء</li>
                        <li><strong>دعم التطبيب عن بعد:</strong> استشارات فيديو</li>
                    </ul>

                    <h2>النتائج</h2>
                    <ul>
                        <li>تقليل وقت الانتظار بنسبة 45%</li>
                        <li>تقليل الأخطاء الطبية بنسبة 30%</li>
                        <li>زيادة كفاءة الأطباء بنسبة 25%</li>
                    </ul>

                    <h2>التقنيات المستخدمة</h2>
                    <p>Vue.js, Django, PostgreSQL, Docker, HL7 FHIR</p>
                ',
                'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=1200',
                'client' => 'مستشفى الأمل',
                'status' => 'active',
                'tech_stack' => ['Vue.js', 'Django', 'PostgreSQL', 'Docker', 'HL7 FHIR'],
                'views' => 432,
            ],
            [
                'title' => 'متجر إلكتروني متكامل',
                'slug' => 'ecommerce-platform-complete',
                'description' => 'منصة تجارة إلكترونية مع نظام دفع وإدارة مخزون ذكي وتحليلات متقدمة',
                'content' => '
                    <p>متجر إلكتروني احترافي مع كل الميزات الحديثة للتجارة الإلكترونية. يخدم أكثر من 10,000 عميل نشط.</p>

                    <h2>المميزات الرئيسية</h2>
                    <ul>
                        <li><strong>واجهة مستخدم سهلة:</strong> تصميم متجاوب لجميع الأجهزة</li>
                        <li><strong>نظام دفع متعدد:</strong> بطاقات ائتمان، PayPal، Apple Pay</li>
                        <li><strong>إدارة المخزون التلقائية:</strong> تنبيهات عند انخفاض المخزون</li>
                        <li><strong>تحليلات المبيعات:</strong> لوحات تحكم تفاعلية</li>
                        <li><strong>نظام ولاء:</strong> نقاط ومكافآت للعملاء</li>
                        <li><strong>تسويق بالبريد:</strong> حملات مخصصة</li>
                        <li><strong>دعم متعدد اللغات والعملات</strong></li>
                    </ul>

                    <h2>النتائج</h2>
                    <ul>
                        <li>زيادة المبيعات بنسبة 150% في السنة الأولى</li>
                        <li>معدل تحويل 4.5% (أعلى من المتوسط)</li>
                        <li>رضا العملاء 4.8/5</li>
                    </ul>

                    <h2>التقنيات المستخدمة</h2>
                    <p>Next.js, Stripe, MySQL, Redis, Elasticsearch</p>
                ',
                'image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=1200',
                'client' => 'شركة التسوق',
                'status' => 'archived',
                'tech_stack' => ['Next.js', 'Stripe', 'MySQL', 'Redis', 'Elasticsearch'],
                'views' => 1234,
            ],
            [
                'title' => 'نظام إدارة الموارد البشرية',
                'slug' => 'hr-management-system',
                'description' => 'حل شامل لإدارة الموظفين والرواتب والإجازات وتقييم الأداء',
                'content' => '
                    <p>نظام متطور لإدارة الموارد البشرية في الشركات الكبيرة. يخدم أكثر من 5000 موظف في 20 شركة.</p>

                    <h2>المميزات الرئيسية</h2>
                    <ul>
                        <li><strong>إدارة بيانات الموظفين:</strong> ملفات شاملة ومحدثة</li>
                        <li><strong>حساب الرواتب تلقائياً:</strong> مع خصومات الضرائب والتأمينات</li>
                        <li><strong>نظام الإجازات:</strong> طلبات وموافقات إلكترونية</li>
                        <li><strong>تقييم الأداء:</strong> دورات تقييم 360 درجة</li>
                        <li><strong>التوظيف:</strong> إدارة طلبات التوظيف والمقابلات</li>
                        <li><strong>التدريب:</strong> إدارة برامج التدريب والتطوير</li>
                        <li><strong>تقارير HR:</strong> تحليلات شاملة</li>
                    </ul>

                    <h2>النتائج</h2>
                    <ul>
                        <li>تقليل الوقت الإداري بنسبة 50%</li>
                        <li>زيادة دقة الرواتب إلى 99.9%</li>
                        <li>تحسين رضا الموظفين بنسبة 35%</li>
                    </ul>

                    <h2>التقنيات المستخدمة</h2>
                    <p>Angular, .NET Core, SQL Server, Azure, Power BI</p>
                ',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1200',
                'client' => 'شركة التقنية المتقدمة',
                'status' => 'active',
                'tech_stack' => ['Angular', '.NET Core', 'SQL Server', 'Azure', 'Power BI'],
                'views' => 678,
            ],
            [
                'title' => 'تطبيق توصيل الطعام',
                'slug' => 'food-delivery-app',
                'description' => 'منصة توصيل طعام مع تتبع مباشر ونظام ولاء وتكامل مع المطاعم',
                'content' => '
                    <p>تطبيق توصيل طعام شامل مع ميزات متقدمة. يخدم أكثر من 100,000 مستخدم و 500 مطعم.</p>

                    <h2>المميزات الرئيسية</h2>
                    <ul>
                        <li><strong>تصفح المطاعم:</strong> مع فلاتر وتقييمات</li>
                        <li><strong>تتبع الطلب لحظياً:</strong> من التحضير إلى التوصيل</li>
                        <li><strong>نظام نقاط ولاء:</strong> مكافآت للطلبات المتكررة</li>
                        <li><strong>دفع إلكتروني آمن:</strong> بطاقات ومحافظ رقمية</li>
                        <li><strong>عروض وخصومات:</strong> مخصصة حسب تفضيلات المستخدم</li>
                        <li><strong>دعم فني 24/7:</strong> عبر الدردشة والهاتف</li>
                        <li><strong>لوحة تحكم للمطاعم:</strong> إدارة الطلبات والقوائم</li>
                    </ul>

                    <h2>النتائج</h2>
                    <ul>
                        <li>نمو 200% في عدد المستخدمين خلال سنة</li>
                        <li>متوسط وقت توصيل 25 دقيقة</li>
                        <li>تقييم 4.7/5 على متاجر التطبيقات</li>
                    </ul>

                    <h2>التقنيات المستخدمة</h2>
                    <p>React Native, Firebase, Node.js, MongoDB, Google Maps</p>
                ',
                'image' => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=1200',
                'client' => 'مطاعم سريعة',
                'status' => 'active',
                'tech_stack' => ['React Native', 'Firebase', 'Node.js', 'MongoDB', 'Google Maps'],
                'views' => 2345,
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}
