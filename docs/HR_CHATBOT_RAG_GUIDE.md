# 🤖 دليل إنشاء HR Chatbot باستخدام RAG و Python

## 📋 نظرة عامة

هذا الدليل يشرح كيفية إنشاء Chatbot ذكي لنظام HR باستخدام تقنية RAG (Retrieval Augmented Generation) مع Python، ورفعه على Hugging Face Spaces، ثم ربطه بمشروع Laravel.

---

## 🏗️ الهيكل العام للمشروع

```
hr-chatbot-rag/
├── app.py                    # التطبيق الرئيسي (FastAPI/Gradio)
├── requirements.txt          # المكتبات المطلوبة
├── knowledge_base/           # قاعدة المعرفة
│   ├── hr_policies.txt       # سياسات الموارد البشرية
│   ├── leave_rules.txt       # قواعد الإجازات
│   ├── attendance_rules.txt  # قواعد الحضور والانصراف
│   └── faq.txt               # الأسئلة الشائعة
├── embeddings/               # ملفات الـ Embeddings
│   └── vectorstore/          # قاعدة البيانات المتجهية
├── utils/
│   ├── document_loader.py    # تحميل المستندات
│   ├── text_splitter.py      # تقسيم النصوص
│   └── rag_chain.py          # سلسلة RAG
└── README.md
```

---

## 📦 المتطلبات (requirements.txt)

```txt
# Core
fastapi==0.109.0
uvicorn==0.27.0
python-multipart==0.0.6

# LangChain & RAG
langchain==0.1.0
langchain-community==0.0.13
langchain-huggingface==0.0.1

# Embeddings & Vector Store
sentence-transformers==2.2.2
faiss-cpu==1.7.4
chromadb==0.4.22

# Hugging Face
huggingface-hub==0.20.2
transformers==4.36.2
accelerate==0.25.0

# Utilities
python-dotenv==1.0.0
pydantic==2.5.3

# For Gradio Interface (optional)
gradio==4.14.0
```

---

## 🔧 الخطوة 1: إنشاء قاعدة المعرفة

### 📄 ملف سياسات HR (knowledge_base/hr_policies.txt)

```txt
# سياسات الموارد البشرية - HR Genie

## ساعات العمل
- ساعات العمل الرسمية من 9:00 صباحاً حتى 5:00 مساءً
- يوم العمل 8 ساعات
- استراحة الغداء ساعة واحدة من 1:00 إلى 2:00 ظهراً

## الإجازات السنوية
- كل موظف يستحق 21 يوم إجازة سنوية مدفوعة الأجر
- يجب تقديم طلب الإجازة قبل أسبوع على الأقل
- الإجازات الطارئة يجب إخطار المدير المباشر فوراً

## الإجازات المرضية
- يستحق الموظف 15 يوم إجازة مرضية سنوياً
- يجب تقديم شهادة طبية للإجازات أكثر من يومين

## الحضور والانصراف
- التأخير المسموح به 15 دقيقة
- التأخير أكثر من 15 دقيقة يتم خصمه من الراتب
- 3 تأخيرات تساوي يوم غياب
```

### 📄 ملف الأسئلة الشائعة (knowledge_base/faq.txt)

```txt
# الأسئلة الشائعة - FAQ

س: كيف أطلب إجازة؟
ج: يمكنك طلب الإجازة من خلال نظام HR Genie > قسم الإجازات > طلب إجازة جديدة

س: كم يوم إجازة متبقي لي؟
ج: يمكنك معرفة رصيد إجازاتك من لوحة التحكم الرئيسية أو من قسم الإجازات

س: كيف أسجل حضوري؟
ج: يتم تسجيل الحضور تلقائياً عند الدخول للنظام أو من خلال زر "تسجيل الحضور"

س: ماذا لو نسيت تسجيل الانصراف؟
ج: تواصل مع قسم HR لتعديل سجل الحضور الخاص بك

س: كيف أرفع مستند؟
ج: من قسم المستندات > رفع مستند جديد > اختر الملف واكتب الوصف
```

