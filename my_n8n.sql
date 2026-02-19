-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 19, 2026 at 09:24 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `my_n8n`
--

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int UNSIGNED NOT NULL,
  `candidate_id` int UNSIGNED NOT NULL,
  `job_id` int UNSIGNED NOT NULL,
  `resume_text` longtext,
  `ats_status` varchar(50) DEFAULT 'pending',
  `overall_score` int DEFAULT NULL,
  `recommendation` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `ats_score` int DEFAULT '0',
  `status` varchar(50) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `candidate_id`, `job_id`, `resume_text`, `ats_status`, `overall_score`, `recommendation`, `created_at`, `ats_score`, `status`) VALUES
(3, 1, 5, 'ﻞﻤﻌﻟا ﺔﻴﻗﺎﻔﺗا\nجﺪﻳﺮﺑ ﺖﺴﻳو ﺔﻛﺮﺷ\nCT-20250199:ﺪﻘﻌﻟا فﺮﻌﻣ\n:ﺦﻳرﺎﺘﻟا2025 ﺮﺒﻤﺴﻳد 03\n:ءﺪﺒﻟا ﺦﻳرﺎﺗ2026ﺮﻳﺎﻨﻳ 02\n:ﺐﺼﻨﻤﻟالﺎﻤﻋا ﻞﻠﺤﻣ\n:ﺐﺗاﺮﻟا\nً\nﺎﻳﺮﻬﺷ رﻻدو 3,402\nﻦﻴﺑ (\"ﺔﻴﻗﺎﻔﺗﻻا\") هﺬﻫ ﻞﻤﻌﻟا ﺔﻴﻗﺎﻔﺗا امﺮﺑإ ﻢﺗجﺪﻳﺮﺑ ﺖﺴﻳو ﺔﻛﺮﺷ(\"ﻞﻤﻌﻟا ﺐﺣﺎﺻ\")ﺪﻴﻌﺳ ﺪﻟﺎﺧ ﻢﻫأد(\"ﻒﻇﻮﻤﻟا\") .\n1. تﺎﺒﺟاﻮﻟوا ﺐﺼﻨﻤﻟا\nﺐﺼﻨﻤﻟا اﺬﻬﺑ دةﺎﻋ ﺔﻄﺒﺗﺮﻤﻟا تﺎﻴﻟوﺆﺴﻤﻟوا تﺎﺒﺟاﻮﻟا ديﺆﻴﺳو لﺎﻤﻋا ﻞﻠﺤﻤﻔﻇﻮﻤﻟا ﻞﻤﻌﻴﺳ.\n2. ﻞﻤﻌﻟا ةﺪﻣ\nﺔﻴﻗﺎﻔﺗﻻا هﺬﻬﻟ\n ً\n ﺎﻘﻓو ﻦﻴﻓﺮﻄﻟا ﻦﻣ أي ﻞﺒﻗ ﻦﻣ ﺎﻬﺋﺎﻬﻧإ ﻰﺘﺣ ﺮﻤﺘﺴﺗو 2025 ﺮﺒﻤﺘﺒﺳ 21 ﻲﻓ ﻞﻤﻌﻟا ةﺮﺘﻓ أﺪﺒﺘﺳ.\n3. ﺾﻳﻮﻌﺘﻟا\nىﺪﻟ ﺔﻳرﺎﻴﻌﻤﻟا تﺎﺒﺗﺮﻤﻟا فﻮﺸﻛ تﺎﺳرﺎﻤﻤﻟ\n ً\n ﺎﻘﻓو ﻊﻓﺪ\nُ\n ﻳ\n ً\n ﺎﻳﺮﻬﺷ رﻻدو 3,402 رهﺪﻗ ﺾﻳﻮﻌﺗ ىلﻋ ﻒﻇﻮﻤﻟا ﻞﺼﺤﻴﺳ\nﻞﻤﻌﻟا ﺐﺣﺎﺻ.\n4. ﻞﻤﻌﻟا تﺎﻋﺎﺳ\nﻚﻟذ فﻼﺧ ىلﻋ قﺎﻔﺗﻻا ﻢﺘﻳ ﻢﻟ ﺎﻣ عﻮﺒﺳﻷا ﻲﻓ ﺔﻋﺎﺳ 40 ﻲﻫ ﺔﻳدﺎﻌﻟا ﻞﻤﻌﻟا تﺎﻋﺎﺳ.\n5. ﺔﻳﺮﺴﻟا\nﻞﻤﻌﻟا ﺐﺣﺎﺼﻟ ﺔﻴﻜﻠﻤﻟا تﺎﻣﻮﻠﻌﻤﻟا ﺔﻳﺮﺳ ىلﻋ ظﺎﻔﺤﻟا ىلﻋ ﻒﻇﻮﻤﻟا ﻖﻓاﻮﻳ.\n6. ءﺎﻬﻧﻹا\nﺔﻛﺮﺸﻟا تﺎﺳﺎﻴﺳو ﻪﺑ لﻮﻤﻌﻤﻟا نﻮﻧﺎﻘﻠﻟ\n ً\n ﺎﻘﻓو ﻞﻤﻌﻟا ءﺎﻬﻧإ ﻦﻴﻓﺮﻄﻟا ﻦﻣ يﻷ زﻮﺠﻳ.\n7. ﻢﻛﺎﺤﻟا نﻮﻧﺎﻘﻟا\nﻞﻤﻌﻟا ﺐﺣﺎﺻ ﺎﻬﻴﻓ ﻞﻤﻌﻳ ﻲﺘﻟا ﺔﻴﺋﺎﻀﻘﻟا ﺔﻳﻻﻮﻟا ﻦﻴﻧاﻮﻘﻟ ﺔﻴﻗﺎﻔﺗﻻا هﺬﻫ ﻊﻀﺨﺗ.\n8. ﺔﻠﻣﺎﻜﻟا ﺔﻴﻗﺎﻔﺗﻻا\n\nﻦﻴﻓﺮﻄﻟا ﻦﻴﺑ ﺔﻠﻣﺎﻜﻟا ﺔﻴﻗﺎﻔﺗﻻا ﺔﻴﻗﺎﻔﺗﻻا هﺬﻫ ﻞﻜﺸﺗ.\nجﺪﻳﺮﺑ ﺖﺴﻳو ﺔﻛﺮﺷ:ﻞﻤﻌﻟا ﺐﺣﺎﺻﺪﻴﻌﺳ ﺪﻟﺎﺧ ﻢﻫأد:ﻒﻇﻮﻤﻟا\n_________________________ : :ﻊﻴﻗﻮﺘﻟا_________________________ﻊﻴﻗﻮﺘﻟا\n_________________________ : :ﻢﺳﻻا_________________________ﻢﺳﻻا\n_________________________ : :ﺦﻳرﺎﺘﻟا_________________________ﺦﻳرﺎﺘﻟا\nﺮﺻﺎﻧ ﷲ ﺪﺒﻋ لﻼﻃو ﺔﻀﺑﺎﻘﻟا جﺪﻳﺮﺑ ﻲﻔﻳآ ﺔﻛﺮﺷ ﻦﻋ ﺔﺑﺎﻴﻧ ﻊﻴﻗﻮﺘﻟا ﻢﺗ.', 'evaluated', 20, 'no', '2026-02-18 12:52:43', 20, 'evaluated'),
(4, 1, 5, '--- Page 1 ---\nاتفاقية العمل\nشركة ويست بريدج\nمعرف العق\nالتاريخديسمبر\nتاريخ البدءيناير\nالمنصب محلل اعمال\nالراتب دوارشهريا\nم إبرام افاية العمل هذالافاقيةين شركة ست ريدجصاحب العملهم ادسعيدالموظف\nالمنصب والواجبات\nسيعمل الموظفمحلل اعمال وسيؤدي الواجبات والمسؤوليات المرتبطة عادة بهذاالمنصب\nمدة العمل\nستبدأفرة العمل في بتمبرتستمرحتى إائهامن قبل أي من الرفين وفقالهذه الاتفاقية\nالتعويض\nسيحصل الموظف على تعويض قدره ، دولارشهريايدفع وفقا لممارسات كشوف المرتبات المعيارية لدى\nصاحب العمل\nساعات العمل\nساعات العمل العادية هي ساعة فى الأسبوع مالم يتم الاتفاق على خلاف ذلك\nالسرية\nيوافق الموظف على الحفاظ على سرية المعلومات الملكية لصاحب العمل\nالإنهاء\nيجوزأي من الطرفين إنهاء العمل وفقالقانون المعمول به وسياسات الشركة\nالقانون الحاكم\nتخضع هذه الاتفاقية لقوانين الولاية القضائية التي يعمل فيهاصاحب العمل\nالاتفاقية الكاملة\n\n--- Page 2 ---\nتشكل هذه الاتفاقية الاتفاقية الكاملة بين الطرفين\nصاحب العملشركة ويست بريدج\nالموظف أدهم خالدسعيد\nالتوقيع\nالتوقيع\nالاسم\nالاسم\nالتاريخ\nالتاريخ\nتم التوقيع نيابة عن شركة آيفي بريدج القابضة وطلال عبدالله ناصر', 'evaluated', 10, 'no', '2026-02-18 20:11:37', 10, 'evaluated'),
(5, 1, 5, '--- Page 1 ---\nالاسم أحمدمحمدعلي المسمى الوظيفيامحلل أعمال أولرقم الهاتف\nاالبريداإلكتروني\nالملخص المهني محلل أعمال ذوخبرة تزيدعن سنوات في تحليل البيانات وتطويرالبرمجياتمتخصص في سد\nالفجوة بين الفرق التقنية وأصحاب المصلحة لدي سجل حافل في تحسين الكفاءة التشغيلية بنسبة\nباستخدام أدوات تحليل البيانات ومنهجيات\nالمهاراتالتقنية\nحللالبینات\nخبان\nإدارالمشاريع\nلنمةوثيق\nالخبرة العملية\nشركة فودافونممحل أعمال أولينايحت\nالآن\nقدت فريقا مكونا من مطورين ومحلين لتطويرنظام جديد\nقمت بجمع المتطلباتوتحويلهاإى قصص مستخدم\nواضحة\nاستخدمتلاستخراج البيانات وتحليل سلوك العملاء لزيادة المبيعات بنسبة\nإدارة دورات النرم والتأكدمن تسليم المهام في الوقت المحدد\nشركة فوريمحلأعمالامارسديسمبر\nتصميم مخططات تدفقالعملياتباستخدام أدوات\nالمشاركة في اختبارقبول المستخدم للتأكدمن خلوالنظام من الأخطاء\nعدادتقاريردورية للإدارة العلياباستخدام\nالتعليم\nبكالوريوس حاسبات ومعلوماتجامعة القاهرة\nالتقديرجيدجدا مع مرتبة الشرف\nمشروع التخرجنظام ذكاء اصطناعي للتنبوبالأسعار\nالشهادات', 'evaluated', 60, 'maybe', '2026-02-18 20:29:14', 60, 'evaluated'),
(6, 5, 5, 'مسلاا:  يلع دمحم دمحأيفيظولا ىمسملا: Senior Business Analyst (لوأ لامعأ للحم) فتاهلا مقر: \n+201000000000 ينورتكللإا ديربلا: ahmed.analyst@example.com \nينهملا صخلملا:  نع ديزت ةربخ وذ لامعأ للحم6  دس يف صصختم .تايجمربلا ريوطتو تانايبلا ليلحت يف تاونس\n ةحلصملا باحصأو ةينقتلا قرفلا نيب ةوجفلا (Stakeholders).  ةبسنب ةيليغشتلا ةءافكلا نيسحت يف لفاح لجس يدل\n30تايجهنمو تانايبلا ليلحت تاودأ مادختساب % Agile. \n ةينقتلا تاراهملا (Technical Skills): \n• تانايبلا ليلحت: SQL, Python (Pandas, NumPy), Excel (Advanced). \n• تانايبلا ليخت (Data Visualization): Tableau, Power BI. \n• عيراشملا ةرادإ: Jira, Confluence, Trello, Agile/Scrum Methodologies. \n• قيثوتلاو ةجذمنلا: UML, BPMN, SRS, BRD, User Stories. \nةيلمعلا ةربخلا: \n1. رصم نوفادوف ةكرش (Vodafone Egypt)  لوأ لامعأ للحم (Senior Business Analyst) |  رياني2022 -  ىتح\nنلآا \n•  نم ًانوكم ًاقيرف تدق5 ماظن ريوطتل نيللحمو نيروطم CRM ديدج. \n• تابلطتملا عمجب تمق (Requirements Gathering) مدختسم صصق ىلإ اهليوحتو (User Stories) \nةحضاو. \n•  تمدختساSQL  ةبسنب تاعيبملا ةدايزل ءلامعلا كولس ليلحتو تانايبلا جارختسلا15%. \n• ـلا تارود ةرادإ Sprint ددحملا تقولا يف ماهملا ميلست نم دكأتلاو. \n2.  يروف ةكرش (Fawry) لامعأ للحم (Business Analyst) |  سرام2019 -  ربمسيد2021 \n•  تايلمعلا قفدت تاططخم ميمصت (Process Flow Diagrams) تاودأ مادختساب BPMN. \n•  مدختسملا لوبق رابتخا يف ةكراشملا (UAT) ءاطخلأا نم ماظنلا ولخ نم دكأتلل. \n•  مادختساب ايلعلا ةرادلإل ةيرود ريراقت دادعإPower BI. \nميلعتلا: \n• تامولعمو تابساح سويرولاكب -  ةرهاقلا ةعماج (2018). \no فرشلا ةبترم عم ًادج ديج :ريدقتلا. \no راعسلأاب ؤبنتلل يعانطصا ءاكذ ماظن :جرختلا عورشم. \nتاداهشلا: \n• Certified Business Analysis Professional (CBAP). \n• Google Data Analytics Professional Certificate.', 'pending', NULL, NULL, '2026-02-19 20:44:12', 0, 'pending'),
(9, 7, 1, '--- Page 1 ---\nالاسم أحمدمحمدعلي المسمى الوظيفيامحلل أعمال أولرقم الهاتف\nاالبريداإلكتروني\nالملخص المهني محلل أعمال ذوخبرة تزيدعن سنوات في تحليل البيانات وتطويرالبرمجياتمتخصص في سد\nالفجوة بين الفرق التقنية وأصحاب المصلحة لدي سجل حافل في تحسين الكفاءة التشغيلية بنسبة\nباستخدام أدوات تحليل البيانات ومنهجيات\nالمهاراتالتقنية\nحللالبینات\nخبان\nإدارالمشاريع\nلنمةوثيق\nالخبرة العملية\nشركة فودافونممحل أعمال أولينايحت\nالآن\nقدت فريقا مكونا من مطورين ومحلين لتطويرنظام جديد\nقمت بجمع المتطلباتوتحويلهاإى قصص مستخدم\nواضحة\nاستخدمتلاستخراج البيانات وتحليل سلوك العملاء لزيادة المبيعات بنسبة\nإدارة دورات النرم والتأكدمن تسليم المهام في الوقت المحدد\nشركة فوريمحلأعمالامارسديسمبر\nتصميم مخططات تدفقالعملياتباستخدام أدوات\nالمشاركة في اختبارقبول المستخدم للتأكدمن خلوالنظام من الأخطاء\nعدادتقاريردورية للإدارة العلياباستخدام\nالتعليم\nبكالوريوس حاسبات ومعلوماتجامعة القاهرة\nالتقديرجيدجدا مع مرتبة الشرف\nمشروع التخرجنظام ذكاء اصطناعي للتنبوبالأسعار\nالشهادات', 'evaluated', 10, 'no', '2026-02-19 21:18:16', 10, 'evaluated'),
(10, 7, 1, '--- Page 1 ---\nالاسم أحمدمحمدعلي المسمى الوظيفيامحلل أعمال أولرقم الهاتف\nاالبريداإلكتروني\nالملخص المهني محلل أعمال ذوخبرة تزيدعن سنوات في تحليل البيانات وتطويرالبرمجياتمتخصص في سد\nالفجوة بين الفرق التقنية وأصحاب المصلحة لدي سجل حافل في تحسين الكفاءة التشغيلية بنسبة\nباستخدام أدوات تحليل البيانات ومنهجيات\nالمهاراتالتقنية\nحللالبینات\nخبان\nإدارالمشاريع\nلنمةوثيق\nالخبرة العملية\nشركة فودافونممحل أعمال أولينايحت\nالآن\nقدت فريقا مكونا من مطورين ومحلين لتطويرنظام جديد\nقمت بجمع المتطلباتوتحويلهاإى قصص مستخدم\nواضحة\nاستخدمتلاستخراج البيانات وتحليل سلوك العملاء لزيادة المبيعات بنسبة\nإدارة دورات النرم والتأكدمن تسليم المهام في الوقت المحدد\nشركة فوريمحلأعمالامارسديسمبر\nتصميم مخططات تدفقالعملياتباستخدام أدوات\nالمشاركة في اختبارقبول المستخدم للتأكدمن خلوالنظام من الأخطاء\nعدادتقاريردورية للإدارة العلياباستخدام\nالتعليم\nبكالوريوس حاسبات ومعلوماتجامعة القاهرة\nالتقديرجيدجدا مع مرتبة الشرف\nمشروع التخرجنظام ذكاء اصطناعي للتنبوبالأسعار\nالشهادات', 'evaluated', 10, 'no', '2026-02-19 21:22:43', 10, 'evaluated');

