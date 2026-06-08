<?php

namespace App\Support;

class PortalMarketingPages
{
    public static function make(): array
    {
        return [
            'solutions' => self::solutions(),
            'resources' => self::resources(),
            'company' => self::company(),
            'markets' => self::markets(),
            'special' => self::special(),
        ];
    }

    private static function t(string $ar, string $en): string
    {
        return app()->getLocale() === 'ar' ? $ar : $en;
    }

    private static function mailTo(): string
    {
        return 'mailto:'.(config('mail.from.address') ?: 'support@corewise.local');
    }

    private static function solutions(): array
    {
        return [
            'hr-system' => [
                'eyebrow' => self::t('حلولنا', 'Our Solutions'),
                'title' => __('navbar.programs_menu.hr_system'),
                'subtitle' => __('navbar.programs_menu.hr_system_desc'),
                'bullets' => [
                    self::t('إدارة ملفات الموظفين والعقود والوثائق من مكان واحد.', 'Manage employee files, contracts, and records from one place.'),
                    self::t('ربط الحضور والإجازات والمهام وسجل العمليات داخل منصة موحدة.', 'Connect attendance, leave, tasks, and daily HR workflows inside one platform.'),
                    self::t('تمكين فرق HR والإدارة من المتابعة دون تشتت بين أدوات متعددة.', 'Give HR and management one connected workspace instead of scattered tools.'),
                ],
                'stats' => [
                    ['value' => '360°', 'label' => self::t('تغطية تشغيلية', 'Operational coverage')],
                    ['value' => '1', 'label' => self::t('منصة موحدة', 'Unified platform')],
                    ['value' => '24/7', 'label' => self::t('وصول مستمر', 'Always available')],
                ],
                'cards' => [
                    ['title' => self::t('لمن صممت', 'Built for'), 'text' => self::t('للشركات التي تريد منصة إدارة شركات واضحة تبدأ من ملفات الموظفين وتمتد حتى التقارير.', 'For teams that want a clear company management platform spanning employee records through reporting.')],
                    ['title' => self::t('القيمة التشغيلية', 'Operational value'), 'text' => self::t('تقليل الأعمال اليدوية وربط القرارات اليومية ببيانات محدثة داخل النظام.', 'Reduce manual work and keep daily decisions tied to current system data.')],
                    ['title' => self::t('لماذا صفحة مستقلة', 'Why a dedicated page'), 'text' => self::t('لكل حل الآن رابط واضح يمكن مشاركته مع العميل أو الفريق مباشرة.', 'Each solution now has a clear URL you can share directly.')],
                ],
                'sections' => [
                    ['title' => self::t('ما الذي يشمله النظام', 'What the system includes'), 'body' => self::t('تعرض هذه الصفحة بنية Corewise بشكل أوضح: بيانات الموظفين، الصلاحيات، المتابعة، والربط مع بقية المسارات.', 'This page presents Corewise structure more clearly: employee data, permissions, follow-up, and its connection to the rest of the platform.')],
                    ['title' => self::t('كيف يفيد الشركة', 'How it helps the company'), 'body' => self::t('بدل الانتقال بين ملفات وأدوات متفرقة، يصبح لديك مسار واحد قابل للمتابعة والقياس.', 'Instead of jumping across files and tools, you get one operational flow that is measurable and easier to follow.')],
                ],
                'primary' => ['label' => self::t('اطلب عرضًا تجريبيًا', 'Request a demo'), 'href' => route('demo')],
                'secondary' => ['label' => self::t('عرض الأسعار', 'View pricing'), 'href' => route('pricing')],
            ],
            'payroll' => [
                'eyebrow' => self::t('حلولنا', 'Our Solutions'),
                'title' => __('navbar.programs_menu.payroll'),
                'subtitle' => __('navbar.programs_menu.payroll_desc'),
                'bullets' => trans('pages.help.guides.payroll.bullets'),
                'stats' => [
                    ['value' => '100%', 'label' => self::t('دقة في الضرائب', 'Tax accuracy')],
                    ['value' => 'Auto', 'label' => self::t('حساب تلقائي للإضافي', 'Auto overtime')],
                    ['value' => '1', 'label' => self::t('سجل مالي موحد', 'Unified ledger')],
                ],
                'cards' => [
                    ['title' => self::t('حساب الضرائب والتأمينات تلقائياً', 'Automated Taxes & Insurance'), 'text' => self::t('يقوم Corewise بحساب ضريبة الدخل والتأمينات الاجتماعية بشكل تلقائي بناءً على القوانين المحلية.', 'Corewise automatically calculates income tax and social insurance based on localized country rules.')],
                    ['title' => self::t('الربط المباشر مع الحضور', 'Direct Attendance Link'), 'text' => self::t('يتم احتساب الخصومات الناتجة عن التأخير والغياب، بالإضافة للعمل الإضافي آلياً في مسير الرواتب.', 'Lateness, absence deductions, and overtime are automatically synced into the payroll run.')],
                    ['title' => self::t('معاملات مالية مرنة', 'Flexible Financial Transactions'), 'text' => self::t('أضف المكافآت والخصومات لمرة واحدة أو بشكل دوري، مع إمكانية ترحيل المعاملات المعلقة للشهر القادم.', 'Add one-time or recurring bonuses and penalties, with the ability to roll over pending transactions to the next month.')],
                ],
                'sections' => [
                    [
                        'title' => self::t('إدارة الرواتب الأساسية', 'Managing Basic Salaries'), 
                        'body' => self::t('تسجيل الرواتب الأساسية، البدلات، الخصومات الثابتة، والبيانات البنكية لكل موظف كقاعدة يعتمد عليها النظام.', 'Set up basic salaries, fixed allowances, deductions, and bank details for each employee as the system\'s foundation.')
                    ],
                    [
                        'title' => self::t('إضافة المعاملات المالية والمكافآت', 'Adding Financial Transactions'), 
                        'body' => self::t('إدراج المكافآت أو الخصومات الاستثنائية بكل سهولة، مع إمكانية جدولتها أو ترحيلها للأشهر القادمة.', 'Easily insert one-time bonuses or penalties, with options to schedule or roll them over to future months.')
                    ],
                    [
                        'title' => self::t('تزامن الحضور والعمل الإضافي', 'Syncing Attendance & Overtime'), 
                        'body' => self::t('يقوم النظام تلقائياً بربط ساعات التأخير، الغياب، والعمل الإضافي ليتم عكسها على المستحقات بدقة.', 'The system automatically links lateness, absence hours, and overtime to accurately reflect on dues.')
                    ],
                    [
                        'title' => self::t('حساب مسير الرواتب', 'Calculating Payroll Run'), 
                        'body' => self::t('بضغطة زر، يتم تجميع كل المعطيات السابقة لإنشاء مسير رواتب دقيق يشمل الضرائب والتأمينات وقسائم الدفع الجاهزة.', 'With a single click, all previous data is aggregated to create an accurate payroll run including taxes, insurance, and ready payslips.')
                    ],
                ],
                'primary' => ['label' => self::t('احجز عرضاً للرواتب', 'Book payroll demo'), 'href' => route('demo')],
                'secondary' => ['label' => self::t('تواصل معنا', 'Contact us'), 'href' => route('company.show', ['page' => 'contact'])],
            ],
            'attendance' => [
                'eyebrow' => self::t('حلولنا', 'Our Solutions'),
                'title' => __('navbar.programs_menu.attendance'),
                'subtitle' => __('navbar.programs_menu.attendance_desc'),
                'bullets' => trans('pages.help.guides.attendance.bullets'),
                'stats' => [
                    ['value' => 'GPS', 'label' => self::t('سياسات حضور مرنة', 'Flexible attendance rules')],
                    ['value' => 'Live', 'label' => self::t('متابعة لحظية', 'Live monitoring')],
                    ['value' => '1', 'label' => self::t('سجل موحد', 'Single attendance log')],
                ],
                'cards' => [
                    ['title' => self::t('للفرق اليومية', 'For daily operations'), 'text' => self::t('الموظف يسجل حضوره ويراجع سجله من نفس المسار الذي تتابعه الموارد البشرية.', 'Employees record attendance and review their history in the same workflow HR monitors.')],
                    ['title' => self::t('للمراجعة والإجازات', 'For review and leave'), 'text' => self::t('الحضور والانصراف والإجازات والتأخير تبقى مترابطة بدل التوزع بين أدوات منفصلة.', 'Attendance, leave, lateness, and review stay linked instead of spread across separate tools.')],
                    ['title' => self::t('للإدارة', 'For management'), 'text' => self::t('رابط مباشر يشرح ما يقدمه نظام الحضور داخل شركتك بدل الإحالة لصفحة مساعدة عامة.', 'A direct page explains your attendance workflow instead of sending visitors to generic help.')],
                ],
                'sections' => [
                    ['title' => self::t('ما الذي يقدمه', 'What it offers'), 'body' => self::t('سجل حضور موثق، متابعة تأخير، طلبات إجازة، ومؤشرات استخدام جاهزة للعرض والمتابعة.', 'It offers an auditable attendance log, lateness follow-up, leave requests, and operational indicators.')],
                    ['title' => self::t('لماذا هو مهم', 'Why it matters'), 'body' => self::t('الحضور ليس مجرد تسجيل وقت، بل مدخل لقرارات الرواتب والتقارير والانضباط اليومي.', 'Attendance is not just time capture; it feeds payroll, reporting, and daily discipline workflows.')],
                ],
                'primary' => ['label' => self::t('اطلب عرضًا للحضور', 'Request attendance demo'), 'href' => route('demo')],
                'secondary' => ['label' => self::t('استكشف الأسعار', 'Explore pricing'), 'href' => route('pricing')],
            ],
            'ats' => [
                'eyebrow' => self::t('حلولنا', 'Our Solutions'),
                'title' => self::t('نظام التوظيف و ATS', 'Recruitment and ATS'),
                'subtitle' => self::t('إدارة الوظائف والمرشحين وتحليل السير الذاتية من مسار واحد مرتبط بباقي دورة العمل.', 'Manage jobs, candidates, and resume analysis in one workflow connected to the rest of your operation.'),
                'bullets' => trans('pages.help.guides.ats.bullets'),
                'stats' => [
                    ['value' => 'ATS', 'label' => self::t('دورة توظيف', 'Hiring pipeline')],
                    ['value' => 'AI', 'label' => self::t('تحليل أولي', 'Initial analysis')],
                    ['value' => '1', 'label' => self::t('لوحة متابعة', 'Tracking board')],
                ],
                'cards' => [
                    ['title' => self::t('من النشر إلى القرار', 'From posting to decision'), 'text' => self::t('صفحة مستقلة تشرح كيف ينقل Corewise عملية التوظيف من الإعلانات إلى التقييم والمتابعة.', 'A dedicated page explains how Corewise moves hiring from job posting to evaluation and follow-up.')],
                    ['title' => self::t('لـ HR والفرق', 'For HR teams'), 'text' => self::t('المرشحون، الحالات، المواعيد، والتحليل كلها مرئية ضمن نظام واحد.', 'Candidates, statuses, schedules, and analysis are visible inside one system.')],
                    ['title' => self::t('قابلة للمشاركة', 'Shareable'), 'text' => self::t('أصبح لهذا الحل رابط خاص يمكنك استخدامه في العروض والتعريف بالشركة.', 'This solution now has its own URL you can use in demos and company introductions.')],
                ],
                'sections' => [
                    ['title' => self::t('كيف نستخدمه', 'How it works'), 'body' => self::t('ننظم مسار التوظيف داخل Corewise بحيث تكون الحركة من الوظيفة إلى المرشح ثم القرار قابلة للتتبع والتقارير.', 'We organize recruitment so the path from job opening to candidate to decision stays traceable and reportable.')],
                    ['title' => self::t('القيمة الفعلية', 'Practical value'), 'body' => self::t('يوفر وقت الفريق ويحسن توثيق القرارات ويمنع ضياع الملاحظات بين القنوات المختلفة.', 'It saves time, improves decision documentation, and prevents context from being lost across channels.')],
                ],
                'primary' => ['label' => self::t('شاهد ديمو التوظيف', 'See ATS demo'), 'href' => route('demo')],
                'secondary' => ['label' => self::t('استكشف الوظائف', 'Explore careers'), 'href' => route('careers.index')],
            ],
            'mobile' => [
                'eyebrow' => self::t('حلولنا', 'Our Solutions'),
                'title' => self::t('العمل عبر الجوال والفرق البعيدة', 'Mobile and remote work'),
                'subtitle' => self::t('استخدام Corewise من الهاتف أو أثناء العمل الميداني دون فقد وضوح السياسات أو السجلات.', 'Use Corewise on mobile or in remote operations without losing policy clarity or record quality.'),
                'bullets' => trans('pages.help.guides.mobile.bullets'),
                'stats' => [
                    ['value' => 'Remote', 'label' => self::t('جاهز للفرق البعيدة', 'Remote-ready')],
                    ['value' => 'Field', 'label' => self::t('مناسب للميدان', 'Field-friendly')],
                    ['value' => 'Sync', 'label' => self::t('مزامنة واضحة', 'Clear sync')],
                ],
                'cards' => [
                    ['title' => self::t('للموظف أثناء الحركة', 'For employees on the move'), 'text' => self::t('الحضور، الإشعارات، والمراجعات تبقى في متناول اليد حتى خارج المكتب.', 'Attendance, alerts, and reviews stay accessible even outside the office.')],
                    ['title' => self::t('للإدارة', 'For management'), 'text' => self::t('الفرق البعيدة لا تعني فقدان السيطرة على السجلات أو الموافقات.', 'Remote teams do not have to mean losing control over records or approvals.')],
                    ['title' => self::t('للشركة', 'For the company'), 'text' => self::t('صفحة مستقلة تشرح هذا المسار كجزء من قيمة Corewise وليس مجرد ملاحظة داخل المساعدة.', 'A dedicated page explains this workflow as part of Corewise value, not as a note inside help.')],
                ],
                'sections' => [
                    ['title' => self::t('ما الذي نضمنه', 'What we enable'), 'body' => self::t('نبني تجربة مناسبة للهواتف تركز على سرعة التنفيذ ووضوح الخطوات وسهولة التحقق من النتائج.', 'We build for fast mobile execution, clear steps, and easy verification of outcomes.')],
                    ['title' => self::t('متى تحتاجه', 'When you need it'), 'body' => self::t('إذا كان جزء من فريقك يعمل ميدانيًا أو عن بعد، فهذه الصفحة توضح كيف يدعمهم Corewise بوضوح.', 'If part of your team works remotely or in the field, this page explains that support clearly.')],
                ],
                'primary' => ['label' => self::t('اطلب عرضًا مناسبًا لفريقك', 'Request a tailored demo'), 'href' => route('demo')],
                'secondary' => ['label' => self::t('تواصل معنا', 'Contact us'), 'href' => route('company.show', ['page' => 'contact'])],
            ],
            'performance' => [
                'eyebrow' => self::t('حلولنا', 'Our Solutions'),
                'title' => self::t('المهام والأداء', 'Tasks and performance'),
                'subtitle' => self::t('متابعة العمل اليومي، المواعيد النهائية، المؤقت، وتقدم التنفيذ في صفحة واحدة.', 'Track day-to-day work, deadlines, timers, and progress from one connected page.'),
                'bullets' => trans('pages.help.guides.performance.bullets'),
                'stats' => [
                    ['value' => 'KPI', 'label' => self::t('متابعة تنفيذ', 'Execution tracking')],
                    ['value' => 'Time', 'label' => self::t('قياس وقت', 'Time tracking')],
                    ['value' => 'Live', 'label' => self::t('حالة مباشرة', 'Live status')],
                ],
                'cards' => [
                    ['title' => self::t('إدارة واضحة', 'Clear management'), 'text' => self::t('تعرض الصفحة كيف يربط Corewise بين المهام والتقدم والتسليمات القادمة.', 'The page shows how Corewise connects tasks, progress, and upcoming deadlines.')],
                    ['title' => self::t('قابلة للقياس', 'Measurable'), 'text' => self::t('المؤقت والسجلات يدعمان قراءة أفضل لعبء العمل والالتزام بالتسليم.', 'Timers and records support better visibility into workload and delivery discipline.')],
                    ['title' => self::t('للفرق النامية', 'For growing teams'), 'text' => self::t('كلما زاد عدد المهام، احتجت رابطًا يشرح هذا المسار كحل مستقل داخل المنصة.', 'As tasks grow, you need a link that explains this workflow as a standalone solution.')],
                ],
                'sections' => [
                    ['title' => self::t('قبل التنفيذ', 'Before execution'), 'body' => self::t('تحديد الأولوية والمدة التقديرية والحالة منذ البداية يجعل القياس لاحقًا أكثر دقة.', 'Setting priority, estimated duration, and status early makes later reporting much more accurate.')],
                    ['title' => self::t('بعد التنفيذ', 'After execution'), 'body' => self::t('توضح الصفحة كيف يتحول تنفيذ المهام إلى بيانات قابلة للعرض والمتابعة بدلاً من أن يظل عملًا غير موثق.', 'The page explains how completed work becomes visible and traceable instead of staying undocumented.')],
                ],
                'primary' => ['label' => self::t('استعرض مسار المهام', 'Explore task workflow'), 'href' => route('demo')],
                'secondary' => ['label' => self::t('افتح مركز المساعدة', 'Open help center'), 'href' => route('help')],
            ],
        ];
    }