---

## 🐍 الخطوة 2: كود Python الأساسي

### 📄 ملف تحميل المستندات (utils/document_loader.py)

```python
import os
from langchain.document_loaders import TextLoader, DirectoryLoader
from langchain.text_splitter import RecursiveCharacterTextSplitter

class KnowledgeBaseLoader:
    def __init__(self, knowledge_path: str = "knowledge_base"):
        self.knowledge_path = knowledge_path
        self.text_splitter = RecursiveCharacterTextSplitter(
            chunk_size=500,
            chunk_overlap=50,
            separators=["\n\n", "\n", ".", "!", "?", "،", " "]
        )
    
    def load_documents(self):
        """تحميل جميع المستندات من مجلد قاعدة المعرفة"""
        documents = []
        
        for filename in os.listdir(self.knowledge_path):
            if filename.endswith('.txt'):
                file_path = os.path.join(self.knowledge_path, filename)
                loader = TextLoader(file_path, encoding='utf-8')
                documents.extend(loader.load())
        
        return documents
    
    def split_documents(self, documents):
        """تقسيم المستندات إلى أجزاء صغيرة"""
        return self.text_splitter.split_documents(documents)
    
    def load_and_split(self):
        """تحميل وتقسيم المستندات"""
        docs = self.load_documents()
        return self.split_documents(docs)
```

### 📄 ملف RAG Chain (utils/rag_chain.py)

```python
from langchain.embeddings import HuggingFaceEmbeddings
from langchain.vectorstores import FAISS
from langchain.chains import RetrievalQA
from langchain.llms import HuggingFaceHub
from langchain.prompts import PromptTemplate

class HRChatbotRAG:
    def __init__(self, documents=None):
        # تهيئة نموذج Embeddings
        self.embeddings = HuggingFaceEmbeddings(
            model_name="sentence-transformers/paraphrase-multilingual-MiniLM-L12-v2"
        )
        
        # إنشاء Vector Store
        if documents:
            self.vectorstore = FAISS.from_documents(documents, self.embeddings)
        else:
            self.vectorstore = None
        
        # تهيئة LLM
        self.llm = HuggingFaceHub(
            repo_id="google/flan-t5-large",
            model_kwargs={"temperature": 0.5, "max_length": 512}
        )
        
        # إنشاء Prompt Template
        self.prompt_template = PromptTemplate(
            input_variables=["context", "question"],
            template="""أنت مساعد ذكي لنظام الموارد البشرية HR Genie.
            استخدم المعلومات التالية للإجابة على سؤال المستخدم.
            إذا لم تجد الإجابة في المعلومات المتاحة، قل "عذراً، لا أملك معلومات كافية للإجابة على هذا السؤال."
            
            المعلومات المتاحة:
            {context}
            
            سؤال المستخدم: {question}
            
            الإجابة:"""
        )
    
    def create_chain(self):
        """إنشاء سلسلة RAG"""
        if not self.vectorstore:
            raise ValueError("Vector store not initialized")
        
        retriever = self.vectorstore.as_retriever(
            search_type="similarity",
            search_kwargs={"k": 3}
        )
        
        chain = RetrievalQA.from_chain_type(
            llm=self.llm,
            chain_type="stuff",
            retriever=retriever,
            chain_type_kwargs={"prompt": self.prompt_template},
            return_source_documents=True
        )
        
        return chain
    
    def ask(self, question: str):
        """طرح سؤال على الـ Chatbot"""
        chain = self.create_chain()
        result = chain({"query": question})
        
        return {
            "answer": result["result"],
            "sources": [doc.page_content[:100] for doc in result["source_documents"]]
        }
    
    def save_vectorstore(self, path: str = "embeddings/vectorstore"):
        """حفظ Vector Store"""
        if self.vectorstore:
            self.vectorstore.save_local(path)
    
    def load_vectorstore(self, path: str = "embeddings/vectorstore"):
        """تحميل Vector Store محفوظ"""
        self.vectorstore = FAISS.load_local(path, self.embeddings)
```

