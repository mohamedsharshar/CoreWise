<?php $__env->startSection('title', $page['title']); ?>

<?php $__env->startSection('content'); ?>
<?php
    $isArabic = app()->getLocale() === 'ar';
    $group = $pageGroup ?? 'solutions';
    $slug = $pageSlug ?? 'default';
    $key = $group . ':' . $slug;

    $bullets = collect($page['bullets'] ?? [])->filter()->values();
    $stats = collect($page['stats'] ?? [])->filter()->values();
    $cards = collect($page['cards'] ?? [])->filter()->values();
    $sections = collect($page['sections'] ?? [])->filter()->values();
    $backHref = route('home');
    $backLabel = $isArabic ? 'العودة إلى الصفحة الرئيسية' : 'Back to home';

    $bulletIcons = ['fa-shield-halved', 'fa-bolt', 'fa-chart-line', 'fa-layer-group'];
    $cardIcons = ['fa-compass-drafting', 'fa-briefcase', 'fa-chart-column', 'fa-network-wired'];
    $stepIcons = ['fa-diagram-project', 'fa-gears', 'fa-road', 'fa-wave-square'];

    $base = [
        'solutions' => ['layout' => 'solution', 'scene_first' => false, 'p' => '#0E6F7B', 's' => '#2F636A', 'a' => '#24464A', 'x' => '#183B3F', 'bg' => '#edf6f7', 'img' => asset('images/694146bcb972221e7607484c_ess-desktop-bg.webp'), 'mini' => asset('images/logo.svg'), 'label' => $isArabic ? 'لوحة تشغيل' : 'Operations board', 'accent' => $isArabic ? 'بشكل أوضح' : 'made clearer', 'chips' => $isArabic ? ['منصة موحدة', 'قرار أسرع', 'وضوح يومي'] : ['Unified platform', 'Faster decisions', 'Daily clarity']],
        'resources' => ['layout' => 'resource', 'scene_first' => true, 'p' => '#0E6F7B', 's' => '#24464A', 'a' => '#2F636A', 'x' => '#183B3F', 'bg' => '#eff7f8', 'img' => asset('images/Ai.jpg'), 'mini' => asset('images/logo.png'), 'label' => $isArabic ? 'مكتبة مرئية' : 'Visual library', 'accent' => $isArabic ? 'بمسار أوضح' : 'with clearer flow', 'chips' => $isArabic ? ['محتوى', 'أدلة', 'فيديوهات'] : ['Content', 'Guides', 'Videos']],
        'company' => ['layout' => 'company', 'scene_first' => true, 'p' => '#0E6F7B', 's' => '#183B3F', 'a' => '#2F636A', 'x' => '#24464A', 'bg' => '#edf6f7', 'img' => asset('images/Hrgenie.svg'), 'mini' => asset('images/logo.png'), 'label' => $isArabic ? 'هوية الشركة' : 'Company identity', 'accent' => $isArabic ? 'بصورة أقرب' : 'in a clearer form', 'chips' => $isArabic ? ['ثقة', 'فريق', 'رسالة'] : ['Trust', 'Team', 'Story']],
        'markets' => ['layout' => 'market', 'scene_first' => true, 'p' => '#0E6F7B', 's' => '#0E3237', 'a' => '#2F636A', 'x' => '#183B3F', 'bg' => '#eaf4f5', 'img' => asset('images/logo.svg'), 'mini' => asset('images/Hrgenie.svg'), 'label' => $isArabic ? 'ملف السوق' : 'Market profile', 'accent' => $isArabic ? 'بلغة السوق' : 'for the local market', 'chips' => $isArabic ? ['محلي', 'مرن', 'قابل للمشاركة'] : ['Local', 'Flexible', 'Shareable']],
        'special' => ['layout' => 'demo', 'scene_first' => false, 'p' => '#0E6F7B', 's' => '#24464A', 'a' => '#2F636A', 'x' => '#183B3F', 'bg' => '#eaf4f5', 'img' => asset('images/Ai.jpg'), 'mini' => asset('images/logo.png'), 'label' => $isArabic ? 'جلسة توضيحية' : 'Demo session', 'accent' => $isArabic ? 'بجلسة عملية' : 'through a practical session', 'chips' => $isArabic ? ['جلسة', 'سيناريوهات', 'خطوات'] : ['Session', 'Scenarios', 'Next steps']],
    ];

    $over = [
        'solutions:payroll' => ['img' => asset('images/logo.png'), 'mini' => asset('images/Hrgenie.svg'), 'label' => $isArabic ? 'إيقاع الرواتب' : 'Payroll rhythm', 'accent' => $isArabic ? 'بدقة شهرية' : 'with monthly precision', 'chips' => $isArabic ? ['إجمالي', 'صافي', 'اعتماد'] : ['Gross', 'Net', 'Approval']],
        'solutions:attendance' => ['p' => '#0E6F7B', 's' => '#2F636A', 'a' => '#24464A', 'img' => asset('images/phone_image.jfif'), 'mini' => asset('images/mobile_img2.png'), 'label' => $isArabic ? 'متابعة الحضور' : 'Attendance tracking', 'accent' => $isArabic ? 'في الوقت الصحيح' : 'at the right moment', 'chips' => $isArabic ? ['ورديات', 'طلبات', 'تنبيهات'] : ['Shifts', 'Requests', 'Alerts']],
        'solutions:ats' => ['p' => '#0E6F7B', 's' => '#183B3F', 'a' => '#2F636A', 'x' => '#24464A', 'img' => asset('images/Ai.jpg'), 'mini' => asset('images/mobile_img3.png'), 'label' => $isArabic ? 'لوحة التوظيف' : 'Hiring board', 'accent' => $isArabic ? 'من أول فرز' : 'from the first shortlist', 'chips' => $isArabic ? ['مرشحون', 'مقابلات', 'تقييم'] : ['Candidates', 'Interviews', 'Evaluation']],
        'solutions:mobile' => ['scene_first' => true, 'p' => '#0E6F7B', 's' => '#24464A', 'a' => '#2F636A', 'img' => asset('images/mobile_img1.png'), 'mini' => asset('images/mobile_img2.png'), 'label' => $isArabic ? 'تجربة الجوال' : 'Mobile experience', 'accent' => $isArabic ? 'من أي مكان' : 'from anywhere', 'chips' => $isArabic ? ['ميدان', 'عن بعد', 'إشعارات'] : ['Field', 'Remote', 'Alerts']],
        'solutions:performance' => ['p' => '#0E6F7B', 's' => '#183B3F', 'a' => '#2F636A', 'x' => '#24464A', 'bg' => '#eef6f7', 'img' => asset('images/mobile_img3.png'), 'mini' => asset('images/logo.png'), 'label' => $isArabic ? 'نمو وأداء' : 'Growth and performance', 'accent' => $isArabic ? 'بقراءة أعمق' : 'with deeper insight'],
        'resources:guides' => ['p' => '#0E6F7B', 's' => '#2F636A', 'img' => asset('images/6964fe235af42c01e9c3208f_chat-support.webp'), 'mini' => asset('images/logo.svg'), 'label' => $isArabic ? 'أدلة الاستخدام' : 'Usage guides', 'accent' => $isArabic ? 'بخطوات أوضح' : 'through clearer steps'],
        'resources:videos' => ['p' => '#0E6F7B', 's' => '#24464A', 'a' => '#2F636A', 'x' => '#183B3F', 'img' => asset('images/6964fe2481121e870943486e_average-response.webp'), 'mini' => asset('images/Ai.jpg'), 'label' => $isArabic ? 'شرح مرئي' : 'Visual walkthrough', 'accent' => $isArabic ? 'بشرح أسرع' : 'with faster explanation'],
        'resources:regulations' => ['p' => '#0E6F7B', 's' => '#2F636A', 'img' => asset('images/Barek.svg'), 'mini' => asset('images/Hrgenie.svg'), 'label' => $isArabic ? 'امتثال محلي' : 'Local compliance', 'accent' => $isArabic ? 'بصياغة محلية' : 'with local framing'],
        'company:about' => ['p' => '#0E6F7B', 's' => '#183B3F', 'img' => asset('images/logo.png'), 'mini' => asset('images/Hrgenie.svg'), 'label' => $isArabic ? 'عن الشركة' : 'About the company', 'accent' => $isArabic ? 'بهوية أوضح' : 'with a clearer identity'],
        'company:team' => ['p' => '#0E6F7B', 's' => '#183B3F', 'a' => '#2F636A', 'x' => '#24464A', 'img' => asset('images/Hrgenie.svg'), 'mini' => asset('images/logo.png'), 'label' => $isArabic ? 'فريق HR Genie' : 'HR Genie team', 'accent' => $isArabic ? 'بفريق حقيقي' : 'through a real team'],
        'company:contact' => ['p' => '#0E6F7B', 's' => '#183B3F', 'img' => asset('images/6964fe235af42c01e9c3208f_chat-support.webp'), 'mini' => asset('images/logo.svg'), 'label' => $isArabic ? 'تواصل مباشر' : 'Direct contact', 'accent' => $isArabic ? 'بدون تعقيد' : 'without friction'],
        'company:partners' => ['p' => '#0E6F7B', 's' => '#183B3F', 'img' => asset('images/Barek.svg'), 'mini' => asset('images/Hrgenie.svg'), 'label' => $isArabic ? 'شبكة الشركاء' : 'Partner network', 'accent' => $isArabic ? 'بعلاقات تنمو' : 'through growing partnerships'],
        'markets:mena' => ['p' => '#0E6F7B', 's' => '#0E3237', 'img' => asset('images/Hrgenie.svg'), 'mini' => asset('images/logo.png'), 'label' => $isArabic ? 'تغطية إقليمية' : 'Regional coverage', 'accent' => $isArabic ? 'للمنطقة كلها' : 'for the whole region'],
        'markets:egypt' => ['p' => '#0E6F7B', 's' => '#2F636A', 'a' => '#24464A', 'x' => '#183B3F', 'bg' => '#eaf4f5', 'img' => asset('images/menufia.jpg'), 'mini' => asset('images/MNU-removebg-preview.png'), 'label' => $isArabic ? 'السوق المصري' : 'Egypt market', 'accent' => $isArabic ? 'للسوق المصري' : 'for the Egyptian market'],
        'markets:saudi' => ['p' => '#0E6F7B', 's' => '#0E3237', 'a' => '#2F636A', 'x' => '#183B3F', 'bg' => '#eaf4f5', 'accent' => $isArabic ? 'للسوق السعودي' : 'for the Saudi market'],
        'markets:uae' => ['p' => '#0E6F7B', 's' => '#2F636A', 'a' => '#24464A', 'x' => '#183B3F', 'accent' => $isArabic ? 'لسوق الإمارات' : 'for the UAE market'],
        'markets:kuwait' => ['p' => '#0E6F7B', 's' => '#24464A', 'a' => '#2F636A', 'x' => '#183B3F', 'accent' => $isArabic ? 'لسوق الكويت' : 'for the Kuwait market'],
        'markets:iraq' => ['p' => '#0E6F7B', 's' => '#183B3F', 'a' => '#2F636A', 'x' => '#24464A', 'bg' => '#eaf4f5', 'accent' => $isArabic ? 'لسوق العراق' : 'for the Iraq market'],
        'markets:jordan' => ['p' => '#0E6F7B', 's' => '#0E3237', 'a' => '#2F636A', 'x' => '#183B3F', 'bg' => '#eaf4f5', 'accent' => $isArabic ? 'لسوق الأردن' : 'for the Jordan market'],
    ];

    $v = array_replace($base[$group] ?? $base['solutions'], $over[$key] ?? []);

    $copy = [
        'solutions' => [$isArabic ? 'محاور الحل' : 'Solution pillars', $isArabic ? 'كل حل يجب أن يبدو كحل مستقل لا كقالب مكرر' : 'Each solution should feel distinct, not like a repeated shell', $isArabic ? 'هنا تظهر قيمة الحل على شكل بطاقات تشغيلية واضحة بدل إعادة نفس النصوص لكل صفحة.' : 'The value appears here as clear operational cards instead of the same repeated text on every page.', $isArabic ? 'رحلة الاستخدام' : 'Usage journey', $isArabic ? 'كيف يتحول الحل إلى أثر يومي؟' : 'How does the solution become daily impact?', $isArabic ? 'تم ترتيب القصة بخطوات قصيرة ليسهل مسحها بصريًا ومشاركتها مع العميل أو الفريق.' : 'The story is arranged in short steps so it is easier to scan and share with clients or teams.', $isArabic ? 'كل صفحة حل أصبحت أقرب لسياقها الخاص، لا مجرد نسخة أخرى من الصفحة السابقة.' : 'Each solution page now feels closer to its own context, not like a clone of the previous one.'],
        'resources' => [$isArabic ? 'مكتبة واضحة' : 'Clear library', $isArabic ? 'صفحات الموارد يجب أن تبدو كمكتبة لا كصفحة حلول' : 'Resource pages should feel like a library, not like a solution page', $isArabic ? 'التقسيم هنا أخف وأكثر وضوحًا حتى تصل المعلومة بسرعة ويعرف الزائر أين يذهب بعدها.' : 'This structure is lighter and clearer so people understand the content fast and know where to go next.', $isArabic ? 'كيف تستخدم' : 'How to use it', $isArabic ? 'مناسب للتهيئة والعروض والشرح السريع' : 'Useful for onboarding, demos, and fast explanation', $isArabic ? 'هذه الصفحات مصممة لتكون بوابة معرفة لا مجرد امتداد لنفس شكل الحلول.' : 'These pages are designed as a knowledge gateway, not just an extension of the solution layout.', $isArabic ? 'صفحات الموارد الآن أقرب للمكتبة والمشاركة وأبعد عن التكرار البصري.' : 'Resource pages now feel more like a shareable library and less visually repetitive.'],
        'company' => [$isArabic ? 'صورة الشركة' : 'Company portrait', $isArabic ? 'صفحات الشركة يجب أن تبني الثقة بطريقتها' : 'Company pages should build trust in their own way', $isArabic ? 'اعتمدنا هنا طابعًا أقرب لهوية الشركة والفريق بدل نفس اللغة البيعية المعتادة.' : 'This layout leans closer to company and team identity instead of the standard sales language.', $isArabic ? 'قصة أوضح' : 'Clearer story', $isArabic ? 'من نحن، وكيف نفكر، ولماذا يهم ذلك؟' : 'Who are we, how do we think, and why does it matter?', $isArabic ? 'هذا التقسيم يجعل صفحات الشركة مختلفة بصريًا عن الحلول والموارد والأسواق.' : 'This structure makes company pages feel visually different from solutions, resources, and markets.', $isArabic ? 'صفحات الشركة صارت تحكي قصة الثقة والهوية بدل إعادة قالب المنتج.' : 'Company pages now tell a story of identity and trust instead of repeating the product shell.'],
        'markets' => [$isArabic ? 'ملاءمة السوق' : 'Market fit', $isArabic ? 'كل سوق يجب أن يتحدث بلغته الخاصة' : 'Each market should speak in its own tone', $isArabic ? 'ألوان وصور ورسالة الصفحة هنا مرتبطة بالسوق نفسه حتى لا تبدو كل الأسواق نسخة واحدة.' : 'Colors, imagery, and messaging here are tied to the market itself so every market does not look identical.', $isArabic ? 'سياق محلي' : 'Local context', $isArabic ? 'من الرسالة العامة إلى الملاءمة المحلية' : 'From broad positioning to local relevance', $isArabic ? 'هذه الصفحات صارت مناسبة أكثر للعروض المحلية والنقاشات البيعية حسب كل سوق.' : 'These pages are now better suited for local demos and market-specific commercial conversations.', $isArabic ? 'كل سوق الآن أقرب لواجهة تعريف محلية مستقلة لا مجرد نسخة من صفحة أخرى.' : 'Each market now feels closer to a local introduction page, not a duplicate of another one.'],
        'special' => [$isArabic ? 'أجندة الجلسة' : 'Session agenda', $isArabic ? 'صفحة العرض التوضيحي لها منطق مختلف عن بقية الصفحات' : 'The demo page needs a different logic from the rest', $isArabic ? 'هنا التركيز على الخطوة التالية وما الذي سيحدث في الجلسة بدل تكرار تدفق الصفحات الأخرى.' : 'The focus here is on the next step and what happens in the session instead of repeating the flow of other pages.', $isArabic ? 'ما بعد الديمو' : 'After the demo', $isArabic ? 'ماذا يفهم العميل وماذا بعد ذلك؟' : 'What does the prospect understand and what comes next?', $isArabic ? 'القسم التالي يرتب التوقعات ويجعل اتخاذ القرار أسهل.' : 'The next section sets expectations and makes the next decision easier.', $isArabic ? 'صفحة الديمو الآن تبدو كواجهة قرار مستقلة وليست نسخة من صفحة عامة.' : 'The demo page now feels like its own decision page rather than a copy of a general page.'],
    ][$group];

    [$tagA, $titleA, $bodyA, $tagB, $titleB, $bodyB, $ctaBody] = $copy;