-- --------------------------------------------------------

--
-- Table structure for table `ats_evaluations`
--

CREATE TABLE `ats_evaluations` (
  `id` int NOT NULL,
  `application_id` int NOT NULL,
  `candidate_id` int NOT NULL,
  `job_id` int NOT NULL,
  `model` varchar(120) DEFAULT NULL,
  `overall_score` int NOT NULL,
  `skills_score` int DEFAULT NULL,
  `experience_score` int DEFAULT NULL,
  `education_score` int DEFAULT NULL,
  `language_score` int DEFAULT NULL,
  `recommendation` varchar(20) NOT NULL,
  `strengths` text,
  `gaps` text,
  `suggested_questions` text,
  `summary` text,
  `raw_json` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ats_evaluations`
--

INSERT INTO `ats_evaluations` (`id`, `application_id`, `candidate_id`, `job_id`, `model`, `overall_score`, `skills_score`, `experience_score`, `education_score`, `language_score`, `recommendation`, `strengths`, `gaps`, `suggested_questions`, `summary`, `raw_json`, `created_at`) VALUES
(1, 2, 1, 5, 'openai/gpt-4o-mini', 25, 30, 20, 40, 10, 'maybe', '[\"Relevant educational background\",\"Some experience in business analysis\"]', '[\"Lack of specific skills mentioned in the job description\",\"Limited professional experience in a business analyst role\"]', '[\"Can you provide examples of your experience with data analysis?\",\"What tools or software are you proficient in for business analysis?\"]', 'The candidate has a relevant educational background but lacks specific skills and experience required for the Business Analyst position.', '{\"gaps\": [\"Lack of specific skills mentioned in the job description\", \"Limited professional experience in a business analyst role\"], \"summary\": \"The candidate has a relevant educational background but lacks specific skills and experience required for the Business Analyst position.\", \"strengths\": [\"Relevant educational background\", \"Some experience in business analysis\"], \"skills_score\": 30, \"overall_score\": 25, \"language_score\": 10, \"recommendation\": \"maybe\", \"education_score\": 40, \"experience_score\": 20, \"suggested_questions\": [\"Can you provide examples of your experience with data analysis?\", \"What tools or software are you proficient in for business analysis?\"]}', '2026-02-18 12:45:10'),
(2, 3, 1, 5, 'openai/gpt-4o-mini', 20, 15, 25, 30, 10, 'no', '[\"Experience in business analysis\",\"Relevant educational background\"]', '[\"Lack of specific skills mentioned in job requirements\",\"Limited relevant work experience\"]', '[\"Can you provide examples of your experience with data analysis?\",\"What tools do you use for business analysis?\"]', 'The candidate has some relevant experience and education but lacks specific skills and detailed work history that align with the job requirements.', '{\"gaps\": [\"Lack of specific skills mentioned in job requirements\", \"Limited relevant work experience\"], \"summary\": \"The candidate has some relevant experience and education but lacks specific skills and detailed work history that align with the job requirements.\", \"strengths\": [\"Experience in business analysis\", \"Relevant educational background\"], \"skills_score\": 15, \"overall_score\": 20, \"language_score\": 10, \"recommendation\": \"no\", \"education_score\": 30, \"experience_score\": 25, \"suggested_questions\": [\"Can you provide examples of your experience with data analysis?\", \"What tools do you use for business analysis?\"]}', '2026-02-18 12:52:46'),
(3, 4, 1, 5, 'openai/gpt-4o-mini', 10, 20, 10, 0, 30, 'no', '[\"Basic understanding of business analyst role\"]', '[\"Lack of relevant experience\",\"No formal education mentioned\",\"Insufficient skills related to business analysis\"]', '[\"Can you provide specific examples of your experience as a business analyst?\",\"What tools and methodologies are you familiar with in business analysis?\",\"How do you approach problem-solving in a business context?\"]', 'The candidate has minimal relevant experience and lacks formal education or specific skills related to the business analyst position.', '{\"gaps\": [\"Lack of relevant experience\", \"No formal education mentioned\", \"Insufficient skills related to business analysis\"], \"summary\": \"The candidate has minimal relevant experience and lacks formal education or specific skills related to the business analyst position.\", \"strengths\": [\"Basic understanding of business analyst role\"], \"skills_score\": 20, \"overall_score\": 10, \"language_score\": 30, \"recommendation\": \"no\", \"education_score\": 0, \"experience_score\": 10, \"suggested_questions\": [\"Can you provide specific examples of your experience as a business analyst?\", \"What tools and methodologies are you familiar with in business analysis?\", \"How do you approach problem-solving in a business context?\"]}', '2026-02-18 20:14:42'),
(4, 5, 1, 5, 'openai/gpt-4o-mini', 60, 70, 50, 80, 40, 'maybe', '[\"Experience in business analysis\",\"Strong technical skills\",\"Ability to improve operational efficiency\"]', '[\"Lack of specific tools mentioned in the job description\",\"Limited experience in project management\",\"Language proficiency not clearly stated\"]', '[\"Can you elaborate on the data analysis tools you have used?\",\"What methodologies do you prefer for project management?\",\"How do you ensure effective communication with stakeholders?\"]', 'The candidate has relevant experience and skills but lacks some specific qualifications and language proficiency that may be required for the role.', '{\"gaps\": [\"Lack of specific tools mentioned in the job description\", \"Limited experience in project management\", \"Language proficiency not clearly stated\"], \"summary\": \"The candidate has relevant experience and skills but lacks some specific qualifications and language proficiency that may be required for the role.\", \"strengths\": [\"Experience in business analysis\", \"Strong technical skills\", \"Ability to improve operational efficiency\"], \"skills_score\": 70, \"overall_score\": 60, \"language_score\": 40, \"recommendation\": \"maybe\", \"education_score\": 80, \"experience_score\": 50, \"suggested_questions\": [\"Can you elaborate on the data analysis tools you have used?\", \"What methodologies do you prefer for project management?\", \"How do you ensure effective communication with stakeholders?\"]}', '2026-02-18 20:29:19'),
(5, 9, 7, 1, 'openai/gpt-4o-mini', 10, 0, 10, 10, 0, 'no', '[\"Experience in software development\",\"Team leadership\"]', '[\"Lack of PHP and Laravel skills\",\"No relevant software engineering experience\"]', '[\"Can you describe your experience with PHP?\",\"Have you worked with Laravel before?\"]', 'The candidate has experience in business analysis and team leadership but lacks the required skills in PHP and Laravel for the software engineer position.', '{\"gaps\": [\"Lack of PHP and Laravel skills\", \"No relevant software engineering experience\"], \"summary\": \"The candidate has experience in business analysis and team leadership but lacks the required skills in PHP and Laravel for the software engineer position.\", \"strengths\": [\"Experience in software development\", \"Team leadership\"], \"skills_score\": 0, \"overall_score\": 10, \"language_score\": 0, \"recommendation\": \"no\", \"education_score\": 10, \"experience_score\": 10, \"suggested_questions\": [\"Can you describe your experience with PHP?\", \"Have you worked with Laravel before?\"]}', '2026-02-19 21:18:24'),
(6, 10, 7, 1, 'openai/gpt-4o-mini', 10, 0, 10, 20, 0, 'no', '[\"Experience in software development\",\"Ability to analyze data\"]', '[\"No experience with PHP\",\"No experience with Laravel\",\"No relevant certifications\"]', '[\"Can you describe your experience with PHP?\",\"Have you worked with Laravel before?\",\"What projects have you completed using PHP?\"]', 'The candidate has experience in software development but lacks the specific skills required for the position, particularly in PHP and Laravel.', '{\"gaps\": [\"No experience with PHP\", \"No experience with Laravel\", \"No relevant certifications\"], \"summary\": \"The candidate has experience in software development but lacks the specific skills required for the position, particularly in PHP and Laravel.\", \"strengths\": [\"Experience in software development\", \"Ability to analyze data\"], \"skills_score\": 0, \"overall_score\": 10, \"language_score\": 0, \"recommendation\": \"no\", \"education_score\": 20, \"experience_score\": 10, \"suggested_questions\": [\"Can you describe your experience with PHP?\", \"Have you worked with Laravel before?\", \"What projects have you completed using PHP?\"]}', '2026-02-19 21:22:46');

-- --------------------------------------------------------

--
-- Table structure for table `ats_results`
--

CREATE TABLE `ats_results` (
  `id` int UNSIGNED NOT NULL,
  `application_id` int UNSIGNED NOT NULL,
  `overall_score` int DEFAULT NULL,
  `skills_score` int DEFAULT NULL,
  `experience_score` int DEFAULT NULL,
  `education_score` int DEFAULT NULL,
  `language_score` int DEFAULT NULL,
  `recommendation` varchar(20) DEFAULT NULL,
  `strengths` json DEFAULT NULL,
  `gaps` json DEFAULT NULL,
  `suggested_questions` json DEFAULT NULL,
  `summary` text,
  `raw_json` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `candidates`
--

CREATE TABLE `candidates` (
  `id` int UNSIGNED NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `candidates`
--

INSERT INTO `candidates` (`id`, `full_name`, `phone`, `created_at`) VALUES
(1, 'mohamed sharshar', '201003831471', '2026-02-18 11:22:05'),
(5, 'Mohamed sharshar', '01003831471', '2026-02-19 20:44:11'),
(6, '', '', '2026-02-19 20:45:33'),
(7, 'Mohamed Waleed sharshar', '1003831471', '2026-02-19 20:51:28');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` int UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text,
  `requirements` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `title`, `description`, `requirements`, `created_at`) VALUES