### 📄 التطبيق الرئيسي (app.py)

```python
import os
from fastapi import FastAPI, HTTPException
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel
from typing import Optional, List
import uvicorn

from utils.document_loader import KnowledgeBaseLoader
from utils.rag_chain import HRChatbotRAG

# تحميل المتغيرات البيئية
from dotenv import load_dotenv
load_dotenv()

# إنشاء تطبيق FastAPI
app = FastAPI(
    title="HR Genie Chatbot API",
    description="API للتواصل مع Chatbot نظام الموارد البشرية",
    version="1.0.0"
)

# إضافة CORS للسماح بالطلبات من Laravel
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],  # في الإنتاج، حدد domain معين
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# تهيئة الـ Chatbot
loader = KnowledgeBaseLoader()
documents = loader.load_and_split()
chatbot = HRChatbotRAG(documents)

# ====== Models ======
class ChatRequest(BaseModel):
    message: str
    user_id: Optional[str] = None
    context: Optional[str] = None

class ChatResponse(BaseModel):
    success: bool
    answer: str
    sources: Optional[List[str]] = None
    error: Optional[str] = None

class HealthResponse(BaseModel):
    status: str
    version: str

# ====== Endpoints ======
@app.get("/", response_model=HealthResponse)
async def root():
    """التحقق من حالة الـ API"""
    return HealthResponse(status="healthy", version="1.0.0")

@app.get("/health", response_model=HealthResponse)
async def health_check():
    """فحص صحة الـ API"""
    return HealthResponse(status="healthy", version="1.0.0")

@app.post("/chat", response_model=ChatResponse)
async def chat(request: ChatRequest):
    """إرسال رسالة للـ Chatbot"""
    try:
        if not request.message or len(request.message.strip()) == 0:
            raise HTTPException(status_code=400, detail="الرسالة مطلوبة")
        
        # معالجة السؤال
        result = chatbot.ask(request.message)
        
        return ChatResponse(
            success=True,
            answer=result["answer"],
            sources=result["sources"]
        )
    
    except Exception as e:
        return ChatResponse(
            success=False,
            answer="",
            error=str(e)
        )

@app.post("/chat/stream")
async def chat_stream(request: ChatRequest):
    """إرسال رسالة مع Streaming (للردود الطويلة)"""
    # يمكن إضافة streaming لاحقاً
    return await chat(request)

# ====== تشغيل السيرفر ======
if __name__ == "__main__":
    uvicorn.run(
        "app:app",
        host="0.0.0.0",
        port=7860,  # Port الافتراضي لـ Hugging Face Spaces
        reload=True
    )
```

---

## 🤗 الخطوة 3: الرفع على Hugging Face Spaces

### 1️⃣ إنشاء حساب وSpace جديد