?>

<style>
    .mp{--p:<?php echo e($v['p']); ?>;--s:<?php echo e($v['s']); ?>;--a:<?php echo e($v['a']); ?>;--x:<?php echo e($v['x']); ?>;position:relative;overflow:hidden;background:radial-gradient(circle at top right,color-mix(in srgb,var(--s) 14%,transparent),transparent 34%),radial-gradient(circle at bottom left,color-mix(in srgb,var(--p) 16%,transparent),transparent 32%),linear-gradient(180deg,<?php echo e($v['bg']); ?> 0%,#fff 48%,#f8fbff 100%);font-family:'Tajawal','Cairo',system-ui,sans-serif;color:#475569}
    .mp:before,.mp:after{content:"";position:absolute;border-radius:999px;filter:blur(90px);opacity:.42;pointer-events:none}.mp:before{top:120px;inset-inline-start:-110px;width:320px;height:320px;background:color-mix(in srgb,var(--p) 24%,transparent)}.mp:after{bottom:120px;inset-inline-end:-110px;width:360px;height:360px;background:color-mix(in srgb,var(--s) 20%,transparent)}
    .wrap{position:relative;z-index:1;max-width:1320px;margin:0 auto;padding:2rem 1rem 5rem}.top{display:flex;justify-content:flex-start;margin-bottom:2rem}
    .back{display:inline-flex;align-items:center;gap:.7rem;padding:.9rem 1.35rem;border-radius:999px;border:1px solid rgba(203,213,225,.92);background:rgba(255,255,255,.86);backdrop-filter:blur(14px);color:#123047;font-size:.94rem;font-weight:900;text-decoration:none;box-shadow:0 18px 40px rgba(15,23,42,.08);transition:.24s}.back:hover{transform:translateY(-2px);color:var(--p);border-color:color-mix(in srgb,var(--p) 30%,#cbd5e1)}
    .hero{display:grid;grid-template-columns:minmax(0,1.02fr) minmax(360px,.98fr);gap:1.6rem;align-items:stretch}.hero.sf{grid-template-columns:minmax(360px,.94fr) minmax(0,1.06fr)}
    .copy,.visual,.section,.cta{position:relative;overflow:hidden;border-radius:34px;border:1px solid rgba(226,232,240,.92);box-shadow:0 24px 70px rgba(15,23,42,.06);animation:up .75s ease both}.copy{padding:3rem;background:linear-gradient(180deg,rgba(255,255,255,.97),rgba(247,251,255,.95))}
    .copy:before{content:"";position:absolute;inset-inline-start:-80px;bottom:-80px;width:220px;height:220px;border-radius:999px;background:radial-gradient(circle,color-mix(in srgb,var(--p) 16%,transparent),transparent 70%)}
    .tag{display:inline-flex;align-items:center;gap:.5rem;padding:.45rem 1rem;border-radius:999px;background:color-mix(in srgb,var(--p) 10%,white);border:1px solid color-mix(in srgb,var(--p) 14%,white);color:var(--p);font-size:.85rem;font-weight:900}
    .ttl{margin:1.25rem 0 0;color:#0f172a;font-size:clamp(2.5rem,5vw,4.8rem);line-height:.98;font-weight:900;letter-spacing:-.05em}.ttl span{display:block;margin-top:.35rem;background:linear-gradient(135deg,var(--p),var(--s));-webkit-background-clip:text;background-clip:text;color:transparent}
    .sub{margin-top:1.3rem;color:#5f6f82;font-size:1.07rem;line-height:1.9;font-weight:600}.actions,.cta-actions{display:flex;flex-wrap:wrap;gap:.85rem}.actions{margin-top:1.9rem}
    .btn{display:inline-flex;align-items:center;justify-content:center;gap:.55rem;padding:.95rem 1.35rem;border-radius:999px;text-decoration:none;font-size:.95rem;font-weight:900;transition:.24s}.btn:hover{transform:translateY(-2px)}.btn.p{background:var(--p);color:#fff;box-shadow:0 18px 34px rgba(14,50,55,.16)}.btn.s{background:rgba(255,255,255,.96);color:#123047;border:1px solid rgba(203,213,225,.92)}
    .points{display:flex;flex-wrap:wrap;gap:.8rem 1.5rem;margin-top:2rem;padding-top:1.6rem;border-top:1px solid rgba(226,232,240,.9)}.point{display:inline-flex;align-items:center;gap:.55rem;color:#123047;font-size:.94rem;font-weight:800}.point i{color:var(--p)}
    .visual{padding:1.2rem;background:linear-gradient(145deg,color-mix(in srgb,var(--x) 88%,#0f1416),color-mix(in srgb,var(--s) 68%,var(--x)));color:#fff}.visual:before{content:"";position:absolute;inset:0;background:radial-gradient(circle at 18% 20%,color-mix(in srgb,var(--a) 24%,transparent),transparent 26%),radial-gradient(circle at 82% 76%,color-mix(in srgb,var(--p) 18%,transparent),transparent 28%);pointer-events:none}
    .vi{position:relative;min-height:100%;padding:1rem;border-radius:28px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1)}.vl{position:absolute;top:1rem;inset-inline-start:1rem;padding:.55rem .85rem;border-radius:999px;background:rgba(255,255,255,.12);backdrop-filter:blur(12px);font-size:.8rem;font-weight:900;z-index:2}
    .vchips{position:absolute;top:1rem;inset-inline-end:1rem;display:flex;flex-wrap:wrap;justify-content:flex-end;gap:.5rem;max-width:58%;z-index:2}.vchips span{padding:.5rem .8rem;border-radius:999px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.12);font-size:.78rem;font-weight:900}
    .m,.note{position:absolute;overflow:hidden;border-radius:26px;box-shadow:0 24px 40px rgba(8,15,32,.32)}.m.main{inset:4rem 1rem 1rem 24%;border:1px solid rgba(255,255,255,.12)}.m.mini{width:34%;height:36%;inset-inline-start:1rem;bottom:1rem;border:1px solid rgba(255,255,255,.12);animation:f1 6s ease-in-out infinite}
    .mp.resource .m.main,.mp.company .m.main,.mp.market .m.main{inset:4rem 1rem 4rem 1rem}.mp.resource .m.mini,.mp.company .m.mini,.mp.market .m.mini{width:42%;height:31%}
    .mp.solutions.mobile .m.main,.mp.solutions.attendance .m.main,.mp.solutions.performance .m.main{inset:3.4rem 2.5rem 1rem auto;width:46%;border-radius:34px}.mp.solutions.mobile .m.mini,.mp.solutions.attendance .m.mini,.mp.solutions.performance .m.mini{width:40%;height:48%}
    .m img{width:100%;height:100%;object-fit:cover;display:block}.note{max-width:220px;padding:1rem 1rem 1.05rem;background:rgba(255,255,255,.94);color:#10253b;z-index:2}.note.t{top:4.6rem;inset-inline-start:1rem;animation:f1 6.2s ease-in-out infinite}.note.b{inset-inline-end:1rem;bottom:1rem;animation:f2 7s ease-in-out infinite}.note em{display:block;color:var(--p);font-size:.76rem;font-style:normal;font-weight:900}.note strong{display:block;margin-top:.4rem;color:#0f172a;font-size:1rem;font-weight:900;line-height:1.25}.note span{display:block;margin-top:.45rem;color:#607084;font-size:.88rem;line-height:1.7;font-weight:700}
    .section,.cta{margin-top:1.6rem;padding:2rem;background:rgba(255,255,255,.95)}.head{display:grid;grid-template-columns:minmax(0,.95fr) minmax(0,1.05fr);gap:1.4rem;align-items:end;margin-bottom:1.5rem}.head small{color:var(--p);font-size:.8rem;font-weight:900;letter-spacing:.12em;text-transform:uppercase}.head h2{margin-top:.6rem;color:#0f172a;font-size:clamp(1.7rem,3vw,2.6rem);line-height:1.08;font-weight:900}.head p{color:#65758a;font-size:1rem;line-height:1.9;font-weight:600}
    .g3,.g2,.split,.stack,.timeline{display:grid;gap:1rem}.g3{grid-template-columns:repeat(3,minmax(0,1fr))}.g2{grid-template-columns:repeat(2,minmax(0,1fr))}.split{grid-template-columns:minmax(320px,.9fr) minmax(0,1.1fr);align-items:stretch}
    .card,.spot,.timeline .item,.panel{position:relative;overflow:hidden;padding:1.35rem;border-radius:28px;border:1px solid rgba(226,232,240,.94);background:linear-gradient(180deg,rgba(255,255,255,.98),rgba(246,250,252,.96))}.card:before{content:"";position:absolute;inset:0 auto auto 0;width:100%;height:3px;background:linear-gradient(90deg,var(--p),var(--s));transform:scaleX(0);transform-origin:left;transition:.28s}.card:hover:before{transform:scaleX(1)}
    .ic,.num{width:46px;height:46px;display:inline-flex;align-items:center;justify-content:center;border-radius:14px;background:color-mix(in srgb,var(--p) 12%,white);color:var(--p);font-size:1rem;font-weight:900}.num{font-size:.9rem}.ct{margin-top:.95rem;color:#0f172a;font-size:1.1rem;font-weight:900;line-height:1.28}.cb{margin-top:.7rem;color:#607084;font-size:.94rem;line-height:1.82;font-weight:700}
    .spot{min-height:420px;background:linear-gradient(145deg,color-mix(in srgb,var(--x) 92%,black),color-mix(in srgb,var(--s) 40%,var(--x)));box-shadow:0 24px 46px rgba(15,23,42,.08)}.spot img{position:absolute;inset:1rem;width:calc(100% - 2rem);height:calc(100% - 2rem);object-fit:cover;border-radius:24px;opacity:.95}.spot .ov{position:absolute;inset-inline-start:1rem;inset-inline-end:1rem;bottom:1rem;padding:1rem 1.1rem;border-radius:24px;background:rgba(255,255,255,.92);color:#10253b;box-shadow:0 18px 34px rgba(8,15,32,.22)}.ov strong{display:block;color:#0f172a;font-size:1.02rem;font-weight:900}.ov span{display:block;margin-top:.5rem;color:#607084;font-size:.9rem;line-height:1.7;font-weight:700}
    .timeline .item{display:grid;grid-template-columns:auto 1fr;gap:1rem;align-items:start}.ti{width:52px;height:52px;display:inline-flex;align-items:center;justify-content:center;border-radius:50%;border:2px dashed color-mix(in srgb,var(--p) 30%,white);color:var(--p);font-size:1rem;font-weight:900;background:rgba(255,255,255,.94)}.tt{color:#0f172a;font-size:1.08rem;font-weight:900;line-height:1.3}.tb{margin-top:.45rem;color:#607084;font-size:.94rem;line-height:1.78;font-weight:700}
    .cta{background:linear-gradient(145deg,color-mix(in srgb,var(--x) 88%,#10181a),color-mix(in srgb,var(--s) 48%,var(--x)));color:#fff}.cta .head h2,.cta .head p,.panel .ct,.panel .cb{color:#fff}.cta .head p,.panel .cb{color:rgba(255,255,255,.84)}.panel{background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.12);backdrop-filter:blur(12px)}.cta .btn.p{background:#fff;color:var(--p)}.cta .btn.s{background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.18);color:#fff}
    @keyframes up{from{opacity:0;transform:translateY(28px)}to{opacity:1;transform:translateY(0)}}@keyframes f1{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}@keyframes f2{0%,100%{transform:translateY(0)}50%{transform:translateY(12px)}}
    @media (max-width:1180px){.hero,.hero.sf,.head,.split,.g2,.g3{grid-template-columns:1fr}}
    @media (max-width:960px){.copy,.section,.cta{padding:1.6rem}.ttl{font-size:clamp(2.2rem,7vw,3.9rem)}}
    @media (max-width:720px){.wrap{padding:1.4rem .9rem 4rem}.actions,.cta-actions,.points{flex-direction:column;align-items:stretch}.btn,.back{width:100%;justify-content:center}.visual{min-height:520px}.vchips{max-width:100%}.m.main{inset:8rem .9rem .9rem .9rem!important;width:auto!important}.m.mini{width:42%!important;height:28%!important}.note{width:calc(100% - 1.8rem);max-width:none}.note.t{inset-inline-start:.9rem}.note.b{inset-inline-start:.9rem;inset-inline-end:.9rem}.timeline .item{grid-template-columns:1fr;text-align:center}.ti{margin:0 auto}}

    /* Solutions Pages - Green Accent */
    .mp.solutions .copy{border-top:4px solid #2F636A;background:linear-gradient(180deg,rgba(255,255,255,.97),rgba(238,246,247,.95))}
    .mp.solutions .card{border-left:4px solid #2F636A}
    .mp.solutions .ttl span{background:linear-gradient(135deg,#0E6F7B,#2F636A)}
    .mp.solutions .cta{border-top:6px solid #2F636A}

    /* Resources Pages - Green Accent */
    .mp.resources .copy{border-bottom:4px solid #24464A;background:linear-gradient(180deg,rgba(255,255,255,.98),rgba(238,246,247,.96))}
    .mp.resources .section{border-left:6px dotted #24464A}
    .mp.resources .card{border-right:4px solid #24464A}
    .mp.resources .ttl span{background:linear-gradient(135deg,#0E6F7B,#24464A)}
    .mp.resources .cta{border-left:6px dashed #24464A}

    /* Company Pages - Deep Green Accent */
    .mp.company .copy{border-radius:48px;background:linear-gradient(180deg,rgba(255,255,255,.99),rgba(240,253,250,.96))}
    .mp.company .copy:before{bottom:-120px;background:radial-gradient(circle,color-mix(in srgb,#183B3F 20%,transparent),transparent 70%)}
    .mp.company .card{border-top:4px solid #183B3F;background:linear-gradient(135deg,rgba(255,255,255,.98),rgba(238,246,247,.96))}
    .mp.company .ttl span{background:linear-gradient(135deg,#0E6F7B,#183B3F)}
    .mp.company .head h2{background:linear-gradient(135deg,#0E6F7B,#183B3F);-webkit-background-clip:text;background-clip:text;color:transparent}
    .mp.company .cta{border:2px solid #183B3F;box-shadow:inset 0 0 40px rgba(24,59,63,.08)}

    /* Markets Pages - Green/Dynamic Accent */
    .mp.markets .copy{border:2px solid #0E3237;background:linear-gradient(180deg,rgba(255,255,255,.97),rgba(236,244,245,.96))}
    .mp.markets .section{border-right:6px dashed #0E3237}
    .mp.markets .card{position:relative;border:2px solid #0E3237;background:linear-gradient(135deg,rgba(255,255,255,.98),rgba(236,244,245,.96))}
    .mp.markets .card:hover{box-shadow:0 12px 40px rgba(14,50,55,.2);transform:translateY(-4px)}
    .mp.markets .ttl span{background:linear-gradient(135deg,#0E6F7B,#0E3237)}
    .mp.markets .cta{border-bottom:4px solid #0E3237}

    /* Special/Demo Pages - Green Accent */
    .mp.special .copy{border:3px solid #24464A;background:linear-gradient(180deg,rgba(255,255,255,.98),rgba(236,244,245,.96));box-shadow:0 24px 70px rgba(47,99,106,.12)}
    .mp.special .section{background:linear-gradient(180deg,rgba(255,255,255,.96),rgba(236,244,245,.94));border:2px solid #24464A}
    .mp.special .card{border-left:4px solid #24464A;background:linear-gradient(90deg,rgba(255,255,255,.98),rgba(236,244,245,.96))}
    .mp.special .ttl span{background:linear-gradient(135deg,#0E6F7B,#24464A)}
    .mp.special .point i{color:#24464A}
    .mp.special .cta{border:3px solid #24464A;position:relative;overflow:hidden}
    .mp.special .cta:before{content:"";position:absolute;top:-50%;inset-inline-start:-50%;width:200%;height:200%;background:radial-gradient(circle,rgba(47,99,106,.12),transparent 70%);animation:pulse 3s ease infinite}

    /* Enhanced Hover Effects */
    .mp.solutions .card:hover{box-shadow:0 12px 40px rgba(47,99,106,.2);transform:translateY(-3px)}
    .mp.resources .card:hover{box-shadow:0 12px 40px rgba(36,70,74,.2);transform:translateY(-3px);border-color:#2F636A}
    .mp.company .card:hover{box-shadow:0 12px 40px rgba(24,59,63,.2);transform:translateY(-3px);border-color:#24464A}
    .mp.markets .card:hover{box-shadow:0 12px 40px rgba(14,50,55,.22);transform:translateY(-3px)}
    .mp.special .card:hover{box-shadow:0 12px 40px rgba(36,70,74,.2);transform:translateY(-3px)}

    /* CTA Button Enhanced Hover */
    .mp.solutions .cta .btn.p:hover{background-color:#2F636A;box-shadow:0 18px 50px rgba(47,99,106,.28)}
    .mp.resources .cta .btn.p:hover{background-color:#24464A;box-shadow:0 18px 50px rgba(36,70,74,.28)}
    .mp.company .cta .btn.p:hover{background-color:#183B3F;box-shadow:0 18px 50px rgba(24,59,63,.28)}
    .mp.markets .cta .btn.p:hover{background-color:#0E3237;box-shadow:0 18px 50px rgba(14,50,55,.28)}
    .mp.special .cta .btn.p:hover{background-color:#24464A;color:#fff;box-shadow:0 18px 50px rgba(36,70,74,.3)}

    /* Section Entry Animations */
    .mp.solutions .section{animation:slideInSolutions .8s ease .2s both}
    .mp.resources .section{animation:slideInResources .8s ease .2s both}
    .mp.company .section{animation:slideInCompany .8s ease .2s both}
    .mp.markets .section{animation:slideInMarkets .8s ease .2s both}
    .mp.special .section{animation:slideInSpecial .8s ease .2s both}

    @keyframes slideInSolutions{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
    @keyframes slideInResources{from{opacity:0;transform:translateX(-20px)}to{opacity:1;transform:translateX(0)}}
    @keyframes slideInCompany{from{opacity:0;transform:scale(.98)}to{opacity:1;transform:scale(1)}}
    @keyframes slideInMarkets{from{opacity:0;transform:rotateY(-5deg)}to{opacity:1;transform:rotateY(0)}}
    @keyframes slideInSpecial{from{opacity:0;transform:translateY(-20px)}to{opacity:1;transform:translateY(0)}}
    @keyframes pulse{0%,100%{transform:scale(1);opacity:.5}50%{transform:scale(1.1);opacity:.8}}
</style>

<div class="mp <?php echo e($group); ?> <?php echo e($slug); ?> <?php echo e($v['layout']); ?>" dir="<?php echo e($isArabic ? 'rtl' : 'ltr'); ?>">
    <section class="wrap">
        <header class="top">
            <a href="<?php echo e($backHref); ?>" class="back" aria-label="<?php echo e($backLabel); ?>">
                <i class="fa-solid fa-arrow-<?php echo e($isArabic ? 'right' : 'left'); ?>" aria-hidden="true"></i>
                <span><?php echo e($backLabel); ?></span>
            </a>
        </header>

        <main class="hero <?php echo e($v['scene_first'] ? 'sf' : ''); ?>">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($v['scene_first']): ?>
                <aside class="visual">
                    <div class="vi">
                        <div class="vl"><?php echo e($v['label']); ?></div>
                        <div class="vchips"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $v['chips']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?><span><?php echo e($chip); ?></span><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?></div>
                        <div class="note t"><em><?php echo e($isArabic ? 'لقطة سريعة' : 'Quick view'); ?></em><strong><?php echo e($cards->first()['title'] ?? $page['title']); ?></strong><span><?php echo e($cards->first()['text'] ?? $page['subtitle']); ?></span></div>
                        <div class="m main"><img src="<?php echo e($v['img']); ?>" alt="<?php echo e($page['title']); ?>"></div>
                        <div class="m mini"><img src="<?php echo e($v['mini']); ?>" alt="<?php echo e($page['title']); ?>"></div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sections->first()): ?><div class="note b"><em><?php echo e($isArabic ? 'مثال عملي' : 'Use case'); ?></em><strong><?php echo e($sections->first()['title']); ?></strong><span><?php echo e($sections->first()['body']); ?></span></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </aside>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <article class="copy">
                <span class="tag"><?php echo e($page['eyebrow']); ?></span>
                <h1 class="ttl"><?php echo e($page['title']); ?><span><?php echo e($v['accent']); ?></span></h1>
                <p class="sub"><?php echo e($page['subtitle']); ?></p>
                <div class="actions">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($page['primary']['href'] ?? null)): ?><a href="<?php echo e($page['primary']['href']); ?>" class="btn p"><span><?php echo e($page['primary']['label']); ?></span><i class="fa-solid fa-arrow-<?php echo e($isArabic ? 'left' : 'right'); ?>"></i></a><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($page['secondary']['href'] ?? null)): ?><a href="<?php echo e($page['secondary']['href']); ?>" class="btn s"><span><?php echo e($page['secondary']['label']); ?></span></a><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div class="points">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $bullets->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bullet): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <div class="point"><i class="fa-solid <?php echo e($bulletIcons[$loop->index % count($bulletIcons)]); ?>"></i><span><?php echo e($bullet); ?></span></div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </article>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (! ($v['scene_first'])): ?>
                <aside class="visual">
                    <div class="vi">
                        <div class="vl"><?php echo e($v['label']); ?></div>
                        <div class="vchips"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $v['chips']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?><span><?php echo e($chip); ?></span><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?></div>
                        <div class="note t"><em><?php echo e($isArabic ? 'لقطة سريعة' : 'Quick view'); ?></em><strong><?php echo e($cards->first()['title'] ?? $page['title']); ?></strong><span><?php echo e($cards->first()['text'] ?? $page['subtitle']); ?></span></div>
                        <div class="m main"><img src="<?php echo e($v['img']); ?>" alt="<?php echo e($page['title']); ?>"></div>
                        <div class="m mini"><img src="<?php echo e($v['mini']); ?>" alt="<?php echo e($page['title']); ?>"></div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sections->first()): ?><div class="note b"><em><?php echo e($isArabic ? 'مثال عملي' : 'Use case'); ?></em><strong><?php echo e($sections->first()['title']); ?></strong><span><?php echo e($sections->first()['body']); ?></span></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </aside>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </main>

        <section class="section">
            <div class="head">
                <div><small><?php echo e($tagA); ?></small><h2><?php echo e($titleA); ?></h2></div>
                <p><?php echo e($bodyA); ?></p>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($group === 'resources' || $group === 'company' || $group === 'markets' || $group === 'special'): ?>
                <div class="split">
                    <aside class="spot">
                        <img src="<?php echo e($v['img']); ?>" alt="<?php echo e($page['title']); ?>">
                        <div class="ov"><strong><?php echo e($cards->first()['title'] ?? $page['title']); ?></strong><span><?php echo e($cards->first()['text'] ?? $page['subtitle']); ?></span></div>
                    </aside>
                    <div class="stack">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $bullets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bullet): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <article class="card"><div class="num"><?php echo e(str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)); ?></div><h3 class="ct"><?php echo e($cards->get($loop->index)['title'] ?? ($isArabic ? 'عنصر أساسي' : 'Core point')); ?></h3><p class="cb"><?php echo e($bullet); ?></p></article>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="g3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <article class="card"><div class="ic"><i class="fa-solid <?php echo e($cardIcons[$loop->index % count($cardIcons)]); ?>"></i></div><h3 class="ct"><?php echo e($card['title']); ?></h3><p class="cb"><?php echo e($card['text']); ?></p></article>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </section>

        <section class="section">
            <div class="head">
                <div><small><?php echo e($tagB); ?></small><h2><?php echo e($titleB); ?></h2></div>
                <p><?php echo e($bodyB); ?></p>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($group === 'solutions' || $group === 'special'): ?>
                <div class="timeline">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <article class="item"><div class="ti"><i class="fa-solid <?php echo e($stepIcons[$loop->index % count($stepIcons)]); ?>"></i></div><div><div class="tt"><?php echo e($section['title']); ?></div><div class="tb"><?php echo e($section['body']); ?></div></div></article>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php else: ?>
                <div class="g2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <article class="card"><div class="ic"><i class="fa-solid <?php echo e($cardIcons[$loop->index % count($cardIcons)]); ?>"></i></div><h3 class="ct"><?php echo e($card['title']); ?></h3><p class="cb"><?php echo e($card['text']); ?></p></article>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <article class="card"><div class="num"><?php echo e(str_pad((string) ($loop->iteration + $cards->count()), 2, '0', STR_PAD_LEFT)); ?></div><h3 class="ct"><?php echo e($section['title']); ?></h3><p class="cb"><?php echo e($section['body']); ?></p></article>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </section>

        <section class="cta">
            <div class="head">
                <div><small><?php echo e($isArabic ? 'الخطوة التالية' : 'Next step'); ?></small><h2><?php echo e($isArabic ? 'صفحة مخصصة بالفعل وليست نسخة مكررة' : 'A tailored page, not a repeated shell'); ?></h2></div>
                <p><?php echo e($ctaBody); ?></p>
            </div>
            <div class="panel">
                <h3 class="ct"><?php echo e($cards->first()['title'] ?? $page['title']); ?></h3>
                <p class="cb"><?php echo e($cards->first()['text'] ?? $page['subtitle']); ?></p>
                <div class="cta-actions" style="margin-top:1.2rem;">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($page['primary']['href'] ?? null)): ?><a href="<?php echo e($page['primary']['href']); ?>" class="btn p"><span><?php echo e($page['primary']['label']); ?></span><i class="fa-solid fa-arrow-<?php echo e($isArabic ? 'left' : 'right'); ?>"></i></a><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($page['secondary']['href'] ?? null)): ?><a href="<?php echo e($page['secondary']['href']); ?>" class="btn s"><span><?php echo e($page['secondary']['label']); ?></span></a><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </section>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\pages\marketing.blade.php ENDPATH**/ ?>