    private static function resources(): array
    {
        return [
            'blog' => [
                'eyebrow' => self::t('الموارد', 'Resources'),
                'title' => __('navbar.resources_menu.blog'),
                'subtitle' => self::t(
                    'صفحة مستقلة تجمع رؤية Corewise حول إدارة الموارد البشرية والتشغيل اليومي والامتثال والنمو.',
                    'A dedicated page for Corewise insights on HR operations, compliance, and team growth.'
                ),
                'bullets' => [
                    self::t('مقالات عملية مرتبطة بتحديات الشركات في المنطقة وليست محتوى عام فقط.', 'Practical articles tied to real regional company workflows, not generic content.'),
                    self::t('طرح واضح لكيفية استخدام المنصة في الرواتب والحضور والتوظيف وإدارة الأداء.', 'Clear explanations of how the platform is used across payroll, attendance, recruitment, and performance.'),
                    self::t('رابط مباشر يمكن مشاركته مع العملاء والمهتمين لفهم توجه الشركة ومنهجها.', 'A direct URL you can share with prospects to explain the company direction and approach.'),
                ],
                'stats' => [
                    ['value' => 'Weekly', 'label' => self::t('إيقاع نشر', 'Publishing rhythm')],
                    ['value' => 'HR', 'label' => self::t('تركيز تخصصي', 'Focused domain')],
                    ['value' => 'MENA', 'label' => self::t('سياق إقليمي', 'Regional context')],
                ],
                'cards' => [
                    ['title' => self::t('محتوى تنفيذي', 'Operational content'), 'text' => self::t('نكتب بما يفيد صاحب القرار وفرق الموارد البشرية والتنفيذ اليومي داخل الشركات.', 'We write for decision makers, HR teams, and day-to-day operators inside companies.')],
                    ['title' => self::t('صوت الشركة', 'Company voice'), 'text' => self::t('هذه الصفحة تعرف الزائر على طريقة Corewise في التفكير والمنتجات والامتثال.', 'This page introduces how Corewise thinks about products, compliance, and operations.')],
                    ['title' => self::t('مشاركة أسهل', 'Easier sharing'), 'text' => self::t('بدلاً من الإحالة إلى المساعدة، أصبح للمدونة رابط مستقل وواضح.', 'Instead of redirecting to help, the blog now has its own clear landing page.')],
                ],
                'sections' => [
                    ['title' => self::t('ماذا ستجد هنا', 'What you will find here'), 'body' => self::t('محتوى يشرح الحالات العملية، أفضل الممارسات، وتحديثات التفكير المنتجّي داخل Corewise.', 'Content that explains practical scenarios, best practices, and product thinking inside Corewise.')],
                    ['title' => self::t('لمن هذه الصفحة', 'Who this page is for'), 'body' => self::t('للمهتمين بفهم الشركة قبل الشراء أو قبل حجز عرض توضيحي، وللفرق التي تريد مرجعاً سريعاً يشرح التوجه العام.', 'For visitors who want to understand the company before buying or booking a demo, and for teams that want a quick reference.')],
                ],
                'primary' => ['label' => self::t('احجز عرضاً توضيحياً', 'Book a demo'), 'href' => route('demo')],
                'secondary' => ['label' => self::t('تواصل معنا', 'Contact us'), 'href' => route('company.show', ['page' => 'contact'])],
            ],
            'guides' => [
                'eyebrow' => self::t('الموارد', 'Resources'),
                'title' => __('navbar.resources_menu.guides'),
                'subtitle' => self::t(
                    'صفحة تعريفية تجمع أدلة الاستخدام الرئيسية الخاصة بـ Corewise بشكل منفصل عن مركز المساعدة.',
                    'A dedicated landing page for the main Corewise guides, separate from the help center.'
                ),
                'bullets' => [
                    self::t('دليل واضح لمسارات الرواتب والحضور والتوظيف والمهام والجوال.', 'Clear guide coverage for payroll, attendance, recruitment, tasks, and mobile workflows.'),
                    self::t('مناسبة للعرض على العميل أو الفريق كصفحة تعريف سريعة قبل الدخول للتفاصيل.', 'Useful as a quick introduction page before diving into detailed documentation.'),
                    self::t('توضح كيف تنقسم الأدلة داخل المنصة وما الذي يخدم كل احتياج.', 'Shows how guides are organized inside the platform and what each one is meant to solve.'),
                ],
                'stats' => [
                    ['value' => '5+', 'label' => self::t('مسارات رئيسية', 'Core tracks')],
                    ['value' => 'Step', 'label' => self::t('شرح تدريجي', 'Step-by-step')],
                    ['value' => 'Live', 'label' => self::t('مرجع مستمر', 'Living reference')],
                ],
                'cards' => [
                    ['title' => self::t('قبل التطبيق', 'Before rollout'), 'text' => self::t('تساعد الصفحة العميل على فهم نطاق النظام قبل التفعيل أو التدريب.', 'The page helps clients understand platform scope before activation or training.')],
                    ['title' => self::t('أثناء التشغيل', 'During operations'), 'text' => self::t('يمكن استخدامها كمرجع سريع للفرق بدل البحث داخل صفحات متفرقة.', 'It can serve as a quick team reference instead of searching through scattered pages.')],
                    ['title' => self::t('رابط مستقل', 'Dedicated URL'), 'text' => self::t('أصبح للدليل الرئيسي صفحة منفصلة يمكن إرسالها مباشرة.', 'The guide collection now has its own page you can send directly.')],
                ],
                'sections' => [
                    ['title' => self::t('كيف نستخدمها', 'How we use it'), 'body' => self::t('نستخدم هذه الصفحة كبوابة تعريفية للأدلة، ثم ينتقل الزائر منها إلى مركز المساعدة عند الحاجة للتفاصيل التنفيذية.', 'We use this page as an introduction to the guides, then direct visitors to the help center for detailed instructions.')],
                    ['title' => self::t('ما الفرق عن المساعدة', 'How this differs from help'), 'body' => self::t('مركز المساعدة مخصص للدعم والتفاصيل، أما هذه الصفحة فمخصصة لتعريف الأدلة نفسها داخل قصة الشركة والمنتج.', 'The help center is for support and details, while this page introduces the guides within the broader product story.')],
                ],
                'primary' => ['label' => self::t('افتح مركز المساعدة', 'Open help center'), 'href' => route('help')],
                'secondary' => ['label' => self::t('استعرض الحلول', 'Explore solutions'), 'href' => route('solutions.show', ['page' => 'hr-system'])],
            ],
            'videos' => [
                'eyebrow' => self::t('الموارد', 'Resources'),
                'title' => __('navbar.resources_menu.videos'),
                'subtitle' => self::t(
                    'مكتبة مرئية تشرح تجربة Corewise بصورة سريعة ومباشرة للعميل والفريق.',
                    'A visual library page that explains the Corewise experience quickly and clearly.'
                ),
                'bullets' => [
                    self::t('تقديم مرئي لمسارات النظام الأساسية بدون الحاجة إلى شرح طويل.', 'Visual walkthroughs of the main product flows without requiring long explanations.'),
                    self::t('مناسبة للعروض البيعية والتعريف الداخلي والتدريب السريع.', 'Useful for sales walkthroughs, internal onboarding, and fast training.'),
                    self::t('صفحة منفصلة توضح جانب الشرح المرئي بدلاً من إحالته للمساعدة العامة.', 'A dedicated page for visual content instead of sending people to generic help.'),
                ],
                'stats' => [
                    ['value' => 'Video', 'label' => self::t('تنسيق مرئي', 'Visual format')],
                    ['value' => 'Fast', 'label' => self::t('استيعاب سريع', 'Fast learning')],
                    ['value' => 'Demo', 'label' => self::t('مناسب للعروض', 'Demo-friendly')],
                ],
                'cards' => [
                    ['title' => self::t('للعميل', 'For prospects'), 'text' => self::t('تسهل على العميل فهم المنتج من نظرة أولى قبل الدخول في التفاصيل.', 'It helps prospects understand the product at a glance before going deeper.')],
                    ['title' => self::t('للفريق الداخلي', 'For internal teams'), 'text' => self::t('تفيد فرق المبيعات والدعم في تقديم شرح موحد وسريع.', 'It gives sales and support teams a consistent, fast way to explain the platform.')],
                    ['title' => self::t('هوية أوضح', 'Clearer positioning'), 'text' => self::t('وجود صفحة مستقلة للفيديوهات يبرز أن المحتوى المرئي جزء من تجربة المنتج.', 'A separate videos page shows that visual explainers are part of the product experience.')],
                ],
                'sections' => [
                    ['title' => self::t('متى نستخدم هذه الصفحة', 'When to use this page'), 'body' => self::t('عند الحاجة إلى تعريف سريع بالمنصة أو عند مشاركة شرح أولي مع عميل محتمل أو فريق جديد.', 'Use this page when you need a fast product introduction for a prospect or a new internal team member.')],
                    ['title' => self::t('ما الذي يميزها', 'What makes it useful'), 'body' => self::t('الشرح المرئي يقلل الاحتكاك ويختصر وقت الوصول إلى الفهم، خصوصاً في العروض الأولية.', 'Visual explanation reduces friction and shortens the time to understanding, especially in early-stage demos.')],
                ],
                'primary' => ['label' => self::t('احجز عرضاً توضيحياً', 'Book a demo'), 'href' => route('demo')],
                'secondary' => ['label' => self::t('تواصل معنا', 'Contact us'), 'href' => route('company.show', ['page' => 'contact'])],
            ],
            'regulations' => [
                'eyebrow' => self::t('الموارد', 'Resources'),
                'title' => self::t('اللوائح والامتثال الإقليمي', 'Regional regulations and compliance'),
                'subtitle' => self::t(
                    'صفحة مستقلة تعرف بطريقة Corewise في الامتثال للأسواق العربية وربط اللوائح بالتشغيل اليومي.',
                    'A dedicated page explaining how Corewise approaches compliance across Arab markets and daily operations.'
                ),
                'bullets' => [
                    self::t('شرح واضح لكيفية ربط الرواتب والحضور والإجازات بالمتطلبات المحلية.', 'Clear explanation of how payroll, attendance, and leave connect to local requirements.'),
                    self::t('ربط مباشر بصفحات الأسواق المنفصلة لكل دولة بدل صفحة مساعدة عامة.', 'Direct links to dedicated market pages for each country instead of a generic help page.'),
                    self::t('محتوى مناسب للعروض التجارية والتعريف بالشركة في أسواق متعددة.', 'Useful content for commercial discussions and company positioning across multiple markets.'),
                ],
                'stats' => [
                    ['value' => '6+', 'label' => self::t('أسواق مدعومة', 'Supported markets')],
                    ['value' => 'Local', 'label' => self::t('امتثال محلي', 'Local compliance')],
                    ['value' => 'HR', 'label' => self::t('تشغيل الشركات', 'Company operations')],
                ],
                'cards' => [
                    ['title' => self::t('صفحات سوق مستقلة', 'Dedicated market pages'), 'text' => self::t('كل سوق أصبح له رابط مستقل يشرح ملاءمة Corewise له بوضوح.', 'Each market now has its own URL explaining how Corewise fits it clearly.')],
                    ['title' => self::t('استخدام عملي', 'Practical framing'), 'text' => self::t('لا نعرض اللوائح كقائمة جامدة، بل كجزء من تشغيل الموارد البشرية اليومي.', 'We frame regulations as part of day-to-day HR operations, not as a static checklist.')],
                    ['title' => self::t('قيمة بيعية', 'Commercial value'), 'text' => self::t('تسهل الصفحة شرح الامتثال للعميل قبل التعمق في التفاصيل التقنية أو القانونية.', 'This page makes it easier to explain compliance before diving into technical or legal detail.')],
                ],
                'sections' => [
                    ['title' => self::t('كيف نبني الرسالة', 'How we present it'), 'body' => self::t('نوضح امتثال Corewise داخل كل سوق بلغة تشغيلية مرتبطة بالحضور والرواتب والمستندات وسير العمل.', 'We present Corewise compliance in each market through operational language tied to attendance, payroll, documents, and workflows.')],
                    ['title' => self::t('الخطوة التالية', 'Next step'), 'body' => self::t('بعد الصفحة العامة يمكن الانتقال إلى صفحة السوق المناسبة أو التواصل معنا حسب احتياج الشركة.', 'After this overview, visitors can move to the relevant market page or contact us based on company needs.')],
                ],
                'primary' => ['label' => self::t('استعرض أسواقنا', 'Explore our markets'), 'href' => route('markets.show', ['page' => 'mena'])],
                'secondary' => ['label' => self::t('تواصل معنا', 'Contact us'), 'href' => route('company.show', ['page' => 'contact'])],
            ],
        ];
    }