1. اذهب إلى [huggingface.co](https://huggingface.co) وسجل حساب
2. اضغط على "New Space"
3. اختر اسم للـ Space: `hr-genie-chatbot`
4. اختر SDK: `Docker` أو `Gradio`
5. اختر Hardware: `CPU basic` (مجاني)

### 2️⃣ ملف Dockerfile (إذا اخترت Docker)

```dockerfile
FROM python:3.10-slim

WORKDIR /app

# تثبيت المتطلبات
COPY requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

# نسخ الملفات
COPY . .

# تشغيل التطبيق
EXPOSE 7860
CMD ["uvicorn", "app:app", "--host", "0.0.0.0", "--port", "7860"]
```

### 3️⃣ ملف README.md للـ Space

```markdown
---
title: HR Genie Chatbot
emoji: 🤖
colorFrom: blue
colorTo: purple
sdk: docker
pinned: false
license: mit
---

# HR Genie Chatbot API

API للتواصل مع Chatbot نظام الموارد البشرية باستخدام RAG.

## Endpoints

- `GET /` - Health check
- `POST /chat` - إرسال رسالة
```

### 4️⃣ رفع الملفات

```bash
# تثبيت Git LFS
git lfs install

# Clone الـ Space
git clone https://huggingface.co/spaces/YOUR_USERNAME/hr-genie-chatbot

# نسخ الملفات
cd hr-genie-chatbot
# انسخ جميع ملفات المشروع

# رفع الملفات
git add .
git commit -m "Initial commit"
git push
```

### 5️⃣ إضافة Secrets

في صفحة الـ Space > Settings > Repository secrets:

```
HUGGINGFACEHUB_API_TOKEN=your_hf_token_here
```

---

## 📬 الخطوة 4: اختبار الـ API على Postman

### 🔸 Health Check

```
GET https://YOUR_USERNAME-hr-genie-chatbot.hf.space/health
```

**Response:**
```json
{
    "status": "healthy",
    "version": "1.0.0"
}
```

### 🔸 إرسال رسالة

```
POST https://YOUR_USERNAME-hr-genie-chatbot.hf.space/chat

Headers:
Content-Type: application/json

Body:
{
    "message": "كم يوم إجازة سنوية أستحق؟",
    "user_id": "user_123"
}
```

**Response:**
```json
{
    "success": true,
    "answer": "كل موظف يستحق 21 يوم إجازة سنوية مدفوعة الأجر",
    "sources": [
        "الإجازات السنوية: كل موظف يستحق 21 يوم إجازة سنوية..."
    ]
}
```

### 🔸 Postman Collection

```json
{
    "info": {
        "name": "HR Genie Chatbot API",
        "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
    },
    "item": [
        {
            "name": "Health Check",
            "request": {
                "method": "GET",
                "url": "{{base_url}}/health"
            }
        },
        {
            "name": "Chat",
            "request": {
                "method": "POST",
                "url": "{{base_url}}/chat",
                "header": [
                    {
                        "key": "Content-Type",
                        "value": "application/json"
                    }
                ],
                "body": {
                    "mode": "raw",
                    "raw": "{\n    \"message\": \"كيف أطلب إجازة؟\"\n}"
                }
            }
        }
    ],
    "variable": [
        {
            "key": "base_url",
            "value": "https://YOUR_USERNAME-hr-genie-chatbot.hf.space"
        }
    ]
}
```

---

## 🔌 الخطوة 5: الربط مع Laravel

### 1️⃣ إنشاء Service للـ Chatbot

```php
<?php
// app/Services/ChatbotService.php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class ChatbotService
{
    protected string $baseUrl;
    protected int $timeout;

    public function __construct()
    {
        $this->baseUrl = config('services.chatbot.url', 'https://YOUR_USERNAME-hr-genie-chatbot.hf.space');
        $this->timeout = config('services.chatbot.timeout', 30);
    }

    /**
     * إرسال رسالة للـ Chatbot
     */
    public function sendMessage(string $message, ?string $userId = null): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->post("{$this->baseUrl}/chat", [
                    'message' => $message,
                    'user_id' => $userId ?? auth()->id(),
                ]);

            if ($response->successful()) {
                $data = $response->json();
                
                // تخزين في Cache للردود المتكررة
                $this->cacheResponse($message, $data);
                
                return [
                    'success' => true,
                    'answer' => $data['answer'] ?? 'لم أتمكن من فهم سؤالك',
                    'sources' => $data['sources'] ?? [],
                ];
            }

            Log::error('Chatbot API Error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [
                'success' => false,
                'answer' => 'عذراً، حدث خطأ في الاتصال بالمساعد الذكي',
                'error' => 'API Error: ' . $response->status(),
            ];

        } catch (\Exception $e) {
            Log::error('Chatbot Exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'answer' => 'عذراً، المساعد الذكي غير متاح حالياً',
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * التحقق من صحة الـ API
     */
    public function healthCheck(): bool
    {
        try {
            $response = Http::timeout(5)->get("{$this->baseUrl}/health");
            return $response->successful() && ($response->json()['status'] ?? '') === 'healthy';
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * تخزين الرد في Cache
     */
    protected function cacheResponse(string $message, array $response): void
    {
        $key = 'chatbot_' . md5(strtolower(trim($message)));
        Cache::put($key, $response, now()->addHours(24));
    }

    /**
     * البحث في Cache أولاً
     */
    public function getCachedResponse(string $message): ?array
    {
        $key = 'chatbot_' . md5(strtolower(trim($message)));
        return Cache::get($key);
    }
}
```

### 2️⃣ إضافة الإعدادات

```php
<?php
// config/services.php

return [
    // ... باقي الإعدادات

    'chatbot' => [
        'url' => env('CHATBOT_API_URL', 'https://YOUR_USERNAME-hr-genie-chatbot.hf.space'),
        'timeout' => env('CHATBOT_TIMEOUT', 30),
        'enabled' => env('CHATBOT_ENABLED', true),
    ],
];
```

```env
# .env
CHATBOT_API_URL=https://YOUR_USERNAME-hr-genie-chatbot.hf.space
CHATBOT_TIMEOUT=30
CHATBOT_ENABLED=true
```

### 3️⃣ إنشاء Controller

```php
<?php
// app/Http/Controllers/ChatbotController.php

namespace App\Http\Controllers;

use App\Services\ChatbotService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ChatbotController extends Controller
{
    protected ChatbotService $chatbotService;

    public function __construct(ChatbotService $chatbotService)
    {
        $this->chatbotService = $chatbotService;
    }

    /**
     * إرسال رسالة للـ Chatbot
     */
    public function chat(Request $request): JsonResponse
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        // التحقق من Cache أولاً
        $cached = $this->chatbotService->getCachedResponse($request->message);
        if ($cached) {
            return response()->json([
                'success' => true,
                'answer' => $cached['answer'],
                'sources' => $cached['sources'] ?? [],
                'cached' => true,
            ]);
        }

        $result = $this->chatbotService->sendMessage(
            $request->message,
            auth()->id()
        );

        return response()->json($result);
    }

    /**
     * التحقق من حالة الـ Chatbot
     */
    public function status(): JsonResponse
    {
        $isHealthy = $this->chatbotService->healthCheck();

        return response()->json([
            'status' => $isHealthy ? 'online' : 'offline',
            'message' => $isHealthy ? 'المساعد الذكي متاح' : 'المساعد الذكي غير متاح',
        ]);
    }
}
```

### 4️⃣ إضافة Routes

```php
<?php
// routes/web.php أو routes/api.php

use App\Http\Controllers\ChatbotController;

Route::middleware(['auth'])->prefix('chatbot')->group(function () {
    Route::post('/chat', [ChatbotController::class, 'chat'])->name('chatbot.chat');
    Route::get('/status', [ChatbotController::class, 'status'])->name('chatbot.status');
});
```

### 5️⃣ إنشاء Livewire Component

```php
<?php
// app/Livewire/Chatbot.php

namespace App\Livewire;

use App\Services\ChatbotService;
use Livewire\Component;

class Chatbot extends Component
{
    public string $message = '';
    public array $messages = [];
    public bool $isLoading = false;
    public bool $isOpen = false;

    protected ChatbotService $chatbotService;

    public function boot(ChatbotService $chatbotService)
    {
        $this->chatbotService = $chatbotService;
    }

    public function mount()
    {
        $this->messages = [
            [
                'type' => 'bot',
                'content' => 'مرحباً! أنا المساعد الذكي لنظام HR Genie. كيف يمكنني مساعدتك؟',
                'time' => now()->format('H:i'),
            ]
        ];
    }

    public function sendMessage()
    {
        if (empty(trim($this->message))) {
            return;
        }

        // إضافة رسالة المستخدم
        $this->messages[] = [
            'type' => 'user',
            'content' => $this->message,
            'time' => now()->format('H:i'),
        ];

        $userMessage = $this->message;
        $this->message = '';
        $this->isLoading = true;

        // إرسال للـ API
        $result = $this->chatbotService->sendMessage($userMessage);

        // إضافة رد البوت
        $this->messages[] = [
            'type' => 'bot',
            'content' => $result['answer'],
            'time' => now()->format('H:i'),
            'sources' => $result['sources'] ?? [],
        ];

        $this->isLoading = false;
    }

    public function toggleChat()
    {
        $this->isOpen = !$this->isOpen;
    }

    public function clearChat()
    {
        $this->messages = [
            [
                'type' => 'bot',
                'content' => 'مرحباً! أنا المساعد الذكي لنظام HR Genie. كيف يمكنني مساعدتك؟',
                'time' => now()->format('H:i'),
            ]
        ];
    }

    public function render()
    {
        return view('livewire.chatbot');
    }
}
```

### 6️⃣ إنشاء View للـ Chatbot

```blade
{{-- resources/views/livewire/chatbot.blade.php --}}

<div class="fixed bottom-4 right-4 z-50" dir="rtl">
    {{-- زر فتح الـ Chat --}}
    @if(!$isOpen)
        <button 
            wire:click="toggleChat"
            class="bg-blue-600 hover:bg-blue-700 text-white rounded-full p-4 shadow-lg transition-all duration-300 hover:scale-110"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z">
                </path>
            </svg>
        </button>
    @endif

    {{-- نافذة الـ Chat --}}
    @if($isOpen)
        <div class="bg-white rounded-lg shadow-2xl w-96 h-[500px] flex flex-col overflow-hidden border border-gray-200">
            {{-- Header --}}
            <div class="bg-blue-600 text-white p-4 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="bg-white/20 rounded-full p-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold">المساعد الذكي</h3>
                        <span class="text-xs text-blue-200">متصل الآن</span>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button wire:click="clearChat" class="hover:bg-white/20 rounded p-1" title="مسح المحادثة">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                            </path>
                        </svg>
                    </button>
                    <button wire:click="toggleChat" class="hover:bg-white/20 rounded p-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Messages --}}
            <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50" id="chat-messages">
                @foreach($messages as $msg)
                    <div class="flex {{ $msg['type'] === 'user' ? 'justify-start' : 'justify-end' }}">
                        <div class="max-w-[80%] {{ $msg['type'] === 'user' ? 'bg-blue-600 text-white' : 'bg-white border border-gray-200' }} rounded-lg p-3 shadow">
                            <p class="text-sm">{{ $msg['content'] }}</p>
                            <span class="text-xs {{ $msg['type'] === 'user' ? 'text-blue-200' : 'text-gray-400' }} mt-1 block">
                                {{ $msg['time'] }}
                            </span>
                        </div>
                    </div>
                @endforeach

                {{-- Loading indicator --}}
                @if($isLoading)
                    <div class="flex justify-end">
                        <div class="bg-white border border-gray-200 rounded-lg p-3 shadow">
                            <div class="flex gap-1">
                                <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"></div>
                                <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.1s"></div>
                                <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Input --}}
            <div class="p-4 bg-white border-t border-gray-200">
                <form wire:submit.prevent="sendMessage" class="flex gap-2">
                    <input 
                        type="text"
                        wire:model="message"
                        placeholder="اكتب سؤالك هنا..."
                        class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500"
                        @disabled($isLoading)
                    >
                    <button 
                        type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white rounded-lg px-4 py-2 transition-colors disabled:opacity-50"
                        @disabled($isLoading || empty($message))
                    >
                        <svg class="w-5 h-5 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8">
                            </path>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>

<script>
    // Auto scroll to bottom
    document.addEventListener('livewire:updated', () => {
        const container = document.getElementById('chat-messages');
        if (container) {
            container.scrollTop = container.scrollHeight;
        }
    });
</script>
```

### 7️⃣ إضافة الـ Chatbot للـ Layout

```blade
{{-- resources/views/layouts/app.blade.php --}}

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <!-- ... -->
</head>
<body>
    <!-- ... محتوى الصفحة ... -->

    {{-- Chatbot Widget --}}
    @auth
        @livewire('chatbot')
    @endauth
</body>
</html>
```

---

## 🧪 الخطوة 6: اختبار النظام الكامل

### 1️⃣ اختبار الـ API على Postman

```bash
# 1. Health Check
curl https://YOUR_USERNAME-hr-genie-chatbot.hf.space/health

# 2. إرسال رسالة
curl -X POST https://YOUR_USERNAME-hr-genie-chatbot.hf.space/chat \
  -H "Content-Type: application/json" \
  -d '{"message": "كيف أطلب إجازة؟"}'
```

### 2️⃣ اختبار Laravel

```bash
# تشغيل السيرفر
php artisan serve

# اختبار من المتصفح
# افتح http://localhost:8000 وجرب الـ Chatbot
```

### 3️⃣ Unit Tests

```php
<?php
// tests/Feature/ChatbotTest.php

namespace Tests\Feature;

use Tests\TestCase;
use App\Services\ChatbotService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ChatbotTest extends TestCase
{
    use RefreshDatabase;

    public function test_chatbot_status_endpoint()
    {
        $user = \App\Models\User::factory()->create();

        $response = $this->actingAs($user)
            ->get('/chatbot/status');

        $response->assertStatus(200);
        $response->assertJsonStructure(['status', 'message']);
    }

    public function test_chatbot_chat_endpoint()
    {
        $user = \App\Models\User::factory()->create();

        $response = $this->actingAs($user)
            ->post('/chatbot/chat', [
                'message' => 'كيف أطلب إجازة؟',
            ]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['success', 'answer']);
    }

    public function test_chatbot_requires_message()
    {
        $user = \App\Models\User::factory()->create();

        $response = $this->actingAs($user)
            ->post('/chatbot/chat', []);

        $response->assertStatus(422);
    }
}
```

---

## 📊 نصائح وتحسينات

### 🔹 تحسين الأداء

1. **استخدام Cache للردود المتكررة**
2. **Queue للردود الطويلة**
3. **تحديد Rate Limiting**

### 🔹 تحسين الـ RAG

1. **إضافة Reranking للنتائج**
2. **استخدام Hybrid Search (keyword + semantic)**
3. **تحسين Chunking للمستندات العربية**

### 🔹 الأمان

1. **إضافة API Key للحماية**
2. **Rate Limiting على Hugging Face**
3. **Sanitize المدخلات**

---

## 🔗 روابط مفيدة

- [LangChain Documentation](https://python.langchain.com/)
- [Hugging Face Spaces](https://huggingface.co/spaces)
- [FastAPI Documentation](https://fastapi.tiangolo.com/)
- [Livewire Documentation](https://livewire.laravel.com/)

---

## 📝 ملخص الخطوات

1. ✅ إنشاء مشروع Python مع RAG
2. ✅ إعداد قاعدة المعرفة
3. ✅ إنشاء FastAPI endpoints
4. ✅ رفع على Hugging Face Spaces
5. ✅ اختبار على Postman
6. ✅ إنشاء Laravel Service
7. ✅ إنشاء Livewire Component
8. ✅ ربط الـ Frontend مع الـ API

---

> 💡 **ملاحظة:** تأكد من تحديث `YOUR_USERNAME` بـ username الخاص بك على Hugging Face في جميع الروابط.