(1, 'Software Engineer', 'Looking for talented developer', 'PHP, Laravel', '2026-02-19 20:58:28'),
(5, 'Business Analyst', 'Job Description here...', 'Requirements here...', '2026-02-18 11:30:45'),
(6, 'Business Analyst', 'نبحث عن محلل أعمال ذو خبرة للانضمام إلى فريقنا. المسؤوليات تشمل تحليل متطلبات العمل وتطوير الحلول.', 'خبرة 3 سنوات في تحليل الأعمال', '2026-02-19 19:35:27'),
(7, 'Software Engineer', 'مطلوب مهندس برمجيات للعمل على تطوير تطبيقات الويب باستخدام أحدث التقنيات.', 'خبرة في Laravel و Vue.js', '2026-02-19 19:35:27'),
(8, 'Marketing Manager', 'نبحث عن مدير تسويق لقيادة استراتيجيات التسويق الرقمي وتطوير العلامة التجارية.', 'خبرة 5 سنوات في التسويق الرقمي', '2026-02-19 19:35:27'),
(9, 'Business Analyst', 'نبحث عن محلل أعمال ذو خبرة للانضمام إلى فريقنا. المسؤوليات تشمل تحليل متطلبات العمل وتطوير الحلول.', 'خبرة 3 سنوات في تحليل الأعمال', '2026-02-19 19:43:23'),
(10, 'Software Engineer', 'مطلوب مهندس برمجيات للعمل على تطوير تطبيقات الويب باستخدام أحدث التقنيات.', 'خبرة في Laravel و Vue.js', '2026-02-19 19:43:23'),
(11, 'Marketing Manager', 'نبحث عن مدير تسويق لقيادة استراتيجيات التسويق الرقمي وتطوير العلامة التجارية.', 'خبرة 5 سنوات في التسويق الرقمي', '2026-02-19 19:43:23'),
(12, 'Business Analyst', 'نبحث عن محلل أعمال ذو خبرة للانضمام إلى فريقنا. المسؤوليات تشمل تحليل متطلبات العمل وتطوير الحلول.', 'خبرة 3 سنوات في تحليل الأعمال', '2026-02-19 19:43:44'),
(13, 'Software Engineer', 'مطلوب مهندس برمجيات للعمل على تطوير تطبيقات الويب باستخدام أحدث التقنيات.', 'خبرة في Laravel و Vue.js', '2026-02-19 19:43:44'),
(14, 'Marketing Manager', 'نبحث عن مدير تسويق لقيادة استراتيجيات التسويق الرقمي وتطوير العلامة التجارية.', 'خبرة 5 سنوات في التسويق الرقمي', '2026-02-19 19:43:44'),
(15, 'Business Analyst', 'نبحث عن محلل أعمال ذو خبرة للانضمام إلى فريقنا. المسؤوليات تشمل تحليل متطلبات العمل وتطوير الحلول.', 'خبرة 3 سنوات في تحليل الأعمال', '2026-02-19 19:44:22'),
(16, 'Software Engineer', 'مطلوب مهندس برمجيات للعمل على تطوير تطبيقات الويب باستخدام أحدث التقنيات.', 'خبرة في Laravel و Vue.js', '2026-02-19 19:44:22'),
(17, 'Marketing Manager', 'نبحث عن مدير تسويق لقيادة استراتيجيات التسويق الرقمي وتطوير العلامة التجارية.', 'خبرة 5 سنوات في التسويق الرقمي', '2026-02-19 19:44:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_app_candidate` (`candidate_id`),
  ADD KEY `fk_app_job` (`job_id`);

--
-- Indexes for table `ats_evaluations`
--
ALTER TABLE `ats_evaluations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `application_id` (`application_id`),
  ADD KEY `candidate_id` (`candidate_id`),
  ADD KEY `job_id` (`job_id`);

--
-- Indexes for table `ats_results`
--
ALTER TABLE `ats_results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_ats_app` (`application_id`);

--
-- Indexes for table `candidates`
--
ALTER TABLE `candidates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_phone` (`phone`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `ats_evaluations`
--
ALTER TABLE `ats_evaluations`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `ats_results`
--
ALTER TABLE `ats_results`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `candidates`
--
ALTER TABLE `candidates`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `fk_app_candidate` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`),
  ADD CONSTRAINT `fk_app_job` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`);

--
-- Constraints for table `ats_results`
--
ALTER TABLE `ats_results`
  ADD CONSTRAINT `fk_ats_app` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