    private static function company(): array
    {
        return [
            'about' => [
                'eyebrow' => self::t('عن الشركة', 'About the company'),
                'title' => self::t('عن Corewise', 'About Corewise'),
                'subtitle' => self::t(
                    'نطوّر منصة إدارة الشركات تركّز على التشغيل الواضح، الامتثال، وتبسيط حياة فرق الإدارة.',
                    'We build an HR platform focused on clear operations, compliance, and simplifying work for HR and management teams.'
                ),
                'bullets' => [
                    self::t('نربط الملفات والرواتب والحضور والمهام والمستندات داخل منصة واحدة.', 'We connect files, payroll, attendance, tasks, and documents in one platform.'),
                    self::t('نصمم المنتج بما يناسب شركات المنطقة واحتياجاتها التشغيلية اليومية.', 'We design the product around regional companies and their daily operational needs.'),
                    self::t('كل صفحة تعريفية الآن مستقلة لتوضح الشركة والمنتج بصورة أدق وأسهل للمشاركة.', 'Each company-facing page is now independent so the product story is clearer and easier to share.'),
                ],
                'stats' => [
                    ['value' => '1', 'label' => self::t('منصة موحدة', 'Unified platform')],
                    ['value' => 'MENA', 'label' => self::t('تركيز إقليمي', 'Regional focus')],
                    ['value' => 'HR', 'label' => self::t('تخصص واضح', 'Clear specialization')],
                ],
                'cards' => [
                    ['title' => self::t('ما الذي نبنيه', 'What we build'), 'text' => self::t('نبني تجربة تشغيلية متكاملة للموارد البشرية تبدأ من البيانات وتنتهي بالقرار والتقرير.', 'We build an integrated HR operating experience that starts with data and ends with decision and reporting.')],
                    ['title' => self::t('كيف نفكر', 'How we think'), 'text' => self::t('نركز على الحل العملي، لا على التعقيد النظري، لذلك تأتي الصفحات والمنتجات بصياغة مباشرة وواضحة.', 'We focus on practical outcomes instead of abstract complexity, so our products and pages stay direct and clear.')],
                    ['title' => self::t('لمن نعمل', 'Who we serve'), 'text' => self::t('نخدم الشركات التي تحتاج إلى منصة عربية واضحة تدعم النمو والضبط التشغيلي معاً.', 'We serve companies that want a clear regional HR platform supporting both growth and operational control.')],
                ],
                'sections' => [
                    ['title' => self::t('رسالتنا', 'Our mission'), 'body' => self::t('تبسيط إدارة الموارد البشرية في الشركات العربية عبر أدوات مترابطة يمكن الوثوق بها يومياً.', 'To simplify HR management in Arab companies through connected tools teams can rely on every day.')],
                    ['title' => self::t('لماذا صفحة مستقلة', 'Why this page exists'), 'body' => self::t('لأن صفحة "عن الشركة" يجب أن تشرح Corewise مباشرة، لا أن تعود إلى مركز المساعدة.', 'Because an about page should explain Corewise directly, not redirect visitors to the help center.')],
                ],
                'primary' => ['label' => self::t('احجز عرضاً توضيحياً', 'Book a demo'), 'href' => route('demo')],
                'secondary' => ['label' => self::t('تواصل معنا', 'Contact us'), 'href' => route('company.show', ['page' => 'contact'])],
            ],
            'team' => [
                'eyebrow' => self::t('عن الشركة', 'About the company'),
                'title' => self::t('فريق Corewise', 'The Corewise team'),
                'subtitle' => self::t(
                    'فريق يجمع بين فهم المنتج والتشغيل والاحتياج المحلي حتى تبقى المنصة عملية وقابلة للتوسع.',
                    'A team that combines product thinking, operations, and local context so the platform stays practical and scalable.'
                ),
                'bullets' => [
                    self::t('نعمل من منظور المنتج والتنفيذ، لا من منظور العرض فقط.', 'We work from a product-and-execution mindset, not just a presentation layer.'),
                    self::t('نترجم احتياجات الموارد البشرية الفعلية إلى مسارات استخدام واضحة داخل النظام.', 'We turn real HR needs into clear operational flows inside the platform.'),
                    self::t('هذه الصفحة تعطي صورة مباشرة عن الفريق بدل دمجها داخل صفحة مساعدة عامة.', 'This page gives a direct picture of the team instead of burying it inside generic help.'),
                ],
                'stats' => [
                    ['value' => 'Product', 'label' => self::t('بناء منتج', 'Product building')],
                    ['value' => 'Support', 'label' => self::t('دعم مستمر', 'Ongoing support')],
                    ['value' => 'Growth', 'label' => self::t('تطوير مستمر', 'Continuous growth')],
                ],
                'cards' => [
                    ['title' => self::t('هندسة وتجربة', 'Engineering and experience'), 'text' => self::t('نجمع بين التطوير والتصميم حتى تكون المسارات واضحة وسهلة في الاستخدام اليومي.', 'We combine engineering and experience design so workflows stay clear in daily use.')],
                    ['title' => self::t('خبرة تشغيلية', 'Operational understanding'), 'text' => self::t('نعرف كيف تعمل فرق HR فعلياً داخل الشركات، وهذا ينعكس على بنية المنتج.', 'We understand how HR teams actually work inside companies, and that shapes the platform.')],
                    ['title' => self::t('قرب من العميل', 'Close to customers'), 'text' => self::t('فريقنا يبقى قريباً من احتياجات العملاء في البيع، التفعيل، والدعم بعد الإطلاق.', 'Our team stays close to customer needs during sales, rollout, and post-launch support.')],
                ],
                'sections' => [
                    ['title' => self::t('كيف نعمل', 'How we work'), 'body' => self::t('نحافظ على دورات تطوير سريعة، واستجابة مباشرة للملاحظات، وربط واضح بين المنتج والعميل.', 'We keep fast product cycles, direct feedback loops, and a clear connection between product and customer.')],
                    ['title' => self::t('متى تفيد هذه الصفحة', 'When this page helps'), 'body' => self::t('عند تعريف العميل بالشركة أو عند بناء ثقة أولية قبل التعاقد أو الشراكة.', 'It helps when introducing the company or building trust before a contract or partnership.')],
                ],
                'primary' => ['label' => self::t('تواصل مع الفريق', 'Contact the team'), 'href' => route('company.show', ['page' => 'contact'])],
                'secondary' => ['label' => self::t('الوظائف', 'Careers'), 'href' => route('careers.index')],
            ],
            'contact' => [
                'eyebrow' => self::t('عن الشركة', 'About the company'),
                'title' => self::t('تواصل مع Corewise', 'Contact Corewise'),
                'subtitle' => self::t(
                    'صفحة اتصال مستقلة للوصول إلى فريقنا بخصوص العروض التوضيحية، الشراكات، والاستفسارات التجارية.',
                    'A dedicated contact page to reach our team for demos, partnerships, and commercial questions.'
                ),
                'bullets' => [
                    self::t('تواصل واضح ومباشر بدلاً من إخفاء بيانات التواصل داخل مركز المساعدة.', 'A clear direct contact page instead of hiding contact inside the help center.'),
                    self::t('مناسبة للطلبات التجارية، الاستفسارات العامة، وفرص الشراكة.', 'Suitable for commercial inquiries, general questions, and partnership opportunities.'),
                    self::t('يمكن استخدامها كرابط ثابت في الفوتر والـ navbar والرسائل العامة.', 'It can now serve as a stable URL in the footer, navbar, and public emails.'),
                ],
                'stats' => [
                    ['value' => 'Sales', 'label' => self::t('استفسارات تجارية', 'Commercial inquiries')],
                    ['value' => 'Demo', 'label' => self::t('حجوزات العرض', 'Demo requests')],
                    ['value' => 'Support', 'label' => self::t('توجيه للدعم', 'Support routing')],
                ],
                'cards' => [
                    ['title' => self::t('البريد', 'Email'), 'text' => self::t('يمكنك استخدام البريد الرسمي للوصول إلى فريق Corewise حسب نوع الطلب.', 'You can use the official email channel to reach the Corewise team based on the nature of your request.')],
                    ['title' => self::t('العروض التوضيحية', 'Demo requests'), 'text' => self::t('إذا كنت تريد عرضاً عملياً للنظام، فهذه الصفحة هي نقطة البداية الصحيحة.', 'If you want a practical product walkthrough, this page is the right starting point.')],
                    ['title' => self::t('الشراكات', 'Partnerships'), 'text' => self::t('نستقبل من خلالها أيضاً طلبات الشراكة والتكاملات والتعاون التجاري.', 'We also use it for partnerships, integrations, and strategic collaboration.')],
                ],
                'sections' => [
                    ['title' => self::t('ماذا يحدث بعد التواصل', 'What happens after contact'), 'body' => self::t('نوجّه الطلب إلى المسار المناسب: عرض توضيحي، مبيعات، شراكات، أو دعم، ثم نتابع بحسب الحالة.', 'We route the request to the right path: demo, sales, partnerships, or support, then follow up accordingly.')],
                    ['title' => self::t('لماذا هذه الصفحة مهمة', 'Why this page matters'), 'body' => self::t('لأن صفحة "اتصل بنا" يجب أن تكون مستقلة وواضحة وسهلة المشاركة، لا مجرد رابط إلى صفحة مساعدة عامة.', 'Because a contact page should be dedicated, clear, and easy to share, not just a help redirect.')],
                ],
                'primary' => ['label' => self::t('راسلنا الآن', 'Email us now'), 'href' => self::mailTo()],
                'secondary' => ['label' => self::t('احجز عرضاً توضيحياً', 'Book a demo'), 'href' => route('demo')],
            ],
            'partners' => [
                'eyebrow' => self::t('عن الشركة', 'About the company'),
                'title' => self::t('شركاء Corewise', 'Corewise partners'),
                'subtitle' => self::t(
                    'صفحة مستقلة تشرح كيف نتعاون مع الشركاء في التنفيذ، التوزيع، والتكاملات ذات القيمة.',
                    'A dedicated page explaining how we work with partners in implementation, distribution, and valuable integrations.'
                ),
                'bullets' => [
                    self::t('مناسبة للتعريف بعلاقات الشراكة بدلاً من تركها كرابط داخل المساعدة.', 'Useful for introducing partnerships instead of burying them inside help.'),
                    self::t('توضح كيف ندير التكاملات وفرص التوسع المشترك في المنطقة.', 'It explains how we handle integrations and joint regional growth opportunities.'),
                    self::t('تخدم الشركاء المحتملين والعملاء الذين يريدون معرفة شبكة العمل حول المنتج.', 'It serves potential partners and clients who want to understand the ecosystem around the product.'),
                ],
                'stats' => [
                    ['value' => 'Alliances', 'label' => self::t('شراكات', 'Alliances')],
                    ['value' => 'API', 'label' => self::t('تكاملات', 'Integrations')],
                    ['value' => 'MENA', 'label' => self::t('توسع إقليمي', 'Regional reach')],
                ],
                'cards' => [
                    ['title' => self::t('تنفيذ', 'Implementation'), 'text' => self::t('نتعاون مع شركاء يساعدون في التفعيل والتبني داخل الشركات.', 'We work with partners who support implementation and adoption inside organizations.')],
                    ['title' => self::t('تكامل', 'Integration'), 'text' => self::t('الشراكات التقنية جزء من بناء منظومة تشغيل متصلة حول Corewise.', 'Technical partnerships are part of building a connected operating ecosystem around Corewise.')],
                    ['title' => self::t('رابط أوضح', 'Clearer link'), 'text' => self::t('هذه الصفحة تمنح الشركاء المحتملين رابطاً مباشراً يشرح المسار دون إحالة عامة.', 'This page gives potential partners a direct link that explains the partnership path without a generic redirect.')],
                ],
                'sections' => [
                    ['title' => self::t('من نبحث عنه', 'Who we work with'), 'body' => self::t('شركاء تنفيذ، مزودي خدمات، جهات تقنية، أو فرق تبحث عن توسيع القيمة حول منتج الموارد البشرية.', 'Implementation partners, service providers, technical firms, or teams looking to extend value around an HR platform.')],
                    ['title' => self::t('كيف نبدأ', 'How to start'), 'body' => self::t('نبدأ عادة بمحادثة تعريفية لفهم نوع الشراكة والهدف التجاري والتشغيلي منها.', 'We usually start with an introductory conversation to define the partnership type and intended outcomes.')],
                ],
                'primary' => ['label' => self::t('ناقش فرصة شراكة', 'Discuss a partnership'), 'href' => route('company.show', ['page' => 'contact'])],
                'secondary' => ['label' => self::t('احجز عرضاً توضيحياً', 'Book a demo'), 'href' => route('demo')],
            ],
        ];
    }

