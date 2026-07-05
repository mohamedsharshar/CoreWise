# مصادر الدعم المختلفة المستخدمة في المشروع

# HR-Genie -- Work Smarter, Manage Wiser!

---

## معلومات المشروع

| البيان | التفاصيل |
|--------|----------|
| اسم المشروع | HR-Genie |
| النوع | نظام ادارة شركات متكامل |
| الجامعة | جامعة المنوفية الاهلية -- كلية الحاسبات والذكاء الاصطناعي |
| البرنامج | انترنت الاشياء وتحليلات البيانات الضخمة |
| المشرف | د. هبة عمارة |
| العام الاكاديمي | 2025 - 2026 |

---

## جدول المحتويات

1. [الكتب والمراجع الاكاديمية](#1-الكتب-والمراجع-الاكاديمية)
2. [الاوراق البحثية والمنشورات العلمية](#2-الاوراق-البحثية-والمنشورات-العلمية)
3. [اطر العمل والتقنيات الاساسية](#3-اطر-العمل-والتقنيات-الاساسية)
4. [تقنيات الواجهة الامامية](#4-تقنيات-الواجهة-الامامية)
5. [قواعد البيانات والبنية التحتية](#5-قواعد-البيانات-والبنية-التحتية)
6. [الذكاء الاصطناعي وتعلم الالة](#6-الذكاء-الاصطناعي-وتعلم-الالة)
7. [الامان والحماية](#7-الامان-والحماية)
8. [هندسة البرمجيات والمعمارية](#8-هندسة-البرمجيات-والمعمارية)
9. [قوانين العمل والضرائب في منطقة الشرق الاوسط](#9-قوانين-العمل-والضرائب-في-منطقة-الشرق-الاوسط)
10. [المنصات المنافسة](#10-المنصات-المنافسة)
11. [ادوات التطوير والاختبار](#11-ادوات-التطوير-والاختبار)
12. [ادوات النشر والاستضافة](#12-ادوات-النشر-والاستضافة)
13. [الدفع والفوترة](#13-الدفع-والفوترة)
14. [مصادر اضافية](#14-مصادر-اضافية)

---

## 1. الكتب والمراجع الاكاديمية

### كتب هندسة البرمجيات

| الكتاب | المؤلف | الناشر | سنة النشر | الاستخدام في المشروع |
|--------|--------|--------|-----------|---------------------|
| Patterns of Enterprise Application Architecture | Martin Fowler | Addison-Wesley | 2002 | تصميم البنية المعمارية للنظام ونمط MVC وانماط المستودعات |
| Microservices Patterns | Chris Richardson | Manning Publications | 2018 | تصميم معمارية الخدمات المصغرة وفصل خدمة RAG API |

### معايير ومواصفات تقنية

| المعيار | الجهة | الاستخدام في المشروع |
|---------|-------|---------------------|
| RFC 6455 -- The WebSocket Protocol | IETF | بروتوكول الاتصال الفوري للدردشة والاشعارات عبر Laravel Reverb |
| RFC 6797 -- HTTP Strict Transport Security (HSTS) | IETF | تعزيز امان الاتصالات وفرض HTTPS |

---

## 2. الاوراق البحثية والمنشورات العلمية

| العنوان | المؤلفون | المؤتمر / المجلة | السنة | الرابط | الاستخدام في المشروع |
|---------|----------|------------------|-------|--------|---------------------|
| Retrieval-Augmented Generation for Knowledge-Intensive NLP Tasks | Lewis, P., et al. | NeurIPS 2020 | 2020 | https://arxiv.org/abs/2005.11401 | تصميم وبناء نظام RAG Chatbot للاجابة على اسئلة الموارد البشرية |

---

## 3. اطر العمل والتقنيات الاساسية

### تقنيات الخادم (Backend)

| التقنية | الاصدار | الرابط الرسمي | الاستخدام في المشروع |
|---------|---------|---------------|---------------------|
| PHP | 8.3+ | https://www.php.net/docs.php | لغة البرمجة الاساسية من جانب الخادم |
| Laravel | 12.0 | https://laravel.com/docs | اطار العمل الاساسي -- بنية MVC وORM وتوجيه وامان |
| Livewire | 4.1 | https://livewire.laravel.com/docs | بناء واجهات تفاعلية بدون JavaScript معقد |
| Laravel Sanctum | 4.3 | https://laravel.com/docs/sanctum | مصادقة API عبر الرموز المميزة (Token) ومصادقة SPA |
| Laravel Breeze | 2.3 | https://laravel.com/docs/starter-kits | هيكلية المصادقة -- تسجيل الدخول والتسجيل واستعادة كلمة المرور |
| Laravel Socialite | 5.25 | https://laravel.com/docs/socialite | تسجيل الدخول عبر الشبكات الاجتماعية (Google و GitHub) |
| Laravel Reverb | 1.0 | https://reverb.laravel.com | خادم WebSocket للاتصال الفوري -- الدردشة والاشعارات الحية |
| Laravel Cashier (Stripe) | 16.5 | https://laravel.com/docs/billing | ادارة الاشتراكات والمدفوعات عبر Stripe |
| Spatie Laravel Permission | 6.24 | https://spatie.be/docs/laravel-permission | نظام الادوار والصلاحيات (RBAC) -- 5 ادوار |
| Spatie Laravel Translatable | 6.12 | https://spatie.be/docs/laravel-translatable | دعم تعدد اللغات في نماذج قاعدة البيانات |
| Laravel mPDF | 2.1 | https://github.com/carlos-meneses/laravel-mpdf | توليد ملفات PDF -- كشوف الرواتب والتقارير والخطابات الرسمية |
| Smalot PDF Parser | 2.12 | https://github.com/smalot/pdfparser | استخراج النصوص من ملفات PDF -- تحليل السير الذاتية |
| Laravel Echo | 2.3 | https://github.com/laravel/echo | مكتبة JavaScript للاستماع لاحداث WebSocket |
| Laravel Tinker | 2.10.1 | https://laravel.com/docs/artisan#tinker | بيئة REPL للتفاعل مع التطبيق اثناء التطوير |
| Laravel Pail | 1.2.2 | https://github.com/laravel/pail | عارض السجلات في الوقت الفعلي (اداة تطوير) |
| Laravel Pint | 1.24 | https://laravel.com/docs/pint | مصحح انماط كود PHP وفق معيار PSR-12 |
| Laravel Sail | 1.41 | https://laravel.com/docs/sail | بيئة تطوير Docker محلية |
| Composer | احدث اصدار | https://getcomposer.org/doc | مدير حزم PHP |

---

## 4. تقنيات الواجهة الامامية

| التقنية | الاصدار | الرابط الرسمي | الاستخدام في المشروع |
|---------|---------|---------------|---------------------|
| Blade | مدمج مع Laravel | https://laravel.com/docs/blade | محرك القوالب من جانب الخادم |
| Tailwind CSS | 3.1+ | https://tailwindcss.com/docs | اطار عمل CSS -- تصميم الواجهات بنهج Utility-First |
| Tailwind CSS Forms Plugin | 0.5.2 | https://github.com/tailwindlabs/tailwindcss-forms | تنسيق عناصر النماذج |
| Alpine.js | مدمج مع Livewire | https://alpinejs.dev | مكتبة JavaScript خفيفة للتفاعلية -- القوائم والنوافذ المنبثقة |
| Vite | 7.0+ | https://vitejs.dev | اداة بناء الواجهة الامامية وخادم التطوير |
| Laravel Vite Plugin | 2.0 | https://github.com/laravel/vite-plugin | تكامل Laravel مع Vite |
| Axios | 1.11+ | https://axios-http.com | مكتبة HTTP لطلبات AJAX |
| Pusher JS | 8.4 | https://github.com/pusher/pusher-js | عميل بروتوكول WebSocket (يستخدم مع Reverb) |
| PostCSS | 8.4+ | https://postcss.org | معالجة CSS بعد التحويل |
| Autoprefixer | 10.4+ | https://autoprefixer.github.io | اضافة بادئات المتصفحات تلقائيا |
| Google Fonts | -- | https://fonts.google.com | خطوط مخصصة: Almarai و Inter و Figtree و Aref Ruqaa |

---

## 5. قواعد البيانات والبنية التحتية

| التقنية | الرابط الرسمي | الاستخدام في المشروع |
|---------|---------------|---------------------|
| MySQL 8.0 | https://dev.mysql.com/doc | قاعدة البيانات العلائقية الاساسية -- 60+ جدول |
| SQLite | https://www.sqlite.org/docs.html | قاعدة بيانات خفيفة للاختبارات |
| Redis | https://redis.io/docs | ذاكرة مؤقتة ومخزن جلسات (اختياري) |
| Laravel Migrations | https://laravel.com/docs/migrations | التحكم بنسخ مخطط قاعدة البيانات -- 67 ملف ترحيل |
| Laravel Seeders | https://laravel.com/docs/seeding | بذر قاعدة البيانات ببيانات تجريبية -- 13 بذرة |
| Laravel Storage | https://laravel.com/docs/filesystem | تجريد نظام الملفات للتخزين المحلي والعام |

---

## 6. الذكاء الاصطناعي وتعلم الالة

### لغات البرمجة واطر العمل

| التقنية | الاصدار | الرابط الرسمي | الاستخدام في المشروع |
|---------|---------|---------------|---------------------|
| Python | 3.11 | https://docs.python.org/3.11 | لغة البرمجة لخدمات الذكاء الاصطناعي المصغرة |
| FastAPI | 0.116.1 | https://fastapi.tiangolo.com | اطار عمل API عالي الاداء لخدمة RAG |
| Uvicorn | 0.35.0 | https://www.uvicorn.org | خادم ASGI لتشغيل FastAPI |
| Pydantic | 2.11.7 | https://docs.pydantic.dev | التحقق من صحة البيانات والتسلسل |

### نماذج الذكاء الاصطناعي

| النموذج / التقنية | الرابط الرسمي | الاستخدام في المشروع |
|-------------------|---------------|---------------------|
| Meta Llama 3.1 | https://ai.meta.com/blog/meta-llama-3 | ضبط دقيق (Fine-tuning) للاجابة على اسئلة الموارد البشرية |
| DeepSeek LLM | https://github.com/deepseek-ai/DeepSeek-LLM | مساعد ذكي للموارد البشرية |
| Qwen | https://github.com/QwenLM/Qwen | مساعد ذكي للموارد البشرية (النسخة المحسنة) |
| Google Gemini | https://ai.google.dev | تقييم المقابلات بالذكاء الاصطناعي |
| Grok | https://x.ai | تقييم المقابلات بالذكاء الاصطناعي (انجليزي) |

### مكتبات تعلم الالة ومعالجة البيانات

| المكتبة | الاصدار | الرابط الرسمي | الاستخدام في المشروع |
|---------|---------|---------------|---------------------|
| Sentence Transformers | 5.0.0 | https://sbert.net | نماذج التضمين (Embeddings) للبحث الدلالي في RAG |
| FAISS (CPU) | 1.11.0 | https://github.com/facebookresearch/faiss | محرك البحث بالتشابه المتجهي (Vector Similarity Search) |
| Rank BM25 | 0.2.2 | https://github.com/dorianbrown/rank_bm25 | تصنيف قائم على الكلمات المفتاحية (Keyword Ranking) |
| PyMuPDF | 1.25.5 | https://pymupdf.readthedocs.io | تحليل مستندات PDF واستخراج النصوص |
| PaddleOCR | -- | https://github.com/PaddlePaddle/PaddleOCR | التعرف البصري على الحروف (OCR) |
| Pandas | 2.3.1 | https://pandas.pydata.org/docs | معالجة وتحليل البيانات |
| NumPy | 2.2.6 | https://numpy.org/doc | الحوسبة العددية |
| Hugging Face Datasets | 3.6.0 | https://huggingface.co/docs/datasets | تحميل ومعالجة مجموعات البيانات |
| Hugging Face Hub | -- | https://huggingface.co/docs | استضافة النماذج ومجموعات البيانات |

### اتمتة سير العمل

| الاداة | الرابط الرسمي | الاستخدام في المشروع |
|--------|---------------|---------------------|
| n8n | https://docs.n8n.io | منصة اتمتة سير العمل منخفضة الكود |
| سير عمل ATS CV Scoring | -- | فحص السير الذاتية وتقييمها تلقائيا |
| سير عمل Attendance Monthly Report | -- | توليد تقارير الحضور الشهرية تلقائيا |
| سير عمل Payroll Automation | -- | حساب ومعالجة الرواتب |
| سير عمل Payslip Distribution | -- | توزيع كشوف الرواتب بالبريد الالكتروني |
| سير عمل Task Auto Distribution | -- | توزيع المهام الذكي مع مراجعة المدير |
| سير عمل CoreWise Support Chatbot | -- | اتمتة دعم العملاء |

---

## 7. الامان والحماية

| المصدر | الرابط الرسمي | الاستخدام في المشروع |
|--------|---------------|---------------------|
| OWASP Top 10 (2021) | https://owasp.org/Top10 | نموذج التهديدات -- الحماية من اشهر 10 ثغرات امنية |
| OWASP CSRF Prevention Cheat Sheet | https://cheatsheetseries.owasp.org | تقنيات الحماية من هجمات تزوير الطلبات عبر المواقع |
| OWASP XSS Prevention | https://cheatsheetseries.owasp.org | الحماية من هجمات البرمجة عبر المواقع -- SanitizeInput Middleware |
| OWASP SQL Injection Prevention | https://cheatsheetseries.owasp.org | الحماية من حقن SQL عبر Eloquent ORM |
| Bcrypt Hashing Algorithm | -- | تشفير كلمات المرور بـ 12 جولة |
| Laravel Security Documentation | https://laravel.com/docs/security | ممارسات الامان المدمجة في Laravel |

---

## 8. هندسة البرمجيات والمعمارية

| المصدر | الرابط | الاستخدام في المشروع |
|--------|--------|---------------------|
| Multi-Tenant Architecture Guide | https://docs.microsoft.com/en-us/azure/architecture/guide/multitenant | تصميم معمارية متعددة المستأجرين -- عزل بيانات الشركات بـ company_id |
| MVC Architecture Pattern | -- | تنظيم الكود في نموذج Model-View-Controller |
| Repository Pattern | -- | فصل منطق الاعمال عن طبقة البيانات |
| Event-Driven Architecture | -- | بث الاحداث الفورية عبر Laravel Reverb |

---

## 9. قوانين العمل والضرائب في منطقة الشرق الاوسط

| القانون / المصدر | الجهة | الاستخدام في المشروع |
|-----------------|-------|---------------------|
| قانون العمل المصري رقم 12 لسنة 2003 | الحكومة المصرية | حساب الرواتب والضرائب والتامينات الاجتماعية في مصر |
| قانون ضريبة الدخل المصري رقم 91 لسنة 2005 | مصلحة الضرائب المصرية | شرائح ضريبة الدخل التصاعدية المصرية |
| نظام العمل السعودي (مرسوم ملكي م/51) | المملكة العربية السعودية | قواعد الرواتب والضرائب في السعودية |
| قانون العمل الاماراتي الاتحادي رقم 33 لسنة 2021 | الامارات العربية المتحدة | قواعد الرواتب في الامارات |
| تقارير سوق العمل في الشرق الاوسط | منظمة العمل الدولية (ILO) | سياق سوق العمل في منطقة MENA |
| الرابط | https://www.ilo.org/beirut | تقارير ودراسات سوق العمل الاقليمية |

---

## 10. المنصات المنافسة

المنصات التالية تم الرجوع اليها في الفصل الثاني (Literature Review) لاجراء مقارنة تنافسية.

| المنصة | الرابط | تاريخ الوصول | ملاحظات |
|--------|--------|-------------|---------|
| Zimyo | https://www.zimyo.com | يونيو 2026 | منصة ادارة موارد بشرية سحابية |
| ZenHR | https://www.zenhr.com | يونيو 2026 | نظام HR سحابي متخصص في منطقة الشرق الاوسط |
| Arriba HRMS | https://www.arribahrms.com | يونيو 2026 | نظام ادارة موارد بشرية |
| Bayzat | https://www.bayzat.com | يونيو 2026 | منصة شاملة للموارد البشرية والرواتب والتامين -- الامارات |
| Menaitech | https://www.menaitech.com | يونيو 2026 | نظام HRMS في الشرق الاوسط |
| Daftra | https://www.daftra.com | يونيو 2026 | منصة ادارة اعمال متكاملة |

---

## 11. ادوات التطوير والاختبار

### ادوات الاختبار

| الاداة | الاصدار | الرابط الرسمي | الاستخدام في المشروع |
|--------|---------|---------------|---------------------|
| PHPUnit | 11.5+ | https://phpunit.de/documentation.html | اختبارات الوحدة والاختبارات الوظيفية -- 23 ملف اختبار |
| Mockery | 1.6+ | https://github.com/mockery/mockery | اطار عمل الكائنات الوهمية (Mock Objects) |
| Collision | 8.6+ | https://github.com/nunomaduro/collision | تقارير اخطاء جميلة في سطر الاوامر |
| FakerPHP | 1.23+ | https://fakerphp.org | توليد بيانات وهمية للاختبارات |
| SQLite In-Memory | -- | https://www.sqlite.org | قاعدة بيانات سريعة ومعزولة للاختبارات |

### ادوات التطوير

| الاداة | الرابط الرسمي | الاستخدام في المشروع |
|--------|---------------|---------------------|
| Git | https://git-scm.com/doc | التحكم في الاصدارات |
| Composer | https://getcomposer.org/doc | مدير حزم PHP |
| NPM | https://docs.npmjs.com | مدير حزم JavaScript |
| Node.js 20+ | https://nodejs.org/docs | بيئة تشغيل JavaScript لادوات البناء |
| Concurrently | https://github.com/open-cli-tools/concurrently | تشغيل عمليات تطوير متعددة بالتوازي |
| Laragon | https://laragon.org | بيئة التطوير المحلية (Windows) |
| VS Code | https://code.visualstudio.com | محرر الكود الاساسي |

---

## 12. ادوات النشر والاستضافة

| الاداة | الرابط الرسمي | الاستخدام في المشروع |
|--------|---------------|---------------------|
| Railway | https://docs.railway.app | منصة استضافة سحابية -- نشر التطبيق الرئيسي |
| Nixpacks | https://nixpacks.com/docs | نظام بناء Railway -- تحويل الكود لحاويات |
| Hugging Face Spaces | https://huggingface.co/docs/hub/spaces | استضافة خدمات الذكاء الاصطناعي -- RAG API |
| Docker | https://docs.docker.com | حاوية خدمة RAG API |
| Procfile | -- | ادارة العمليات (web + reverb) |
| Laravel Cloud | https://cloud.laravel.com | منصة استضافة Laravel الرسمية (بديل) |

---

## 13. الدفع والفوترة

| الاداة | الرابط الرسمي | الاستخدام في المشروع |
|--------|---------------|---------------------|
| Stripe | https://stripe.com/docs | بوابة دفع دولية -- اشتراكات (Starter و Growth و Enterprise) |
| Stripe CLI | https://docs.stripe.com/stripe-cli | اداة سطر اوامر لاختبار Webhooks محليا |
| Paymob | https://docs.paymob.com | بوابة دفع اقليمية لمنطقة الشرق الاوسط |

---

## 14. مصادر اضافية

### البريد الالكتروني والاشعارات

| التقنية | الاستخدام في المشروع |
|---------|---------------------|
| SMTP (Gmail) | خدمة توصيل البريد الالكتروني |
| Laravel Mail | طبقة تجريد البريد الالكتروني |
| Laravel Notifications | نظام اشعارات متعدد القنوات (داخل النظام + بريد) |

### تعدد اللغات والتعريب

| التقنية | الاستخدام في المشروع |
|---------|---------------------|
| Laravel Localization | دعم تعدد اللغات المدمج -- عربي وانجليزي وفرنسي |
| RTL Support | تخطيط من اليمين لليسار للغة العربية |
| خط Almarai | خط عربي اساسي للواجهة |
| خط Aref Ruqaa | خط عربي للعناوين والعناصر الزخرفية |

### مستندات المشروع الداخلية

| المستند | الوصف |
|---------|-------|
| COMPLETE_ARCHITECTURE_DOCUMENTATION.md | توثيق معمارية النظام الكامل |
| SRS_DOCUMENT.md | مستند مواصفات متطلبات البرنامج |
| SOFTWARE_DESIGN.md | التصميم البرمجي مع رسومات Mermaid |
| ERD.md | مخطط علاقات الكيانات (1125 سطر) |
| PAYROLL_SYSTEM_DOCUMENTATION.md | توثيق محرك حساب الرواتب |
| SECURITY.md | اجراءات الامان وافضل الممارسات |
| PROJECT_DOCUMENTATION_AR.md | التوثيق الشامل بالعربية |
| HR_CHATBOT_RAG_GUIDE.md | دليل نظام RAG Chatbot |

---

## ملخص احصائي لمصادر الدعم

| الفئة | العدد |
|-------|-------|
| كتب ومراجع اكاديمية | 2 |
| اوراق بحثية | 1 |
| معايير ومواصفات تقنية (RFC) | 2 |
| اطر عمل ومكتبات Backend | 17 |
| تقنيات Frontend | 11 |
| قواعد بيانات وبنية تحتية | 6 |
| نماذج ذكاء اصطناعي | 5 |
| مكتبات تعلم الة | 9 |
| ادوات اتمتة سير العمل (n8n) | 7 |
| مصادر امان وحماية (OWASP) | 6 |
| قوانين عمل وضرائب | 5 |
| منصات منافسة مرجعية | 6 |
| ادوات اختبار | 5 |
| ادوات تطوير | 7 |
| ادوات نشر واستضافة | 6 |
| ادوات دفع وفوترة | 3 |
| مصادر اضافية (بريد + لغات + مستندات) | 11 |
| **اجمالي المصادر** | **109** |

---

اخر تحديث: يوليو 2026
