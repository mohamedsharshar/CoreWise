# 🚀 دليل النشر الإنتاجي — Corewise Production Deployment Guide

> **المشروع:** Corewise — نظام إدارة شركات متكامل  
> **التاريخ:** يوليو 2026  
> **المُعد بواسطة:** AI Assistant

---

## 📋 جدول المحتويات

1. [نظرة عامة على البنية التحتية](#-نظرة-عامة-على-البنية-التحتية)
2. [الخدمات المطلوبة](#-الخدمات-المطلوبة)
3. [خيارات الاستضافة](#-خيارات-الاستضافة)
4. [التكاليف الشهرية التفصيلية](#-التكاليف-الشهرية-التفصيلية)
5. [خطوات النشر](#-خطوات-النشر)
6. [إعداد Hugging Face Spaces](#-إعداد-hugging-face-spaces)
7. [إعداد n8n Automation](#-إعداد-n8n-automation)
8. [إعداد بوابات الدفع](#-إعداد-بوابات-الدفع)
9. [الأمان والنسخ الاحتياطي](#-الأمان-والنسخ-الاحتياطي)
10. [Checklist النهائي](#-checklist-النهائي)

---

## 🏗️ نظرة عامة على البنية التحتية

المشروع بيتكون من **5 خدمات أساسية** لازم تشتغل مع بعض:

```mermaid
graph TB
    subgraph "🌐 العميل"
        B["Browser / Mobile App"]
    end

    subgraph "☁️ Application Server"
        L["Laravel 12 + Livewire 4"]
        R["Laravel Reverb (WebSocket)"]
        Q["Queue Worker"]
        S["Scheduler (Cron)"]
    end

    subgraph "🗄️ Database"
        M["MySQL 8.0+"]
    end

    subgraph "🤖 AI Services (Hugging Face)"
        HF1["RAG Chatbot API<br/>sharshar1-hr-chatbot.hf.space"]
        HF2["OCR Service<br/>sharshar1-ocr.hf.space"]
        HF3["Arabic HR Dataset<br/>sharshar1/arabic-hr-rag-dataset"]
    end

    subgraph "⚙️ Automation"
        N8N["n8n Workflows"]
        GROQ["Groq API (Llama 3.3 70B)"]
        OR["OpenRouter API (DeepSeek)"]
    end

    subgraph "💳 Payment"
        STR["Stripe (Global)"]
        PM["Paymob (Egypt/MENA)"]
    end

    B --> L
    B --> R
    L --> M
    L --> HF1
    L --> HF2
    L --> N8N
    N8N --> GROQ
    HF1 --> OR
    HF1 --> HF3
    L --> STR
    L --> PM
```

---

## 📦 الخدمات المطلوبة

| # | الخدمة | الوظيفة | مطلوبة؟ |
|---|---|---|---|
| 1 | **Application Server** | تشغيل Laravel + Reverb + Queue | ✅ إلزامي |
| 2 | **MySQL Database** | قاعدة بيانات (60+ جدول) | ✅ إلزامي |
| 3 | **n8n Server** | أتمتة التوظيف + الرواتب + الشات بوت | ✅ إلزامي |
| 4 | **HF Space: RAG Chatbot** | المساعد الذكي (FAQ + knowledge base) | ✅ إلزامي |
| 5 | **HF Space: OCR** | استخراج نصوص من CVs و مستندات | ✅ إلزامي |
| 6 | **Groq API** | LLM للشات بوت (Llama 3.3 70B) — مجاني | ✅ إلزامي |
| 7 | **OpenRouter API** | LLM للـ RAG (DeepSeek Chat) | ✅ إلزامي |
| 8 | **Stripe** | بوابة دفع عالمية | ⚡ اختياري |
| 9 | **Paymob** | بوابة دفع مصر/MENA | ⚡ اختياري |
| 10 | **SMTP (Gmail/Mailgun)** | إرسال بريد إلكتروني | ✅ إلزامي |
| 11 | **Domain + SSL** | نطاق + شهادة أمان | ✅ إلزامي |
| 12 | **CDN (Cloudflare)** | حماية + تسريع | 💡 موصى |

---

## 🏠 خيارات الاستضافة

### الخيار 1: 🟢 VPS (مُوصى — أفضل سعر/أداء)

> [!TIP]
> **أفضل خيار لعميل حقيقي** — تحكم كامل، سعر ثابت، أداء مستقر

**مقدمو الخدمة المُوصون:**

| المزود | الخطة | RAM | CPU | Storage | السعر/شهر |
|---|---|---|---|---|---|
| **Hetzner** (🏆 الأفضل) | CX31 | 8 GB | 4 vCPU | 80 GB SSD | **€7.49 (~$8)** |
| **DigitalOcean** | Droplet | 8 GB | 4 vCPU | 160 GB SSD | **$48** |
| **Contabo** (أرخص) | VPS M | 16 GB | 6 vCPU | 400 GB SSD | **€8.99 (~$10)** |
| **Vultr** | Cloud Compute | 8 GB | 4 vCPU | 100 GB SSD | **$48** |

**المتطلبات على الـ VPS:**
- Ubuntu 22.04/24.04 LTS
- PHP 8.3 + extensions (bcmath, gd, pdo_mysql, mbstring, xml, curl, zip, pcntl, sockets)
- MySQL 8.0+
- Nginx
- Node.js 20+
- Supervisor (لتشغيل Reverb + Queue + Scheduler)
- Certbot (SSL مجاني)

---

### الخيار 2: 🔵 Railway (PaaS — سهل لكن أغلى)

| المكون | التكلفة |
|---|---|
| App Service | ~$5-15/شهر (حسب الاستخدام) |
| MySQL Plugin | ~$5-10/شهر |
| **المجموع** | **~$10-25/شهر** |

> [!WARNING]
> Railway مش هيشغل Reverb WebSocket بشكل مثالي وقد تحتاج Pusher بدلاً منه ($0-49/شهر إضافي).

---

### الخيار 3: 🟣 Laravel Cloud

| المكون | التكلفة |
|---|---|
| App Instance | ~$12-25/شهر |
| Database | ~$10-15/شهر |
| WebSockets (Reverb) | مدمج |
| **المجموع** | **~$22-40/شهر** |

> [!NOTE]
> Laravel Cloud بيدعم Reverb بشكل طبيعي ومدمج. مناسب لو عايز deployment سهل بدون إدارة سيرفرات.

---

## 💰 التكاليف الشهرية التفصيلية

### السيناريو المُوصى: VPS + Hugging Face + n8n Cloud

| الخدمة | المزود | التكلفة الشهرية (USD) | ملاحظات |
|---|---|---|---|
| **VPS** (App + MySQL + n8n) | Hetzner CX31 | **$8** | يشغل كل حاجة على سيرفر واحد |
| **Domain** | Namecheap/Cloudflare | **$1** (~$12/سنة) | .com domain |
| **SSL Certificate** | Let's Encrypt | **$0** | مجاني تماماً |
| **CDN + DNS** | Cloudflare Free | **$0** | حماية DDoS + تسريع |
| **HF Space: RAG Chatbot** | Hugging Face | **$0** | Free tier (2 vCPU, 16GB) |
| **HF Space: OCR** | Hugging Face | **$0** | Free tier |
| **HF Dataset** | Hugging Face | **$0** | arabic-hr-rag-dataset |
| **Groq API** (Llama 3.3) | Groq | **$0** | Free tier (30 req/min) |
| **OpenRouter** (DeepSeek) | OpenRouter | **~$1-3** | ~$0.14/1M tokens (رخيص جداً) |
| **SMTP Mail** | Gmail App Password | **$0** | حد 500 إيميل/يوم |
| **Stripe** | Stripe | **2.9% + 30¢/transaction** | بالعملية فقط |

---

### 📊 ملخص التكاليف

| السيناريو | التكلفة الشهرية | مناسب لـ |
|---|---|---|
| 🟢 **الاقتصادي** (Hetzner + Free tiers) | **~$10-12/شهر** | شركة صغيرة (1-50 موظف) |
| 🔵 **المتوسط** (DigitalOcean + HF Pro) | **~$60-80/شهر** | شركة متوسطة (50-200 موظف) |
| 🟣 **المتقدم** (Laravel Cloud + HF Pro + Redis) | **~$100-150/شهر** | شركة كبيرة (200+ موظف) |

> [!IMPORTANT]
> ### تكلفة المشروع لمرة واحدة (One-time)
> | البند | التكلفة |
> |---|---|
> | Domain Registration (سنة) | ~$12 |
> | إعداد وتهيئة أولية | وقتك فقط |
> | **المجموع لمرة واحدة** | **~$12** |

---

## 🔧 خطوات النشر (VPS — Hetzner)

### الخطوة 1: إعداد السيرفر

```bash
# تحديث السيرفر
sudo apt update && sudo apt upgrade -y

# تثبيت الأساسيات
sudo apt install -y software-properties-common curl git unzip

# إضافة مستودع PHP 8.3
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update

# تثبيت PHP 8.3 + الإضافات
sudo apt install -y php8.3 php8.3-fpm php8.3-mysql php8.3-mbstring \
  php8.3-xml php8.3-curl php8.3-zip php8.3-gd php8.3-bcmath \
  php8.3-pcntl php8.3-sockets php8.3-intl

# تثبيت MySQL 8
sudo apt install -y mysql-server
sudo mysql_secure_installation

# تثبيت Nginx
sudo apt install -y nginx

# تثبيت Node.js 20
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install -y nodejs

# تثبيت Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# تثبيت Supervisor
sudo apt install -y supervisor
```

### الخطوة 2: إعداد قاعدة البيانات

```bash
sudo mysql -u root -p <<EOF
CREATE DATABASE corewise CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'corewise'@'localhost' IDENTIFIED BY 'YOUR_STRONG_PASSWORD_HERE';
GRANT ALL PRIVILEGES ON corewise.* TO 'corewise'@'localhost';
FLUSH PRIVILEGES;
EOF
```

### الخطوة 3: نشر الكود

```bash
# إنشاء مجلد التطبيق
sudo mkdir -p /var/www/corewise
sudo chown -R $USER:www-data /var/www/corewise

# رفع الكود (Git أو SCP)
cd /var/www/corewise
git clone <repo-url> .

# تثبيت الاعتماديات
composer install --no-dev --optimize-autoloader
npm ci && npm run build

# إعداد البيئة
cp .env.example .env
# ✏️ عدّل .env بالإعدادات الإنتاجية (انظر القسم التالي)

php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link

# الكاشينج
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# الصلاحيات
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

### الخطوة 4: إعداد .env الإنتاجي

```env
APP_NAME=Corewise
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=corewise
DB_USERNAME=corewise
DB_PASSWORD=YOUR_STRONG_PASSWORD_HERE

# Session & Security
SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
SESSION_ENCRYPT=true

# Cache & Queue
CACHE_STORE=database
QUEUE_CONNECTION=database

# Broadcasting (Reverb)
BROADCAST_CONNECTION=reverb
REVERB_APP_ID=YOUR_REVERB_ID
REVERB_APP_KEY=YOUR_REVERB_KEY
REVERB_APP_SECRET=YOUR_REVERB_SECRET
REVERB_HOST=yourdomain.com
REVERB_PORT=443
REVERB_SCHEME=https

VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"

# AI Services
HR_GENIE_RAG_API_URL=https://your-hf-space-chatbot.hf.space
HR_GENIE_RAG_API_TOKEN=YOUR_HF_TOKEN
HR_GENIE_RAG_API_TIMEOUT=180

# n8n
N8N_WEBHOOK_URL=https://yourdomain.com:5678/webhook/ats/apply
N8N_RETURN_URL=https://yourdomain.com/webhook/ats/update-scores
N8N_AUTOMATION_TOKEN=GENERATE_STRONG_TOKEN_HERE
N8N_ATTENDANCE_REPORT_WEBHOOK=https://yourdomain.com:5678/webhook/attendance/monthly-report
N8N_PAYROLL_WEBHOOK_URL=https://yourdomain.com:5678/webhook/payroll-approved
N8N_CALCULATE_WEBHOOK_URL=https://yourdomain.com:5678/webhook/payroll/full-calculation

# Stripe (Production keys!)
STRIPE_KEY=pk_live_XXXXXXXXXXXX
STRIPE_SECRET=sk_live_XXXXXXXXXXXX
STRIPE_WEBHOOK_SECRET=whsec_XXXXXXXXXXXX
CASHIER_MODEL=App\Models\Company

# Stripe Price IDs (Create new in Stripe Dashboard - Live mode)
STRIPE_PRICE_STARTER_MONTHLY=price_XXXXXXXXXXXX
STRIPE_PRICE_STARTER_YEARLY=price_XXXXXXXXXXXX
STRIPE_PRICE_GROWTH_MONTHLY=price_XXXXXXXXXXXX
STRIPE_PRICE_GROWTH_YEARLY=price_XXXXXXXXXXXX
STRIPE_PRICE_ENTERPRISE_MONTHLY=price_XXXXXXXXXXXX
STRIPE_PRICE_ENTERPRISE_YEARLY=price_XXXXXXXXXXXX

# Paymob (Egypt)
PAYMOB_API_KEY=YOUR_LIVE_PAYMOB_KEY
PAYMOB_INTEGRATION_ID=YOUR_INTEGRATION_ID
PAYMOB_IFRAME_ID=YOUR_IFRAME_ID
PAYMOB_HMAC=YOUR_HMAC

# Mail (أفضل استخدام Mailgun/SES في الإنتاج)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-business-email@gmail.com
MAIL_PASSWORD=YOUR_APP_PASSWORD
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="Corewise"

# Social Login (Update redirect URIs!)
GOOGLE_CLIENT_ID=YOUR_GOOGLE_CLIENT_ID
GOOGLE_CLIENT_SECRET=YOUR_GOOGLE_SECRET
GOOGLE_REDIRECT_URI=https://yourdomain.com/auth/google/callback

GITHUB_CLIENT_ID=YOUR_GITHUB_CLIENT_ID
GITHUB_CLIENT_SECRET=YOUR_GITHUB_SECRET
GITHUB_REDIRECT_URI=https://yourdomain.com/auth/github/callback

# Sanctum
SANCTUM_STATEFUL_DOMAINS=yourdomain.com,www.yourdomain.com

# Logging
LOG_CHANNEL=stack
LOG_LEVEL=error
```

### الخطوة 5: إعداد Nginx

```nginx
# /etc/nginx/sites-available/corewise
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    server_name yourdomain.com www.yourdomain.com;

    root /var/www/corewise/public;
    index index.php;

    ssl_certificate /etc/letsencrypt/live/yourdomain.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/yourdomain.com/privkey.pem;

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;

    # Gzip compression
    gzip on;
    gzip_types text/plain text/css application/json application/javascript text/xml;

    # Max upload size (for CVs and documents)
    client_max_body_size 50M;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_read_timeout 300;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    # Reverb WebSocket Proxy
    location /app {
        proxy_pass http://127.0.0.1:8080;
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection "upgrade";
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
        proxy_read_timeout 86400;
    }
}
```

```bash
# تفعيل الموقع
sudo ln -s /etc/nginx/sites-available/corewise /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx

# SSL مجاني
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
```

### الخطوة 6: إعداد Supervisor

```ini
; /etc/supervisor/conf.d/corewise.conf

; Laravel Reverb (WebSocket Server)
[program:corewise-reverb]
command=php /var/www/corewise/artisan reverb:start --host=0.0.0.0 --port=8080
autostart=true
autorestart=true
user=www-data
redirect_stderr=true
stdout_logfile=/var/log/supervisor/corewise-reverb.log
stopwaitsecs=3600

; Laravel Queue Worker
[program:corewise-queue]
command=php /var/www/corewise/artisan queue:work database --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=www-data
numprocs=2
process_name=%(program_name)s_%(process_num)02d
redirect_stderr=true
stdout_logfile=/var/log/supervisor/corewise-queue.log
stopwaitsecs=3600

; Laravel Scheduler
[program:corewise-scheduler]
command=/bin/bash -c "while [ true ]; do (php /var/www/corewise/artisan schedule:run --verbose --no-interaction &); sleep 60; done"
autostart=true
autorestart=true
user=www-data
redirect_stderr=true
stdout_logfile=/var/log/supervisor/corewise-scheduler.log
```

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start all
```

**أو بدل Scheduler عبر Supervisor, استخدم Crontab:**

```bash
# sudo crontab -u www-data -e
* * * * * cd /var/www/corewise && php artisan schedule:run >> /dev/null 2>&1
```

---

## 🤖 إعداد Hugging Face Spaces

المشروع بيعتمد على **3 خدمات** على Hugging Face:

### 1. RAG Chatbot Space (`sharshar1-hr-chatbot`)

| البند | التفاصيل |
|---|---|
| **النوع** | HF Space (Docker) |
| **Framework** | FastAPI + Uvicorn |
| **Model** | `sentence-transformers/paraphrase-multilingual-MiniLM-L12-v2` (Embedding) |
| **LLM Backend** | OpenRouter → DeepSeek Chat v3 |
| **Dataset** | `sharshar1/arabic-hr-rag-dataset` (knowledge_chunks.jsonl + faq_pairs.jsonl) |
| **الخطة** | Free (2 vCPU, 16GB RAM) — كافي تماماً |

**خطوات النشر:**
```bash
# من مجلد ai/hf_space_rag_api
pip install huggingface_hub
python push_to_hf.py
```

**Environment Variables في HF Space Settings:**
```
OPENROUTER_API_KEY=sk-or-XXXXXXXXXXXX
OPENROUTER_MODEL=deepseek/deepseek-chat-v3-0324
EMBEDDING_MODEL=sentence-transformers/paraphrase-multilingual-MiniLM-L12-v2
```

> [!WARNING]
> **مهم:** في الـ Free tier، الـ Space بينام بعد 48 ساعة بدون استخدام. أول ريكويست بعد كده بياخد ~30-60 ثانية (cold start).
> **الحل:** إما ترقية لـ HF Space Pro ($9/شهر) أو عمل cron job بيبعت ping كل ساعة.

### 2. OCR Space (`sharshar1-ocr`)

| البند | التفاصيل |
|---|---|
| **النوع** | HF Space (Docker) |
| **الاستخدام** | استخراج نصوص من CVs (PDF/Image) |
| **المكتبة** | PyMuPDF (pymupdf) |
| **الخطة** | Free — كافي |

### 3. Arabic HR Dataset

| البند | التفاصيل |
|---|---|
| **النوع** | HF Dataset |
| **المحتوى** | knowledge_chunks.jsonl + faq_pairs.jsonl |
| **التكلفة** | مجاني تماماً |
| **الاستخدام** | بيتحمل تلقائياً عند بدء تشغيل RAG API |

---

## ⚙️ إعداد n8n Automation

### خيارات تشغيل n8n:

| الخيار | التكلفة | الإيجابيات | السلبيات |
|---|---|---|---|
| **Self-hosted على نفس VPS** | **$0** (مجاني) | تحكم كامل، نفس السيرفر | يستهلك RAM |
| **n8n Cloud Starter** | **$24/شهر** | سهل، بدون إدارة | تكلفة إضافية |
| **Docker على VPS منفصل** | **~$5/شهر** | معزول عن الإنتاج | سيرفر إضافي |

### التشغيل على نفس الـ VPS (مُوصى للبداية):

```bash
# تثبيت Docker
curl -fsSL https://get.docker.com | sh

# تشغيل n8n
docker run -d --restart unless-stopped \
  --name n8n \
  -p 5678:5678 \
  -v n8n_data:/home/node/.n8n \
  -e N8N_HOST=yourdomain.com \
  -e N8N_PORT=5678 \
  -e N8N_PROTOCOL=https \
  -e WEBHOOK_URL=https://yourdomain.com:5678/ \
  -e N8N_BASIC_AUTH_ACTIVE=true \
  -e N8N_BASIC_AUTH_USER=admin \
  -e N8N_BASIC_AUTH_PASSWORD=STRONG_PASSWORD \
  -e GENERIC_TIMEZONE=Africa/Cairo \
  n8nio/n8n
```

### الـ Workflows اللي لازم تتنقل:

| # | Workflow | الملف | الوظيفة |
|---|---|---|---|
| 1 | **ATS - CV Analysis** | `ATS - HR-Genie CV.json` | تحليل السير الذاتية + OCR + تقييم AI |
| 2 | **Attendance Report** | `Attendance_Monthly_Report_Improved.json` | تقارير حضور شهرية |
| 3 | **Support Chatbot** | `CoreWise_Support_Chatbot_Improved.json` | شات بوت دعم (Groq + Llama 3.3) |
| 4 | **Payroll Automation** | `HR-Genie Payroll Automation.json` | حساب رواتب تلقائي |
| 5 | **Payslip Distribution** | `📨 Payroll - Distribute Payslips.json` | إرسال كشوف رواتب |
| 6 | **Salary Calculator** | `HR Salary Calculator.json` | حساب المرتبات |
| 7 | **Task Distribution** | `Task Auto Distribution - Admin Review.json` | توزيع المهام تلقائياً |

### Credentials المطلوبة في n8n:

| Credential | الخدمة | التكلفة |
|---|---|---|
| **Groq API** | LLM (Llama 3.3 70B) | 🆓 مجاني |
| **Webhook URLs** | التواصل مع Laravel | — |

> [!TIP]
> **Groq API مجاني تماماً** ويوفر سرعة عالية جداً لموديل Llama 3.3 70B. الحد المجاني = 30 request/minute و 14,400 request/day.

---

## 💳 إعداد بوابات الدفع

### Stripe (للعملاء الدوليين)

1. **إنشاء حساب Stripe Live**: [stripe.com](https://stripe.com)
2. **إنشاء Products + Prices** على Stripe Dashboard:

| المنتج | الخطة الشهرية | الخطة السنوية | النوع |
|---|---|---|---|
| **Essential** | حسب العملة/موظف | حسب العملة/موظف | `per_unit` × quantity |
| **Growth** | حسب العملة/موظف | حسب العملة/موظف | `per_unit` × quantity |
| **Premium** | حسب العملة/موظف | حسب العملة/موظف | `per_unit` × quantity |

3. **إعداد Webhook** في Stripe Dashboard:
   - URL: `https://yourdomain.com/stripe/webhook`
   - Events: `checkout.session.completed`, `invoice.paid`, `customer.subscription.*`

### Paymob (للعملاء في مصر والمنطقة العربية)

1. سجّل في [Paymob](https://paymob.com)
2. احصل على `API Key` + `Integration ID` + `HMAC`
3. اضفهم في `.env`

---

## 🔐 الأمان والنسخ الاحتياطي

### قائمة الأمان الإلزامية

- [x] `APP_DEBUG=false`
- [x] `APP_ENV=production`
- [x] HTTPS مُفعّل (SSL)
- [x] `SESSION_SECURE_COOKIE=true`
- [x] `SESSION_ENCRYPT=true`
- [x] Security Headers في Nginx
- [x] Firewall (UFW) — فتح ports 80, 443, 22 فقط
- [x] تغيير كلمات مرور قاعدة البيانات
- [x] مفاتيح Stripe/Paymob إنتاجية (pk_live / sk_live)
- [x] `BCRYPT_ROUNDS=12`

### النسخ الاحتياطي التلقائي

```bash
# /etc/cron.d/corewise-backup
# نسخ احتياطي يومي الساعة 3 صباحاً
0 3 * * * root mysqldump -u corewise -pYOUR_PASSWORD corewise | gzip > /backups/corewise_$(date +\%Y\%m\%d).sql.gz

# حذف النسخ الأقدم من 30 يوم
0 4 * * * root find /backups -name "corewise_*.sql.gz" -mtime +30 -delete
```

### Firewall

```bash
sudo ufw allow OpenSSH
sudo ufw allow 'Nginx Full'
sudo ufw allow 5678  # n8n (أو أفضل: proxy عبر Nginx)
sudo ufw enable
```

---

## ✅ Checklist النهائي

### قبل الإطلاق

- [ ] **Server**: VPS جاهز + Ubuntu + PHP 8.3 + MySQL + Nginx
- [ ] **Code**: الكود مرفوع + `composer install --no-dev`
- [ ] **Database**: Migration + Seeding (خصوصاً `SubscriptionSeeder`)
- [ ] **SSL**: HTTPS مفعل عبر Certbot
- [ ] **.env**: كل المتغيرات بقيم إنتاجية حقيقية
- [ ] **Reverb**: WebSocket شغال عبر Supervisor + Nginx proxy
- [ ] **Queue**: Queue worker شغال عبر Supervisor
- [ ] **Scheduler**: Cron job متضاف
- [ ] **Cache**: `php artisan optimize` (config + route + view + event cache)
- [ ] **Storage**: `php artisan storage:link`

### الخدمات الخارجية

- [ ] **HF Space (RAG)**: منشور وشغال + OPENROUTER_API_KEY
- [ ] **HF Space (OCR)**: منشور وشغال
- [ ] **n8n**: شغال + كل الـ 7 workflows مستوردة ومفعّلة
- [ ] **Groq API**: حساب + API key في n8n
- [ ] **Stripe**: حساب Live + Products + Webhook
- [ ] **Paymob**: حساب + Integration ID
- [ ] **Google OAuth**: Redirect URI محدّث
- [ ] **Mail**: SMTP شغال (Gmail/Mailgun)

### الاختبار النهائي

- [ ] تسجيل دخول (Employee + Admin + HR)
- [ ] إنشاء شركة جديدة (Trial 14 يوم)
- [ ] تسجيل حضور GPS
- [ ] إرسال رسالة chat (WebSocket)
- [ ] رفع CV على ATS (OCR + AI Scoring)
- [ ] تشغيل Payroll run
- [ ] اختبار Stripe Checkout
- [ ] RAG Chatbot يرد على الأسئلة
- [ ] إرسال بريد إلكتروني (Payslip PDF)
- [ ] الموقع شغال بـ 3 لغات (AR + EN + FR)

---

## 📊 ملخص نهائي — أقل تكلفة ممكنة

> [!IMPORTANT]
> ### 🏆 أفضل Setup لعميل حقيقي بأقل تكلفة:
>
> | الخدمة | المزود | التكلفة |
> |---|---|---|
> | VPS (كل شيء: App + DB + n8n) | Hetzner CX31 | **$8/شهر** |
> | Domain (.com) | Cloudflare/Namecheap | **$1/شهر** |
> | SSL | Let's Encrypt | **مجاني** |
> | CDN + Protection | Cloudflare Free | **مجاني** |
> | RAG Chatbot | HF Space Free | **مجاني** |
> | OCR Service | HF Space Free | **مجاني** |
> | HR Dataset | HF Datasets | **مجاني** |
> | LLM (n8n Chatbot) | Groq Free | **مجاني** |
> | LLM (RAG Backend) | OpenRouter DeepSeek | **~$1-3/شهر** |
> | Email | Gmail App Password | **مجاني** |
> | Payment Processing | Stripe | **2.9%/عملية** |
> | **المجموع الشهري** | | **~$10-12/شهر فقط!** 🎉 |