    private static function special(): array
    {
        return [
            'demo' => [
                'eyebrow' => self::t('ابدأ معنا', 'Get started'),
                'title' => self::t('احجز عرض Corewise', 'Book an Corewise demo'),
                'subtitle' => self::t(
                    'صفحة مستقلة لشرح ما الذي تتوقعه من العرض التوضيحي وكيف يبدأ التقييم الصحيح للمنصة.',
                    'A dedicated page explaining what to expect from the demo and how to start evaluating the platform properly.'
                ),
                'bullets' => [
                    self::t('نراجع معك المسارات المناسبة لشركتك: الحضور، الرواتب، التوظيف، أو التشغيل الكامل.', 'We review the workflows most relevant to your company: attendance, payroll, recruitment, or full operations.'),
                    self::t('العرض يركز على الحالات العملية وليس فقط واجهات النظام.', 'The demo focuses on practical use cases, not just interface screens.'),
                    self::t('أصبح للعروض التوضيحية رابط مستقل بدلاً من إحالته إلى صفحة المساعدة.', 'Demos now have a dedicated URL instead of being routed through the help page.'),
                ],
                'stats' => [
                    ['value' => 'Demo', 'label' => self::t('جلسة عملية', 'Practical session')],
                    ['value' => 'Fit', 'label' => self::t('تقييم ملاءمة', 'Fit assessment')],
                    ['value' => 'Next', 'label' => self::t('خطوات واضحة', 'Clear next steps')],
                ],
                'cards' => [
                    ['title' => self::t('ماذا يشمل العرض', 'What the demo covers'), 'text' => self::t('نحدد معك السيناريوهات الأساسية ونوضح كيف يعمل Corewise داخلها.', 'We define the core scenarios with you and show how Corewise handles them.')],
                    ['title' => self::t('لمن هذه الصفحة', 'Who this page is for'), 'text' => self::t('لأي عميل محتمل يريد فهم الخطوة التالية بوضوح قبل التسجيل أو التواصل.', 'For any prospect who wants clarity on the next step before signing up or reaching out.')],
                    ['title' => self::t('بعد العرض', 'After the demo'), 'text' => self::t('يمكن الانتقال بعدها إلى التسجيل، التسعير، أو النقاش التفصيلي حسب حجم الشركة واحتياجها.', 'After the session, visitors can move to signup, pricing, or deeper discussion based on company needs.')],
                ],
                'sections' => [
                    ['title' => self::t('كيف نستعد', 'How we prepare'), 'body' => self::t('كلما كانت الحالة التشغيلية أوضح، أصبح العرض أكثر فائدة لأنه يركز على المشكلات الفعلية لا على العرض العام فقط.', 'The clearer your operational context is, the more useful the demo becomes because it focuses on real problems instead of a generic tour.')],
                    ['title' => self::t('كيف تبدأ', 'How to start'), 'body' => self::t('يمكنك بدء التجربة أو التواصل معنا مباشرة، وسنوجهك إلى المسار الأنسب حسب احتياج شركتك.', 'You can start a trial or contact us directly, and we will guide you to the most appropriate path for your company.')],
                ],
                'primary' => ['label' => self::t('سجل حسابك الآن', 'Create your account'), 'href' => route('register')],
                'secondary' => ['label' => self::t('تواصل معنا', 'Contact us'), 'href' => route('company.show', ['page' => 'contact'])],
            ],
        ];
    }

