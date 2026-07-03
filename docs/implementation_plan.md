# 🚀 خطة Deploy مجاني لمشروع CoreWise بالكامل

## نظرة عامة على المشروع

المشروع بيتكون من **4 أجزاء رئيسية** لازم كلهم يتعملهم deploy:

| المكون | التقنية | الوصف |
|--------|---------|-------|
| **Laravel App** | PHP 8.3 + Laravel 12 | التطبيق الرئيسي (Backend + Blade Views) |
| **MySQL Database** | MySQL | قاعدة البيانات |
| **RAG AI API** | Python (FastAPI/Flask) | الـ AI Chatbot على HuggingFace Spaces |
| **n8n Workflows** | Node.js (n8n) | أتمتة الـ HR workflows (ATS, Payroll, Attendance) |

## الخطة المقترحة - كل حاجة مجاني ✅

---

### 1️⃣ Laravel App → **Railway** (Free Tier)

> [!IMPORTANT]
> Railway بيديك **$5 رصيد مجاني شهرياً** كفاية لتطبيق Laravel صغير-متوسط.

**الخطوات:**
1. سجل حساب على [railway.app](https://railway.app) باستخدام GitHub
2. اعمل New Project → Deploy from GitHub Repo
3. اختار الـ repo: `mohamedsharshar/CoreWise`
4. Railway هيقرأ الـ `nixpacks.toml` الموجود فعلاً ويعمل build تلقائي
5. ضيف **MySQL Database** من Railway Dashboard → `+ New → Database → MySQL`
6. ضبط الـ Environment Variables (هتلاقيهم تحت)

**Environment Variables المطلوبة على Railway:**

```env
APP_NAME=Corewise
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:rv6BeRVt84zXXNZKLamZCNbSydpDiStFS31kYkxuQGY=
APP_URL=https://your-app.up.railway.app

# Database - Railway MySQL (auto-provided)
DB_CONNECTION=mysql
DB_HOST=${MYSQLHOST}
DB_PORT=${MYSQLPORT}
DB_DATABASE=${MYSQLDATABASE}
DB_USERNAME=${MYSQLUSER}
DB_PASSWORD=${MYSQLPASSWORD}

# Session & Cache
SESSION_DRIVER=database
SESSION_LIFETIME=120
CACHE_STORE=database
QUEUE_CONNECTION=database

# Mail
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=mmshsh05@gmail.com
MAIL_PASSWORD=vkmmmlitwkafcwyq
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=mmshsh05@gmail.com
MAIL_FROM_NAME="Corewise"

# Security
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=lax

# Stripe
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...
STRIPE_WEBHOOK_SECRET=whsec_...

# Stripe Prices
STRIPE_PRICE_STARTER_MONTHLY=price_1TgQHF00c44QDFZTyIYKo5YU
STRIPE_PRICE_STARTER_YEARLY=price_1TgQJ100c44QDFZT4NP3jGcB
STRIPE_PRICE_GROWTH_MONTHLY=price_1TgQJy00c44QDFZTxSN6RYzz
STRIPE_PRICE_GROWTH_YEARLY=price_1TgQKH00c44QDFZTtvdMrUa5
STRIPE_PRICE_ENTERPRISE_MONTHLY=price_1TgQNT00c44QDFZTFVrZneLL
STRIPE_PRICE_ENTERPRISE_YEARLY=price_1TgQNp00c44QDFZTPZfnHb6L
CASHIER_MODEL=App\Models\Company

# Paymob
PAYMOB_API_KEY=...
PAYMOB_HMAC=BEDD0556C23582A91C030FB97F451DDF

# RAG AI
HR_GENIE_RAG_API_URL=https://sharshar1-hr-chatbot.hf.space
HR_GENIE_RAG_API_TIMEOUT=180

# Google OAuth (update redirect URI after deploy)
GOOGLE_CLIENT_ID=709227560476-...
GOOGLE_CLIENT_SECRET=GOCSPX-...
GOOGLE_REDIRECT_URI=https://your-app.up.railway.app/auth/google/callback

# GitHub OAuth (update redirect URI after deploy)
GITHUB_CLIENT_ID=Ov23liVh2qZeMm7PPQuv
GITHUB_CLIENT_SECRET=5d5a35fdd5823ce8d022d17b22f15f5f300f1910
GITHUB_REDIRECT_URI=https://your-app.up.railway.app/auth/github/callback

# Logging
LOG_CHANNEL=stack
LOG_LEVEL=error
```

> [!WARNING]
> **بعد الـ Deploy لازم تحدث:**
> - `APP_URL` بالـ Railway URL الفعلي
> - `GOOGLE_REDIRECT_URI` و `GITHUB_REDIRECT_URI` بالـ URL الجديد
> - إعدادات Google Console و GitHub OAuth App بالـ redirect URIs الجديدة
> - `STRIPE_WEBHOOK_SECRET` لازم تعمل webhook endpoint جديد على Stripe Dashboard بالـ URL الجديد

---

### 2️⃣ MySQL Database → **Railway MySQL** (مُضمّن في Railway)

Railway بيديك MySQL مجاني ضمن الـ $5 credit. لما تضيف الـ MySQL plugin:
- Railway هيعمل auto-inject للمتغيرات: `MYSQLHOST`, `MYSQLPORT`, `MYSQLDATABASE`, `MYSQLUSER`, `MYSQLPASSWORD`
- الـ `nixpacks.toml` عندك فيه migration بتتنفذ تلقائي في الـ deploy phase

**بديل مجاني لو Railway مش كفاية:**
- [PlanetScale](https://planetscale.com) - Free tier بـ 5GB storage
- [TiDB Cloud](https://tidbcloud.com) - Free tier بـ 5GB
- [Aiven](https://aiven.io) - Free MySQL

---

### 3️⃣ RAG AI API → **HuggingFace Spaces** (موجود فعلاً ✅)

الـ RAG API **شغال فعلاً** على HuggingFace Spaces:
- URL: `https://sharshar1-hr-chatbot.hf.space`
- بيستخدم Docker (`Dockerfile` موجود)
- **مفيش حاجة تعملها هنا** - بس تأكد إنه شغال

> [!NOTE]
> HuggingFace Spaces Free Tier بيعمل sleep بعد فترة عدم استخدام. الـ API ممكن ياخد 30-60 ثانية يصحى أول مرة.

---

### 4️⃣ n8n Workflows → خيارات مجانية

> [!IMPORTANT]
> **الـ n8n workflows (ATS, Payroll, Attendance)** - عندك كذا خيار:

#### الخيار A: **n8n Cloud Free** (الأسهل)
- [n8n.cloud](https://n8n.cloud) - Free tier بـ 5 workflows
- استورد الـ JSON files الموجودة في مجلد `n8n/`
- حدث الـ webhook URLs في الـ `.env` بالـ n8n cloud URLs

#### الخيار B: **Self-host n8n على Railway** (أكتر تحكم)
- ضيف service جديد في Railway project
- استخدم Docker image: `n8nio/n8n`
- ممكن ياخد من الـ $5 credit

#### الخيار C: **تشغيله Local فقط** (مؤقت)
- سيب n8n يشتغل على جهازك محلي
- استخدم [ngrok](https://ngrok.com) عشان يبقى accessible من Railway

**أنا بنصح بالخيار A (n8n Cloud)** لأنه أسهل والـ free tier كفاية.

---

### 5️⃣ WebSocket (Laravel Reverb) → خيار مجاني

> [!WARNING]
> Laravel Reverb محتاج process ثاني يشتغل (زي ما في الـ Procfile). على Railway ممكن تضيفه كـ separate service، لكن هياخد من الـ credit.

**البديل المجاني: Pusher Free Tier**
- [Pusher](https://pusher.com) - Free tier بـ 200K messages/day
- غيّر `BROADCAST_CONNECTION=pusher` بدل `reverb`
- ضيف Pusher credentials في الـ `.env`
- أسهل في الـ deployment ومش محتاج process ثاني

---

## ⚡ ملخص الخطة

| المكون | المنصة | التكلفة | الجهد |
|--------|--------|---------|-------|
| Laravel App | Railway | مجاني ($5/شهر credit) | متوسط |
| MySQL DB | Railway MySQL | مُضمّن | سهل |
| RAG AI | HuggingFace Spaces | مجاني (موجود) | لا شيء |
| n8n Workflows | n8n Cloud | مجاني (5 workflows) | سهل |
| WebSocket | Pusher Free | مجاني | سهل |

---

## 📋 الخطوات بالترتيب

1. **سجّل على Railway** واربط حساب GitHub
2. **اعمل New Project** → Deploy from GitHub → `CoreWise`
3. **ضيف MySQL** من Railway Dashboard
4. **ضيف Environment Variables** (اللي فوق)
5. **استنى الـ Build** يخلص (أول مرة 3-5 دقايق)
6. **حدث OAuth Redirect URIs** بالـ Railway URL
7. **سجّل على n8n Cloud** واستورد الـ workflows
8. **حدث n8n webhook URLs** في Railway env vars
9. **اعمل Pusher account** وحدث broadcast settings (اختياري)
10. **اختبر كل حاجة** 🎉

---

## Open Questions

> [!IMPORTANT]
> 1. **هل عايزني أنفذ الخطوات دي معاك خطوة بخطوة؟** ولا عايز تعملها بنفسك؟
> 2. **هل الـ n8n workflows ضرورية في أول deploy؟** ولا ممكن نبدأ بالـ Laravel app والـ database بس؟
> 3. **هل عندك Railway account؟** ولا محتاج تسجّل واحد جديد؟
> 4. **بخصوص الـ WebSocket (Chat):** عايز تستخدم Pusher (أسهل) ولا تشغل Reverb كـ separate service على Railway؟
