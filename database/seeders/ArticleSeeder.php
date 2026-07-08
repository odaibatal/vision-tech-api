<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use App\Models\Tag;
use Carbon\Carbon;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@vision.tech')->first();
        
        $ai = Category::where('slug', 'artificial-intelligence')->first();
        $software = Category::where('slug', 'software')->first();
        $hardware = Category::where('slug', 'hardware')->first();
        $security = Category::where('slug', 'cybersecurity')->first();
        $emerging = Category::where('slug', 'emerging-tech')->first();

        $pythonTag = Tag::where('slug', 'python')->first();
        $jsTag = Tag::where('slug', 'javascript')->first();
        $reactTag = Tag::where('slug', 'react')->first();
        $laravelTag = Tag::where('slug', 'laravel')->first();
        $mlTag = Tag::where('slug', 'machine-learning')->first();

        $articles = [
            // ===== الذكاء الاصطناعي (3 مقالات) =====
            [
                'title' => 'الذكاء الاصطناعي التوليدي: ثورة تغير عالم الإبداع',
                'slug' => 'generative-ai-creative-revolution',
                'excerpt' => 'كيف غيرت نماذج الذكاء الاصطناعي التوليدي مثل GPT-4 و DALL-E مفهوم الإبداع الرقمي وأصبحت أدوات لا غنى عنها',
                'content' => '
                    <p>في عصر يتسارع فيه التطور التكنولوجي بشكل غير مسبوق، برز الذكاء الاصطناعي التوليدي كواحد من أهم الابتكارات التي غيرت مفهوم الإبداع الرقمي. لم تعد هذه التقنيات مجرد أدوات للمبرمجين، بل أصبحت شريكاً إبداعياً للفنانين والكتّاب والمصممين حول العالم.</p>

                    <h2>ما هو الذكاء الاصطناعي التوليدي؟</h2>
                    <p>الذكاء الاصطناعي التوليدي هو فرع من فروع الذكاء الاصطناعي يركز على إنشاء محتوى جديد بناءً على البيانات التي تم تدريبه عليها. يعمل من خلال شبكات عصبية عميقة تتعلم الأنماط من كميات هائلة من البيانات، ثم تستخدم هذه المعرفة لتوليد محتوى جديد ومبتكر.</p>

                    <h2>أبرز النماذج الحالية</h2>
                    <ul>
                        <li><strong>GPT-4:</strong> نموذج لغوي متقدم من OpenAI قادر على فهم وتوليد نصوص معقدة</li>
                        <li><strong>DALL-E 3:</strong> نموذج لتوليد الصور من الأوصاف النصية بدقة عالية</li>
                        <li><strong>Midjourney:</strong> أداة فنية تنتج أعمالاً فنية مذهلة من نصوص بسيطة</li>
                        <li><strong>Claude:</strong> مساعد ذكي من Anthropic يتميز بالتحليل العميق</li>
                    </ul>

                    <h2>التطبيقات العملية</h2>
                    <p>تتنوع تطبيقات الذكاء الاصطناعي التوليدي عبر مجالات عديدة:</p>
                    <ol>
                        <li><strong>الكتابة الإبداعية:</strong> مساعدة الكتّاب في تطوير القصص والمقالات</li>
                        <li><strong>التصميم الجرافيكي:</strong> إنشاء شعارات ورسومات احترافية</li>
                        <li><strong>البرمجة:</strong> توليد أكواد برمجية وحل المشكلات التقنية</li>
                        <li><strong>الترجمة:</strong> ترجمة نصوص معقدة مع الحفاظ على السياق</li>
                    </ol>

                    <h2>التحديات والأخلاقيات</h2>
                    <p>رغم الفوائد العظيمة، يواجه الذكاء الاصطناعي التوليدي تحديات أخلاقية مهمة تتعلق بحقوق الملكية الفكرية وإمكانية استخدام هذه التقنيات في إنشاء محتوى مضلل. لذلك، من الضروري وضع أطر تنظيمية واضحة لاستخدام هذه التقنيات بمسؤولية.</p>

                    <h2>المستقبل</h2>
                    <p>يتوقع الخبراء أن تصبح هذه التقنيات أكثر تطوراً ودمجاً في حياتنا اليومية، مما يفتح آفاقاً جديدة للإبداع البشري المدعوم بالذكاء الاصطناعي.</p>
                ',
                'image' => 'https://images.unsplash.com/photo-1677442136019-21780ecad995?w=1200',
                'read_time' => 12,
                'views' => 2450,
                'status' => 'published',
                'featured' => true,
                'published_at' => Carbon::now()->subDays(2),
                'category_id' => $ai->id,
                'author_id' => $admin->id,
                'tags' => [$mlTag?->id],
            ],
            [
                'title' => 'التعلم العميق: دليلك الشامل من الصفر إلى الاحتراف',
                'slug' => 'deep-learning-complete-guide',
                'excerpt' => 'دليل شامل لفهم الشبكات العصبية العميقة وتطبيقاتها العملية مع أمثلة من العالم الحقيقي',
                'content' => '
                    <p>التعلم العميق (Deep Learning) هو أحد أكثر فروع الذكاء الاصطناعي إثارة وتطوراً. يعتمد على محاكاة طريقة عمل الدماغ البشري من خلال شبكات عصبية اصطناعية متعددة الطبقات قادرة على تعلم أنماط معقدة من البيانات.</p>

                    <h2>أساسيات الشبكات العصبية</h2>
                    <p>تتكون الشبكة العصبية من ثلاث طبقات رئيسية:</p>
                    <ul>
                        <li><strong>طبقة الإدخال (Input Layer):</strong> تستقبل البيانات الأولية</li>
                        <li><strong>الطبقات المخفية (Hidden Layers):</strong> تعالج البيانات وتستخرج الأنماط</li>
                        <li><strong>طبقة الإخراج (Output Layer):</strong> تنتج النتيجة النهائية</li>
                    </ul>

                    <h2>أنواع الشبكات العصبية</h2>
                    <ol>
                        <li><strong>الشبكات التلافيفية (CNNs):</strong> متخصصة في معالجة الصور والتعرف على الأنماط البصرية</li>
                        <li><strong>الشبكات المتكررة (RNNs):</strong> مثالية للبيانات المتسلسلة مثل النصوص والسلاسل الزمنية</li>
                        <li><strong>المحولات (Transformers):</strong> أحدث تقنية تستخدم في نماذج اللغة الكبيرة مثل GPT</li>
                        <li><strong>الشبكات التوليدية (GANs):</strong> قادرة على إنشاء محتوى جديد كالصور والفيديوهات</li>
                    </ol>

                    <h2>أدوات التطوير</h2>
                    <p>هناك عدة مكتبات وأطر عمل تسهل بناء نماذج التعلم العميق:</p>
                    <ul>
                        <li><strong>TensorFlow:</strong> إطار عمل من Google واسع الانتشار</li>
                        <li><strong>PyTorch:</strong> من Meta، مفضل لدى الباحثين لسهولته</li>
                        <li><strong>Keras:</strong> واجهة عالية المستوى تعمل فوق TensorFlow</li>
                    </ul>

                    <h2>كيف تبدأ رحلتك؟</h2>
                    <p>لبدء تعلم التعلم العميق، اتبع هذه الخطوات:</p>
                    <ol>
                        <li>أتقن لغة Python أساسياً</li>
                        <li>تعلم أساسيات الرياضيات (الجبر الخطي، الاحتمالات)</li>
                        <li>افهم أساسيات التعلم الآلي أولاً</li>
                        <li>ابدأ بمشاريع بسيطة باستخدام Keras</li>
                        <li>تدرج إلى مشاريع أكثر تعقيداً</li>
                    </ol>

                    <h2>التطبيقات العملية</h2>
                    <p>يستخدم التعلم العميق في مجالات عديدة مثل: التعرف على الوجوه، السيارات ذاتية القيادة، التشخيص الطبي، الترجمة الآلية، والمزيد.</p>
                ',
                'image' => 'https://images.unsplash.com/photo-1555255707-c07966088b7b?w=1200',
                'read_time' => 15,
                'views' => 1890,
                'status' => 'published',
                'featured' => false,
                'published_at' => Carbon::now()->subDays(5),
                'category_id' => $ai->id,
                'author_id' => $admin->id,
                'tags' => [$mlTag?->id, $pythonTag?->id],
            ],
            [
                'title' => 'معالجة اللغة الطبيعية: كيف تفهم الآلات لغتنا؟',
                'slug' => 'nlp-how-machines-understand-language',
                'excerpt' => 'استكشف عالم معالجة اللغة الطبيعية وكيف تمكنت الآلات من فهم وتوليد اللغة البشرية',
                'content' => '
                    <p>معالجة اللغة الطبيعية (NLP) هي مجال في الذكاء الاصطناعي يهتم بتفاعل الحواسيب مع اللغة البشرية. هدفها تمكين الآلات من فهم وتفسير وتوليد اللغة البشرية بطريقة ذات معنى.</p>

                    <h2>تطور NLP عبر الزمن</h2>
                    <p>مرّ مجال معالجة اللغة الطبيعية بمراحل تطور عديدة:</p>
                    <ul>
                        <li><strong>القواعد التقليدية (1950-1990):</strong> الاعتماد على قواعد لغوية يدوية</li>
                        <li><strong>الأساليب الإحصائية (1990-2010):</strong> استخدام الإحصائيات والاحتمالات</li>
                        <li><strong>التعلم العميق (2010-الآن):</strong> ثورة حقيقية مع الشبكات العصبية</li>
                    </ul>

                    <h2>التطبيقات الرئيسية</h2>
                    <ol>
                        <li><strong>المساعدات الصوتية:</strong> مثل Siri و Alexa و Google Assistant</li>
                        <li><strong>الترجمة الآلية:</strong> Google Translate و DeepL</li>
                        <li><strong>تحليل المشاعر:</strong> فهم آراء العملاء من التقييمات</li>
                        <li><strong>الروبوتات الدردشة:</strong> Chatbots لخدمة العملاء</li>
                        <li><strong>التلخيص التلقائي:</strong> تلخيص المستندات الطويلة</li>
                        <li><strong>التعرف على الكلام:</strong> تحويل الصوت إلى نص</li>
                    </ol>

                    <h2>نماذج اللغة الكبيرة (LLMs)</h2>
                    <p>تمثل نماذج اللغة الكبيرة نقلة نوعية في مجال NLP. هذه النماذج تدرب على كميات هائلة من النصوص وتتميز بقدرات مذهلة:</p>
                    <ul>
                        <li>فهم السياق والمعنى</li>
                        <li>توليد نصوص إبداعية</li>
                        <li>الإجابة على الأسئلة المعقدة</li>
                        <li>الترجمة بين عشرات اللغات</li>
                    </ul>

                    <h2>التحديات</h2>
                    <p>رغم التقدم الكبير، لا يزال المجال يواجه تحديات مثل فهم السخرية، والسياق الثقافي، واللغات ذات الموارد المحدودة مثل العربية.</p>
                ',
                'image' => 'https://images.unsplash.com/photo-1655393001768-d946c97d6fd1?w=1200',
                'read_time' => 10,
                'views' => 1567,
                'status' => 'published',
                'featured' => false,
                'published_at' => Carbon::now()->subDays(8),
                'category_id' => $ai->id,
                'author_id' => $admin->id,
                'tags' => [$mlTag?->id],
            ],

            // ===== البرمجيات (3 مقالات) =====
            [
                'title' => 'أفضل 10 لغات برمجة يجب تعلمها في 2026',
                'slug' => 'top-10-programming-languages-2026',
                'excerpt' => 'دليل شامل لأهم لغات البرمجة المطلوبة في سوق العمل مع مقارنة تفصيلية واستخدامات كل لغة',
                'content' => '
                    <p>في عالم البرمجة المتطور باستمرار، يعد اختيار اللغة المناسبة خطوة حاسمة لأي مطور. في هذا المقال، نستعرض أهم 10 لغات برمجة يجب تعلمها في 2026 بناءً على الطلب في سوق العمل والرواتب والتطبيقات العملية.</p>

                    <h2>1. Python</h2>
                    <p>تتصدر Python القائمة لسهولتها وتنوع استخداماتها. تستخدم في:</p>
                    <ul>
                        <li>الذكاء الاصطناعي والتعلم الآلي</li>
                        <li>تطوير الويب (Django, Flask)</li>
                        <li>تحليل البيانات والعلوم</li>
                        <li>الأتمتة والسكربتات</li>
                    </ul>

                    <h2>2. JavaScript</h2>
                    <p>لغة الويب الأساسية، لا غنى عنها لأي مطور ويب:</p>
                    <ul>
                        <li>تطوير الواجهات الأمامية (React, Vue)</li>
                        <li>تطوير الخلفية (Node.js)</li>
                        <li>تطبيقات الموبايل (React Native)</li>
                    </ul>

                    <h2>3. TypeScript</h2>
                    <p>نسخة محسنة من JavaScript مع أنواع بيانات ثابتة، أصبحت معياراً في المشاريع الكبيرة.</p>

                    <h2>4. Rust</h2>
                    <p>لغة أنظمة حديثة تجمع بين الأداء العالي والأمان، تزداد شعبيتها بسرعة.</p>

                    <h2>5. Go (Golang)</h2>
                    <p>من Google، مثالية للخدمات الخلفية والأنظمة الموزعة.</p>

                    <h2>6. Kotlin</h2>
                    <p>اللغة الرسمية لتطوير تطبيقات Android، بديل حديث لـ Java.</p>

                    <h2>7. Swift</h2>
                    <p>لغة Apple لتطوير تطبيقات iOS و macOS.</p>

                    <h2>8. Java</h2>
                    <p>لا تزال قوية في عالم المؤسسات وتطبيقات Android.</p>

                    <h2>9. C#</h2>
                    <p>من Microsoft، تستخدم في تطوير الألعاب (Unity) وتطبيقات Windows.</p>

                    <h2>10. SQL</h2>
                    <p>ضرورية للتعامل مع قواعد البيانات، مهارة أساسية لكل مطور.</p>

                    <h2>نصيحة للمبتدئين</h2>
                    <p>ابدأ بـ Python أو JavaScript، ثم توسع حسب اهتماماتك ومجال عملك.</p>
                ',
                'image' => 'https://images.unsplash.com/photo-1515879218367-8466d910auj7?w=1200',
                'read_time' => 14,
                'views' => 4320,
                'status' => 'published',
                'featured' => true,
                'published_at' => Carbon::now()->subDays(3),
                'category_id' => $software->id,
                'author_id' => $admin->id,
                'tags' => [$pythonTag?->id, $jsTag?->id],
            ],
            [
                'title' => 'دليلك الشامل لبناء REST API باستخدام Laravel',
                'slug' => 'complete-guide-laravel-rest-api',
                'excerpt' => 'تعلم كيفية بناء API احترافي وآمن من الصفر باستخدام Laravel مع أفضل الممارسات',
                'content' => '
                    <p>Laravel هو أحد أشهر إطارات عمل PHP، يوفر أدوات قوية لبناء تطبيقات ويب و APIs احترافية. في هذا الدليل الشامل، سنتعلم كيفية بناء REST API كامل من الصفر.</p>

                    <h2>ما هو REST API؟</h2>
                    <p>REST (Representational State Transfer) هو نمط معماري لتصميم APIs يعتمد على:</p>
                    <ul>
                        <li><strong>GET:</strong> جلب البيانات</li>
                        <li><strong>POST:</strong> إنشاء بيانات جديدة</li>
                        <li><strong>PUT/PATCH:</strong> تحديث بيانات</li>
                        <li><strong>DELETE:</strong> حذف بيانات</li>
                    </ul>

                    <h2>الخطوة 1: تثبيت Laravel</h2>
                    <p>استخدم Composer لتثبيت Laravel:</p>
                    <pre><code>composer create-project laravel/laravel api-project</code></pre>

                    <h2>الخطوة 2: إعداد قاعدة البيانات</h2>
                    <p>عدّل ملف .env بمعلومات قاعدة البيانات الخاصة بك.</p>

                    <h2>الخطوة 3: إنشاء Migrations</h2>
                    <p>الـ Migrations تحدد هيكل الجداول في قاعدة البيانات:</p>
                    <pre><code>php artisan make:migration create_articles_table</code></pre>

                    <h2>الخطوة 4: إنشاء Models</h2>
                    <p>الـ Models تمثل الجداول وتحدد العلاقات:</p>
                    <pre><code>php artisan make:model Article</code></pre>

                    <h2>الخطوة 5: إنشاء Controllers</h2>
                    <p>الـ Controllers تحتوي على المنطق البرمجي:</p>
                    <pre><code>php artisan make:controller ArticleController --api</code></pre>

                    <h2>الخطوة 6: تعريف Routes</h2>
                    <p>في ملف routes/api.php، عرف مسارات الـ API:</p>
                    <pre><code>Route::apiResource(\'articles\', ArticleController::class);</code></pre>

                    <h2>الخطوة 7: إضافة المصادقة</h2>
                    <p>استخدم Laravel Sanctum لحماية الـ API:</p>
                    <pre><code>composer require laravel/sanctum</code></pre>

                    <h2>أفضل الممارسات</h2>
                    <ul>
                        <li>استخدم Validation للتحقق من المدخلات</li>
                        <li>طبق مبدأ Pagination للبيانات الكبيرة</li>
                        <li>استخدم API Resources لتنسيق الاستجابات</li>
                        <li>أضف Rate Limiting لمنع الإساءة</li>
                        <li>وثّق الـ API باستخدام Swagger</li>
                    </ul>

                    <h2>الاختبار</h2>
                    <p>استخدم Postman أو Insomnia لاختبار الـ API قبل ربطه بالفرونت إند.</p>
                ',
                'image' => 'https://images.unsplash.com/photo-1555949963-aa79dcee981c?w=1200',
                'read_time' => 18,
                'views' => 3210,
                'status' => 'published',
                'featured' => false,
                'published_at' => Carbon::now()->subDays(7),
                'category_id' => $software->id,
                'author_id' => $admin->id,
                'tags' => [$laravelTag?->id],
            ],
            [
                'title' => 'React vs Vue.js: مقارنة شاملة لعام 2026',
                'slug' => 'react-vs-vue-comparison-2026',
                'excerpt' => 'مقارنة تفصيلية بين React و Vue.js لمساعدتك في اختيار الإطار المناسب لمشروعك',
                'content' => '
                    <p>React و Vue.js هما من أشهر إطارات عمل JavaScript لتطوير الواجهات الأمامية. كلاهما قوي ومستخدم على نطاق واسع، لكن أيهما الأنسب لك؟</p>

                    <h2>نظرة عامة</h2>
                    <ul>
                        <li><strong>React:</strong> من Facebook، يستخدم Virtual DOM، يعتمد على JSX</li>
                        <li><strong>Vue.js:</strong> من Evan You، سهل التعلم، وثائق ممتازة</li>
                    </ul>

                    <h2>سهولة التعلم</h2>
                    <p><strong>Vue.js</strong> أسهل للمبتدئين بسبب:</p>
                    <ul>
                        <li>بنية واضحة ومباشرة</li>
                        <li>وثائق رسمية شاملة بالعربية</li>
                        <li>منحنى تعلم لطيف</li>
                    </ul>
                    <p><strong>React</strong> يحتاج وقتاً أطول لفهم:</p>
                    <ul>
                        <li>JSX و Virtual DOM</li>
                        <li>Hooks و State Management</li>
                        <li>مفاهيم متقدمة مثل Context API</li>
                    </ul>

                    <h2>الأداء</h2>
                    <p>كلاهما سريع جداً في الأداء، لكن:</p>
                    <ul>
                        <li>Vue.js أخف حجماً (حوالي 30KB)</li>
                        <li>React أكبر لكن أكثر مرونة</li>
                    </ul>

                    <h2>المجتمع والدعم</h2>
                    <ul>
                        <li><strong>React:</strong> مجتمع ضخم، فرص عمل أكثر، مكتبات كثيرة</li>
                        <li><strong>Vue.js:</strong> مجتمع نشط، دعم جيد، لكن أقل من React</li>
                    </ul>

                    <h2>متى تختار React؟</h2>
                    <ol>
                        <li>مشاريع كبيرة ومعقدة</li>
                        <li>تطبيقات الموبايل (React Native)</li>
                        <li>فرص عمل أكثر</li>
                    </ol>

                    <h2>متى تختار Vue.js؟</h2>
                    <ol>
                        <li>مشاريع صغيرة ومتوسطة</li>
                        <li>فرق مبتدئة</li>
                        <li>تطبيقات تحتاج تطوير سريع</li>
                    </ol>

                    <h2>الخلاصة</h2>
                    <p>لا يوجد خيار خاطئ. اختر بناءً على احتياجات مشروعك وخبرة فريقك.</p>
                ',
                'image' => 'https://images.unsplash.com/photo-1633356122544-f134324a6cee?w=1200',
                'read_time' => 11,
                'views' => 2890,
                'status' => 'published',
                'featured' => false,
                'published_at' => Carbon::now()->subDays(10),
                'category_id' => $software->id,
                'author_id' => $admin->id,
                'tags' => [$reactTag?->id, $jsTag?->id],
            ],

            // ===== الأجهزة (2 مقال) =====
            [
                'title' => 'مراجعة iPhone 16 Pro Max: هل يستحق الترقية؟',
                'slug' => 'iphone-16-pro-max-review',
                'excerpt' => 'مراجعة شاملة لأحدث هاتف من Apple مع تحليل المميزات والعيوب ومقارنة مع الجيل السابق',
                'content' => '
                    <p>أطلقت Apple هاتف iPhone 16 Pro Max في سبتمبر 2025، وجاء بمجموعة من التحسينات المثيرة. لكن هل يستحق الترقية من iPhone 15 Pro Max؟ دعنا نكتشف.</p>

                    <h2>التصميم والبناء</h2>
                    <p>يحتفظ iPhone 16 Pro Max بنفس التصميم الأنيق مع إطار من التيتانيوم. الوزن خفيف نسبياً (227 جرام) والشاشة كبيرة بحجم 6.9 بوصة.</p>

                    <h2>الشاشة</h2>
                    <ul>
                        <li>شاشة Super Retina XDR OLED</li>
                        <li>دقة 2868 × 1320 بكسل</li>
                        <li>معدل تحديث 120Hz (ProMotion)</li>
                        <li>سطوع يصل إلى 2000 شمعة في الضوء المباشر</li>
                    </ul>

                    <h2>المعالج والأداء</h2>
                    <p>يعمل بمعالج A18 Pro الجديد، وهو أسرع بـ 20% من الجيل السابق في المهام الثقيلة. الأداء في الألعاب ممتاز مع دعم Ray Tracing.</p>

                    <h2>الكاميرا</h2>
                    <p>نظام كاميرا ثلاثي متطور:</p>
                    <ul>
                        <li>كاميرا رئيسية 48 ميجابكسل</li>
                        <li>كاميرا Ultra Wide 48 ميجابكسل (تحسين كبير)</li>
                        <li>كاميرا Telephoto 12 ميجابكسل مع تقريب بصري 5x</li>
                        <li>تصوير فيديو 4K بمعدل 120 إطار/ثانية</li>
                    </ul>

                    <h2>البطارية</h2>
                    <p>البطارية تدوم يوماً كاملاً مع الاستخدام المكثف، وشحن سريع بقدرة 30W.</p>

                    <h2>المميزات الجديدة</h2>
                    <ul>
                        <li>زر Camera Control جديد للتحكم بالكاميرا</li>
                        <li>دعم Apple Intelligence (الذكاء الاصطناعي)</li>
                        <li>منفذ USB-C بسرعة أعلى</li>
                    </ul>

                    <h2>العيوب</h2>
                    <ul>
                        <li>السعر مرتفع جداً (يبدأ من 1199 دولار)</li>
                        <li>لا شاحن في العلبة</li>
                        <li>تحسينات طفيفة عن الجيل السابق</li>
                    </ul>

                    <h2>الخلاصة</h2>
                    <p>إذا كنت تملك iPhone 14 أو أقدم، فالترقية تستحق. أما إذا كان لديك iPhone 15 Pro، فلا داعي للترقية الآن.</p>
                ',
                'image' => 'https://images.unsplash.com/photo-1696446701796-da61225697cc?w=1200',
                'read_time' => 10,
                'views' => 5670,
                'status' => 'published',
                'featured' => true,
                'published_at' => Carbon::now()->subDays(1),
                'category_id' => $hardware->id,
                'author_id' => $admin->id,
                'tags' => [],
            ],
            [
                'title' => 'أفضل 5 لابتوبات للمبرمجين في 2026',
                'slug' => 'best-laptops-for-developers-2026',
                'excerpt' => 'دليل شامل لاختيار اللابتوب المناسب للتطوير مع مقارنة بين أفضل الموديلات المتاحة',
                'content' => '
                    <p>اختيار اللابتوب المناسب للمبرمجين ليس أمراً سهلاً، فهناك عوامل كثيرة يجب مراعاتها. في هذا المقال، نستعرض أفضل 5 لابتوبات للمبرمجين في 2026.</p>

                    <h2>المواصفات المطلوبة</h2>
                    <ul>
                        <li><strong>المعالج:</strong> Intel Core i7 أو AMD Ryzen 7 على الأقل</li>
                        <li><strong>الذاكرة:</strong> 16GB RAM كحد أدنى، 32GB مفضل</li>
                        <li><strong>التخزين:</strong> SSD 512GB على الأقل</li>
                        <li><strong>الشاشة:</strong> 15 بوصة على الأقل، دقة عالية</li>
                        <li><strong>البطارية:</strong> تدوم 8 ساعات على الأقل</li>
                    </ul>

                    <h2>1. MacBook Pro 16" M3 Max</h2>
                    <p><strong>السعر:</strong> يبدأ من 2499 دولار</p>
                    <ul>
                        <li>معالج M3 Max قوي جداً</li>
                        <li>شاشة Liquid Retina XDR مذهلة</li>
                        <li>بطارية تدوم 22 ساعة</li>
                        <li>مثالي لتطوير iOS و macOS</li>
                    </ul>

                    <h2>2. Dell XPS 15</h2>
                    <p><strong>السعر:</strong> يبدأ من 1799 دولار</p>
                    <ul>
                        <li>تصميم أنيق وخفيف</li>
                        <li>شاشة OLED اختيارية</li>
                        <li>أداء ممتاز مع Intel Core i9</li>
                    </ul>

                    <h2>3. Lenovo ThinkPad X1 Carbon</h2>
                    <p><strong>السعر:</strong> يبدأ من 1649 دولار</p>
                    <ul>
                        <li>خفيف جداً (1.12 كجم)</li>
                        <li>لوحة مفاتيح ممتازة</li>
                        <li>متانة عالية</li>
                    </ul>

                    <h2>4. ASUS ROG Zephyrus G14</h2>
                    <p><strong>السعر:</strong> يبدأ من 1599 دولار</p>
                    <ul>
                        <li>قوي للألعاب والتطوير</li>
                        <li>شاشة 165Hz سلسة</li>
                        <li>محمول نسبياً</li>
                    </ul>

                    <h2>5. Framework Laptop 16</h2>
                    <p><strong>السعر:</strong> يبدأ من 1399 دولار</p>
                    <ul>
                        <li>قابل للترقية والإصلاح</li>
                        <li>صديق للبيئة</li>
                        <li>مجتمع دعم نشط</li>
                    </ul>

                    <h2>الخلاصة</h2>
                    <p>اختر حسب ميزانيتك واحتياجاتك. MacBook Pro هو الأفضل لمطوري Apple، بينما Dell XPS خيار ممتاز لمطوري Windows.</p>
                ',
                'image' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=1200',
                'read_time' => 12,
                'views' => 4321,
                'status' => 'published',
                'featured' => false,
                'published_at' => Carbon::now()->subDays(4),
                'category_id' => $hardware->id,
                'author_id' => $admin->id,
                'tags' => [],
            ],

            // ===== الأمن السيبراني (1 مقال) =====
            [
                'title' => 'دليلك الشامل لحماية نفسك من الاختراق في 2026',
                'slug' => 'complete-guide-cybersecurity-2026',
                'excerpt' => 'نصائح عملية وأساسية لحماية حساباتك وبياناتك من المتسللين والبرمجيات الخبيثة',
                'content' => '
                    <p>في عصر يتزايد فيه التهديدات السيبرانية، أصبح الأمن الرقمي ضرورة وليس رفاهية. في هذا الدليل الشامل، نغطي كل ما تحتاج معرفته لحماية نفسك.</p>

                    <h2>1. كلمات المرور القوية</h2>
                    <p>استخدم كلمات مرور طويلة ومعقدة:</p>
                    <ul>
                        <li>12 حرفاً على الأقل</li>
                        <li>مزيج من الأحرف الكبيرة والصغيرة والأرقام والرموز</li>
                        <li>لا تستخدم معلومات شخصية</li>
                        <li>استخدم مدير كلمات مرور مثل Bitwarden أو 1Password</li>
                    </ul>

                    <h2>2. المصادقة الثنائية (2FA)</h2>
                    <p>فعّل 2FA على جميع حساباتك المهمة:</p>
                    <ul>
                        <li>استخدم تطبيقات مثل Google Authenticator أو Authy</li>
                        <li>تجنب SMS 2FA إذا أمكن</li>
                        <li>احتفظ بـ Backup Codes في مكان آمن</li>
                    </ul>

                    <h2>3. تحديث البرامج</h2>
                    <p>التحديثات تحتوي على تصحيحات أمنية مهمة:</p>
                    <ul>
                        <li>فعّل التحديثات التلقائية</li>
                        <li>حدّث نظام التشغيل والمتصفح</li>
                        <li>لا تتجاهل تحذيرات التحديث</li>
                    </ul>

                    <h2>4. الحذر من التصيد الاحتيالي</h2>
                    <p>تعرف على علامات التصيد:</p>
                    <ul>
                        <li>روابط مشبوهة في الإيميلات</li>
                        <li>طلبات معلومات شخصية</li>
                        <li>عروض تبدو جيدة جداً لدرجة لا تصدق</li>
                        <li>أخطاء إملائية في الرسائل الرسمية</li>
                    </ul>

                    <h2>5. النسخ الاحتياطي</h2>
                    <p>احفظ نسخاً احتياطية من بياناتك:</p>
                    <ul>
                        <li>استخدم قاعدة 3-2-1 (3 نسخ، 2 وسائط، 1 خارج الموقع)</li>
                        <li>استخدم خدمات سحابية موثوقة</li>
                        <li>اختبر استعادة النسخ دورياً</li>
                    </ul>

                    <h2>6. الشبكة الآمنة</h2>
                    <ul>
                        <li>لا تستخدم WiFi عام بدون VPN</li>
                        <li>غيّر كلمة مرور الراوتر الافتراضية</li>
                        <li>استخدم WPA3 للتشفير</li>
                    </ul>

                    <h2>7. البرمجيات الأمنية</h2>
                    <ul>
                        <li>استخدم مضاد فيروسات موثوق</li>
                        <li>فعّل جدار الحماية (Firewall)</li>
                        <li>استخدم VPN عند الحاجة</li>
                    </ul>

                    <h2>الخلاصة</h2>
                    <p>الأمن السيبراني مسؤولية مستمرة. ابدأ بتطبيق هذه النصائح اليوم لحماية بياناتك الرقمية.</p>
                ',
                'image' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=1200',
                'read_time' => 13,
                'views' => 3210,
                'status' => 'published',
                'featured' => false,
                'published_at' => Carbon::now()->subDays(6),
                'category_id' => $security->id,
                'author_id' => $admin->id,
                'tags' => [],
            ],

            // ===== التقنيات الناشئة (1 مقال) =====
            [
                'title' => 'Blockchain beyond Crypto: تطبيقات عملية تغير العالم',
                'slug' => 'blockchain-beyond-crypto-applications',
                'excerpt' => 'استكشف كيف تُستخدم تقنية البلوكتشين في مجالات تتجاوز العملات الرقمية',
                'content' => '
                    <p>عندما نسمع كلمة Blockchain، نفكر مباشرة في البيتكوين والعملات الرقمية. لكن هذه التقنية لها تطبيقات عديدة ومهمة تتجاوز المجال المالي.</p>

                    <h2>ما هي تقنية Blockchain؟</h2>
                    <p>Blockchain هي سجل رقمي لامركزي يسجل المعاملات بشكل آمن وشفاف. كل كتلة تحتوي على بيانات ومربوطة بالكتلة السابقة، مما يجعل التلاعب بها شبه مستحيل.</p>

                    <h2>1. سلسلة التوريد</h2>
                    <p>تستخدم Blockchain لتتبع المنتجات من المصنع إلى المستهلك:</p>
                    <ul>
                        <li>ضمان أصالة المنتجات</li>
                        <li>تتبع الشحنات لحظياً</li>
                        <li>تقليل الاحتيال والفساد</li>
                    </ul>
                    <p>شركات مثل Walmart و Maersk تستخدم هذه التقنية بالفعل.</p>

                    <h2>2. الرعاية الصحية</h2>
                    <ul>
                        <li>تخزين السجلات الطبية بشكل آمن</li>
                        <li>مشاركة البيانات بين المستشفيات</li>
                        <li>تتبع الأدوية ومنع التزوير</li>
                    </ul>

                    <h2>3. التصويت الإلكتروني</h2>
                    <p>Blockchain يمكن أن يجعل التصويت:</p>
                    <ul>
                        <li>شفافاً وقابلاً للتحقق</li>
                        <li>آمناً من التلاعب</li>
                        <li>سهلاً للمواطنين في الخارج</li>
                    </ul>

                    <h2>4. العقارات</h2>
                    <ul>
                        <li>تسجيل الملكية بشكل آمن</li>
                        <li>تسهيل عمليات البيع والشراء</li>
                        <li>تقليل البيروقراطية</li>
                    </ul>

                    <h2>5. الهوية الرقمية</h2>
                    <p>Blockchain يمكن أن يوفر هوية رقمية:</p>
                    <ul>
                        <li>آمنة وغير قابلة للسرقة</li>
                        <li>يتحكم فيها المستخدم</li>
                        <li>تعمل عبر الحدود</li>
                    </ul>

                    <h2>6. الطاقة</h2>
                    <ul>
                        <li>تداول الطاقة بين الأفراد</li>
                        <li>تتبع مصادر الطاقة المتجددة</li>
                        <li>إدارة شبكات الطاقة الذكية</li>
                    </ul>

                    <h2>التحديات</h2>
                    <ul>
                        <li>استهلاك الطاقة (في بعض أنواع Blockchain)</li>
                        <li>التنظيم القانوني</li>
                        <li>التوعية والتبني</li>
                    </ul>

                    <h2>المستقبل</h2>
                    <p>يتوقع الخبراء أن تصبح Blockchain جزءاً أساسياً من البنية التحتية الرقمية العالمية خلال العقد القادم.</p>
                ',
                'image' => 'https://images.unsplash.com/photo-1639762681485-074b7f938ba0?w=1200',
                'read_time' => 11,
                'views' => 1890,
                'status' => 'published',
                'featured' => false,
                'published_at' => Carbon::now()->subDays(9),
                'category_id' => $emerging->id,
                'author_id' => $admin->id,
                'tags' => [],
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