    private static function markets(): array
    {
        return [
            'mena' => self::menaMarketPage(),
            'saudi' => self::marketPage('saudi'),
            'egypt' => self::marketPage('egypt'),
            'uae' => self::marketPage('uae'),
            'kuwait' => self::marketPage('kuwait'),
            'iraq' => self::marketPage('iraq'),
            'jordan' => self::marketPage('jordan'),
        ];
    }

    private static function menaMarketPage(): array
    {
        return [
            'eyebrow' => self::t('الأسواق والتنظيم', 'Markets and compliance'),
            'title' => __('navbar.countries.mena'),
            'subtitle' => self::t(
                'صفحة إقليمية مستقلة توضح كيف يقدّم Corewise نفسه للشركات في الشرق الأوسط وشمال أفريقيا.',
                'A dedicated regional page showing how Corewise positions itself for companies across MENA.'
            ),
            'bullets' => [
                self::t('تغطية تشغيلية للأسواق العربية الأكثر طلباً في الرواتب والحضور وإدارة الموارد البشرية.', 'Operational coverage for key Arab markets across payroll, attendance, and HR workflows.'),
                self::t('صفحات فرعية مستقلة لكل سوق عند الحاجة إلى عرض أكثر تخصيصاً.', 'Dedicated sub-pages for each market when a more tailored story is needed.'),
                self::t('رسالة موحدة عن الشركة مع مرونة كافية لخصوصية كل دولة.', 'One coherent company message with enough flexibility for each local market.'),
            ],
            'stats' => [
                ['value' => 'MENA', 'label' => self::t('تركيز إقليمي', 'Regional focus')],
                ['value' => '6+', 'label' => self::t('أسواق منفصلة', 'Dedicated markets')],
                ['value' => 'HR', 'label' => self::t('تشغيل محلي', 'Localized operations')],
            ],
            'cards' => [
                ['title' => self::t('لماذا صفحة إقليمية', 'Why a regional page'), 'text' => self::t('لأن بعض الزوار يريدون فهم تغطية Corewise للمنطقة ككل قبل الدخول في تفاصيل كل دولة.', 'Some visitors want to understand Corewise regional coverage before diving into specific countries.')],
                ['title' => self::t('كيف نستخدمها', 'How we use it'), 'text' => self::t('نستخدمها كنقطة دخول عامة لشرح الامتثال والمرونة في الأسواق العربية.', 'We use it as a top-level entry point to explain compliance and flexibility across Arab markets.')],
                ['title' => self::t('ما بعدها', 'What comes next'), 'text' => self::t('بعدها ينتقل الزائر إلى صفحة الدولة المناسبة أو إلى التواصل التجاري بحسب الحاجة.', 'After that, visitors move to the relevant country page or straight to a commercial conversation.')],
            ],
            'sections' => [
                ['title' => self::t('الصورة العامة', 'The broader picture'), 'body' => self::t('Corewise ليس رسالة موحدة جامدة، بل منصة تحافظ على جوهر واحد مع تقديم أوضح لكل سوق في المنطقة.', 'Corewise is not a rigid one-size-fits-all message; it keeps one core while presenting itself more clearly in each market.')],
                ['title' => self::t('كيف تختار الصفحة المناسبة', 'How to choose the right page'), 'body' => self::t('إذا كنت تقدم المنصة بشكل عام فاستخدم هذه الصفحة، وإذا كنت تناقش دولة بعينها فانتقل إلى صفحتها المباشرة.', 'Use this page for a broad regional introduction, and move to a country page when discussing a specific market.')],
            ],
            'primary' => ['label' => self::t('تواصل معنا', 'Contact us'), 'href' => route('company.show', ['page' => 'contact'])],
            'secondary' => ['label' => self::t('احجز عرضاً توضيحياً', 'Book a demo'), 'href' => route('demo')],
        ];
    }

    private static function marketPage(string $market): array
    {
        return [
            'eyebrow' => self::t('الأسواق والتنظيم', 'Markets and compliance'),
            'title' => __('navbar.countries.'.$market),
            'subtitle' => self::t(
                'صفحة مستقلة توضّح كيف يقدّم Corewise نفسه لهذا السوق ولماذا يعد مناسبًا لاحتياجاته التشغيلية.',
                'A dedicated page showing how Corewise fits this market and its operational needs.'
            ),
            'bullets' => [
                __('home.compliance.'.$market.'.feature1'),
                __('home.compliance.'.$market.'.feature2'),
                __('home.compliance.'.$market.'.feature3'),
            ],
            'stats' => [
                ['value' => 'Local', 'label' => self::t('سياق تشغيلي', 'Operational context')],
                ['value' => 'HR', 'label' => self::t('ملاءمة الشركات', 'Company fit')],
                ['value' => 'Live', 'label' => self::t('رابط مستقل', 'Dedicated page')],
            ],
            'cards' => [
                [
                    'title' => self::t('التغطية', 'Coverage'),
                    'text' => __('home.compliance.'.$market.'.feature4'),
                ],
                [
                    'title' => self::t('قيمة الصفحة المنفصلة', 'Value of a dedicated page'),
                    'text' => self::t(
                        'بدل الإحالة لمركز المساعدة، أصبح لهذا السوق رابط مباشر يمكن استخدامه في العروض والتواصل.',
                        'Instead of redirecting visitors to help, this market now has its own shareable page.'
                    ),
                ],
                [
                    'title' => self::t('كيف نستخدمها', 'How we use it'),
                    'text' => self::t(
                        'نستخدم الصفحة لتوضيح ملاءمة Corewise لهذا السوق ضمن صورة موحدة عن الشركة.',
                        'We use this page to explain how Corewise fits this market inside one coherent company story.'
                    ),
                ],
            ],
            'sections' => [
                [
                    'title' => self::t('لماذا هذا السوق', 'Why this market'),
                    'body' => self::t(
                        'تختلف احتياجات الشركات من سوق لآخر، لذلك خصصنا صفحة مستقلة تعطي هذا السوق تعريفه المباشر.',
                        'Business expectations vary by market, so this market gets its own direct page and message.'
                    ),
                ],
                [
                    'title' => self::t('كيف نربطه بالمنصة', 'How it connects to the platform'),
                    'body' => self::t(
                        'نحافظ على نفس جوهر Corewise مع عرض أكثر ملاءمة للسياق المحلي واللغة والاحتياج التشغيلي.',
                        'We keep the same Corewise core while presenting it in a way that better matches local context and language.'
                    ),
                ],
            ],
            'primary' => ['label' => self::t('اطلب عرضًا لهذا السوق', 'Request a demo for this market'), 'href' => route('demo')],
            'secondary' => ['label' => self::t('تواصل معنا', 'Contact us'), 'href' => route('company.show', ['page' => 'contact'])],
        ];
    }
}
