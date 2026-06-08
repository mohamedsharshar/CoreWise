# 🤖 دليل إنشاء HR Chatbot باستخدام RAG و Python

## 📋 نظرة عامة

هذا الدليل يشرح كيفية إنشاء Chatbot ذكي لنظام HR باستخدام تقنية RAG (Retrieval Augmented Generation) مع Python، ورفعه على Hugging Face Spaces، ثم ربطه بمشروع Laravel.

---

## 🏗️ الهيكل العام للمشروع

```
hr-chatbot-rag/
├── app.py                          # التطبيق الرئيسي (FastAPI)
├── requirements.txt                # المكتبات المطلوبة
├── Dockerfile                      # للرفع على Hugging Face
├── knowledge_base/                 # قاعدة المعرفة (JSON)
│   ├── index.json                  # فهرس الملفات
│   ├── salaries_benefits.json      # الرواتب والمزايا
│   ├── training_development.json   # التدريب والتطوير
│   ├── performance_evaluation.json # تقييم الأداء
│   ├── resignation_termination.json# الاستقالة وإنهاء الخدمة
│   ├── remote_work.json            # العمل عن بعد
│   ├── workplace_conduct.json      # السلوك المهني
│   ├── health_safety.json          # الصحة والسلامة
│   ├── promotions_rewards.json     # الترقيات والمكافآت
│   ├── complaints_grievances.json  # الشكاوى والتظلمات
│   ├── documents_certificates.json # المستندات والشهادات
│   ├── company_culture.json        # ثقافة الشركة
│   └── training_data.json          # بيانات التدريب (Alpaca format)
├── embeddings/                     # ملفات الـ Embeddings
│   └── vectorstore/                # قاعدة البيانات المتجهية (FAISS)
├── utils/
│   ├── __init__.py
│   ├── json_loader.py              # تحميل ملفات JSON
│   ├── document_processor.py       # معالجة المستندات
│   └── rag_chain.py                # سلسلة RAG
└── README.md
```

---

## 📊 هيكل ملفات JSON

### 📄 هيكل ملف المعرفة (مثال: salaries_benefits.json)

```json
{
  "category": "salaries_benefits",
  "category_ar": "الرواتب والمزايا",
  "documents": [
    {
      "id": "sal_001",
      "topic": "موعد صرف الراتب",
      "content": "يتم صرف الراتب في اليوم 25 من كل شهر...",
      "keywords": ["راتب", "صرف", "موعد", "25"]
    }
  ],
  "faq": [
    {
      "id": "sal_faq_001",
      "question": "متى يتم صرف الراتب؟",
      "answer": "يُصرف الراتب في اليوم 25 من كل شهر...",
      "keywords": ["راتب", "صرف", "موعد"]
    }
  ]
}
```

### 📄 هيكل ملف الفهرس (index.json)

```json
{
    "name": "Corewise Knowledge Base",
  "version": "1.0.0",
  "language": "ar",
  "categories": [
    {
      "id": "salaries_benefits",
      "name_ar": "الرواتب والمزايا",
      "file": "salaries_benefits.json"
    }
  ],
  "total_documents": 88,
  "total_faq": 111
}
```

### 📄 هيكل ملف التدريب (training_data.json) - Alpaca Format

```json
[
  {
    "instruction": "متى يتم صرف الراتب؟",
    "input": "",
    "output": "يُصرف الراتب في اليوم 25 من كل شهر..."
  }
]
```

---

## 📦 المتطلبات (requirements.txt)

```txt
# Core
fastapi==0.109.0
uvicorn==0.27.0
python-multipart==0.0.6

# LangChain & RAG
langchain==0.2.0
langchain-community==0.2.0
langchain-huggingface==0.0.3

# Embeddings & Vector Store
sentence-transformers==2.6.0
faiss-cpu==1.8.0
chromadb==0.4.24

# Hugging Face
huggingface-hub==0.21.0
transformers==4.38.0
accelerate==0.27.0
torch==2.2.0

# Utilities
python-dotenv==1.0.1
pydantic==2.6.0

# For Gradio Interface (optional)
gradio==4.19.0
```

---

## 🔧 الخطوة 1: إنشاء محمّل JSON

### 📄 utils/json_loader.py

```python
import os
import json
from typing import List, Dict, Any
from langchain.schema import Document

class JSONKnowledgeLoader:
    """محمّل ملفات JSON لقاعدة المعرفة"""
    
    def __init__(self, knowledge_path: str = "knowledge_base"):
        self.knowledge_path = knowledge_path
        self.index = self._load_index()
    
    def _load_index(self) -> Dict:
        """تحميل ملف الفهرس"""
        index_path = os.path.join(self.knowledge_path, "index.json")
        if os.path.exists(index_path):
            with open(index_path, 'r', encoding='utf-8') as f:
                return json.load(f)
        return {"categories": []}
    
    def load_all_files(self) -> List[Dict]:
        """تحميل جميع ملفات JSON"""
        all_data = []
        
        for category in self.index.get("categories", []):
            file_path = os.path.join(self.knowledge_path, category["file"])
            if os.path.exists(file_path):
                with open(file_path, 'r', encoding='utf-8') as f:
                    data = json.load(f)
                    all_data.append(data)
        
        return all_data
    
    def load_single_file(self, filename: str) -> Dict:
        """تحميل ملف JSON واحد"""
        file_path = os.path.join(self.knowledge_path, filename)
        with open(file_path, 'r', encoding='utf-8') as f:
            return json.load(f)
    
    def convert_to_documents(self) -> List[Document]:
        """تحويل JSON إلى LangChain Documents"""
        documents = []
        all_data = self.load_all_files()
        
        for data in all_data:
            category = data.get("category", "unknown")
            category_ar = data.get("category_ar", "غير معروف")
            
            # تحويل Documents
            for doc in data.get("documents", []):
                content = f"""
                الفئة: {category_ar}
                الموضوع: {doc['topic']}
                
                {doc['content']}
                """
                
                metadata = {
                    "id": doc["id"],
                    "category": category,
                    "category_ar": category_ar,
                    "topic": doc["topic"],
                    "keywords": doc.get("keywords", []),
                    "type": "document"
                }
                
                documents.append(Document(
                    page_content=content.strip(),
                    metadata=metadata
                ))
            
            # تحويل FAQ
            for faq in data.get("faq", []):
                content = f"""
                الفئة: {category_ar}
                السؤال: {faq['question']}
                الإجابة: {faq['answer']}
                """
                
                metadata = {
                    "id": faq["id"],
                    "category": category,
                    "category_ar": category_ar,
                    "question": faq["question"],
                    "keywords": faq.get("keywords", []),
                    "type": "faq"
                }
                
                documents.append(Document(
                    page_content=content.strip(),
                    metadata=metadata
                ))
        
        return documents
    
    def get_training_data(self) -> List[Dict]:
        """تحميل بيانات التدريب"""
        training_path = os.path.join(self.knowledge_path, "training_data.json")
        if os.path.exists(training_path):
            with open(training_path, 'r', encoding='utf-8') as f:
                return json.load(f)
        return []
    
    def search_by_keywords(self, keywords: List[str]) -> List[Dict]:
        """البحث في المستندات بالكلمات المفتاحية"""
        results = []
        all_data = self.load_all_files()
        
        for data in all_data:
            for doc in data.get("documents", []) + data.get("faq", []):
                doc_keywords = set(doc.get("keywords", []))
                if doc_keywords.intersection(set(keywords)):
                    results.append(doc)
        
        return results
    
    def get_stats(self) -> Dict:
        """الحصول على إحصائيات قاعدة المعرفة"""
        total_docs = 0
        total_faq = 0
        categories = []
        
        for data in self.load_all_files():
            total_docs += len(data.get("documents", []))
            total_faq += len(data.get("faq", []))
            categories.append({
                "name": data.get("category_ar"),
                "docs": len(data.get("documents", [])),
                "faq": len(data.get("faq", []))
            })
        
        return {
            "total_documents": total_docs,
            "total_faq": total_faq,
            "total_items": total_docs + total_faq,
            "categories": categories
        }
```

---

## 🔧 الخطوة 2: معالج المستندات

### 📄 utils/document_processor.py

```python
from typing import List
from langchain.schema import Document
from langchain.text_splitter import RecursiveCharacterTextSplitter

class DocumentProcessor:
    """معالج المستندات للـ RAG"""
    
    def __init__(self, chunk_size: int = 500, chunk_overlap: int = 50):
        self.text_splitter = RecursiveCharacterTextSplitter(
            chunk_size=chunk_size,
            chunk_overlap=chunk_overlap,
            separators=["\n\n", "\n", ".", "!", "?", "،", "؟", " "],
            length_function=len
        )
    
    def split_documents(self, documents: List[Document]) -> List[Document]:
        """تقسيم المستندات إلى أجزاء صغيرة"""
        return self.text_splitter.split_documents(documents)
    
    def process_for_rag(self, documents: List[Document]) -> List[Document]:
        """معالجة المستندات للـ RAG"""
        # تقسيم المستندات الكبيرة فقط
        processed = []
        
        for doc in documents:
            if len(doc.page_content) > 500:
                # تقسيم المستند الكبير
                splits = self.text_splitter.split_text(doc.page_content)
                for i, split in enumerate(splits):
                    new_doc = Document(
                        page_content=split,
                        metadata={
                            **doc.metadata,
                            "chunk_index": i,
                            "total_chunks": len(splits)
                        }
                    )
                    processed.append(new_doc)
            else:
                processed.append(doc)
        
        return processed
    
    def deduplicate(self, documents: List[Document]) -> List[Document]:
        """إزالة المستندات المكررة"""
        seen = set()
        unique = []
        
        for doc in documents:
            content_hash = hash(doc.page_content.strip())
            if content_hash not in seen:
                seen.add(content_hash)
                unique.append(doc)
        
        return unique
    
    def enrich_metadata(self, documents: List[Document]) -> List[Document]:
        """إثراء البيانات الوصفية"""
        for doc in documents:
            # إضافة طول المحتوى
            doc.metadata["content_length"] = len(doc.page_content)
            
            # إضافة عدد الكلمات
            doc.metadata["word_count"] = len(doc.page_content.split())
            
            # تحديد اللغة (بسيط)
            if any('\u0600' <= c <= '\u06FF' for c in doc.page_content):
                doc.metadata["language"] = "ar"
            else:
                doc.metadata["language"] = "en"
        
        return documents
```

---

## 🔧 الخطوة 3: سلسلة RAG

### 📄 utils/rag_chain.py

```python
import os
from typing import List, Dict, Optional
from langchain.schema import Document
from langchain_huggingface import HuggingFaceEmbeddings
from langchain_community.vectorstores import FAISS
from langchain.chains import RetrievalQA
from langchain_community.llms import HuggingFaceHub
from langchain.prompts import PromptTemplate
from langchain.callbacks.manager import CallbackManager
from langchain.callbacks.streaming_stdout import StreamingStdOutCallbackHandler

class HRChatbotRAG:
    """نظام RAG للـ HR Chatbot"""
    
    def __init__(
        self,
        documents: Optional[List[Document]] = None,
        embedding_model: str = "sentence-transformers/paraphrase-multilingual-MiniLM-L12-v2",
        llm_model: str = "google/flan-t5-large"
    ):
        self.embedding_model = embedding_model
        self.llm_model = llm_model
        
        # تهيئة نموذج Embeddings
        print("🔄 تحميل نموذج Embeddings...")
        self.embeddings = HuggingFaceEmbeddings(
            model_name=embedding_model,
            model_kwargs={'device': 'cpu'},
            encode_kwargs={'normalize_embeddings': True}
        )
        
        # إنشاء Vector Store
        if documents:
            print(f"📚 إنشاء Vector Store من {len(documents)} مستند...")
            self.vectorstore = FAISS.from_documents(documents, self.embeddings)
        else:
            self.vectorstore = None
        
        # تهيئة LLM
        print("🤖 تحميل نموذج اللغة...")
        self.llm = HuggingFaceHub(
            repo_id=llm_model,
            huggingfacehub_api_token=os.getenv("HUGGINGFACEHUB_API_TOKEN"),
            model_kwargs={
                "temperature": 0.3,
                "max_length": 512,
                "top_p": 0.9
            }
        )
        
        # إنشاء Prompt Template
        self.prompt_template = self._create_prompt()
        
        print("✅ تم تهيئة النظام بنجاح!")
    
    def _create_prompt(self) -> PromptTemplate:
        """إنشاء قالب Prompt"""
        template = """أنت المساعد الذكي لنظام إدارة الشركات Corewise.
        مهمتك هي الإجابة على أسئلة الموظفين بدقة ووضوح.
        
        استخدم المعلومات التالية فقط للإجابة:
        
        ---
        {context}
        ---
        
        السؤال: {question}
        
        تعليمات:
        1. أجب بالعربية دائماً
        2. كن واضحاً ومختصراً
        3. إذا لم تجد المعلومة، قل "عذراً، لا أملك معلومات كافية"
        4. لا تخترع معلومات غير موجودة
        5. إذا كان السؤال عن إجراء، اذكر الخطوات بالترتيب
        
        الإجابة:"""
        
        return PromptTemplate(
            template=template,
            input_variables=["context", "question"]
        )
    
    def create_retriever(self, k: int = 5, search_type: str = "mmr"):
        """إنشاء Retriever"""
        if not self.vectorstore:
            raise ValueError("Vector store غير مهيأ!")
        
        if search_type == "mmr":
            return self.vectorstore.as_retriever(
                search_type="mmr",
                search_kwargs={
                    "k": k,
                    "fetch_k": k * 2,
                    "lambda_mult": 0.7
                }
            )
        else:
            return self.vectorstore.as_retriever(
                search_type="similarity",
                search_kwargs={"k": k}
            )
    
    def create_chain(self, k: int = 5):
        """إنشاء سلسلة RAG"""
        retriever = self.create_retriever(k=k)
        
        chain = RetrievalQA.from_chain_type(
            llm=self.llm,
            chain_type="stuff",
            retriever=retriever,
            chain_type_kwargs={
                "prompt": self.prompt_template,
                "verbose": False
            },
            return_source_documents=True
        )
        
        return chain
    
    def ask(self, question: str, k: int = 5) -> Dict:
        """طرح سؤال على الـ Chatbot"""
        try:
            chain = self.create_chain(k=k)
            result = chain.invoke({"query": question})
            
            # استخراج المصادر
            sources = []
            for doc in result.get("source_documents", []):
                sources.append({
                    "content": doc.page_content[:200] + "...",
                    "category": doc.metadata.get("category_ar", ""),
                    "topic": doc.metadata.get("topic", ""),
                    "type": doc.metadata.get("type", "")
                })
            
            return {
                "success": True,
                "answer": result["result"].strip(),
                "sources": sources,
                "question": question
            }
        
        except Exception as e:
            return {
                "success": False,
                "answer": "عذراً، حدث خطأ أثناء معالجة سؤالك.",
                "error": str(e),
                "question": question
            }
    
    def similarity_search(self, query: str, k: int = 5) -> List[Document]:
        """بحث التشابه"""
        if not self.vectorstore:
            return []
        return self.vectorstore.similarity_search(query, k=k)
    
    def save_vectorstore(self, path: str = "embeddings/vectorstore"):
        """حفظ Vector Store"""
        if self.vectorstore:
            os.makedirs(os.path.dirname(path), exist_ok=True)
            self.vectorstore.save_local(path)
            print(f"✅ تم حفظ Vector Store في: {path}")
    
    def load_vectorstore(self, path: str = "embeddings/vectorstore"):
        """تحميل Vector Store محفوظ"""
        if os.path.exists(path):
            self.vectorstore = FAISS.load_local(
                path,
                self.embeddings,
                allow_dangerous_deserialization=True
            )
            print(f"✅ تم تحميل Vector Store من: {path}")
        else:
            raise FileNotFoundError(f"Vector Store غير موجود في: {path}")
    
    def add_documents(self, documents: List[Document]):
        """إضافة مستندات جديدة"""
        if self.vectorstore:
            self.vectorstore.add_documents(documents)
        else:
            self.vectorstore = FAISS.from_documents(documents, self.embeddings)
    
    def get_relevant_context(self, question: str, k: int = 3) -> str:
        """الحصول على السياق المناسب للسؤال"""
        docs = self.similarity_search(question, k=k)
        context = "\n\n".join([doc.page_content for doc in docs])
        return context
```

---

## 🔧 الخطوة 4: التطبيق الرئيسي

### 📄 app.py

```python
import os
from fastapi import FastAPI, HTTPException, BackgroundTasks
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel
from typing import Optional, List, Dict
import uvicorn

from utils.json_loader import JSONKnowledgeLoader
from utils.document_processor import DocumentProcessor
from utils.rag_chain import HRChatbotRAG

# تحميل المتغيرات البيئية
from dotenv import load_dotenv
load_dotenv()

# ====== إعداد التطبيق ======
app = FastAPI(
    title="Corewise Chatbot API",
    description="API للتواصل مع Chatbot نظام الموارد البشرية باستخدام RAG",
    version="2.0.0",
    docs_url="/docs",
    redoc_url="/redoc"
)

# إضافة CORS
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# ====== المتغيرات العامة ======
chatbot: Optional[HRChatbotRAG] = None
knowledge_stats: Dict = {}

# ====== تهيئة النظام ======
@app.on_event("startup")
async def startup_event():
    """تهيئة الـ Chatbot عند بداية التشغيل"""
    global chatbot, knowledge_stats
    
    print("🚀 بدء تهيئة النظام...")
    
    # تحميل المعرفة
    loader = JSONKnowledgeLoader("knowledge_base")
    documents = loader.convert_to_documents()
    knowledge_stats = loader.get_stats()
    
    print(f"📚 تم تحميل {knowledge_stats['total_items']} عنصر")
    
    # معالجة المستندات
    processor = DocumentProcessor(chunk_size=500, chunk_overlap=50)
    processed_docs = processor.process_for_rag(documents)
    processed_docs = processor.enrich_metadata(processed_docs)
    
    print(f"✂️ تم تقسيم المستندات إلى {len(processed_docs)} جزء")
    
    # تحميل أو إنشاء Vector Store
    vectorstore_path = "embeddings/vectorstore"
    
    chatbot = HRChatbotRAG(documents=processed_docs)
    
    # حفظ Vector Store
    chatbot.save_vectorstore(vectorstore_path)
    
    print("✅ تم تهيئة النظام بنجاح!")

# ====== Models ======
class ChatRequest(BaseModel):
    message: str
    user_id: Optional[str] = None
    context: Optional[str] = None
    k: int = 5

class ChatResponse(BaseModel):
    success: bool
    answer: str
    sources: Optional[List[Dict]] = None
    error: Optional[str] = None

class HealthResponse(BaseModel):
    status: str
    version: str
    knowledge_stats: Optional[Dict] = None

class SearchRequest(BaseModel):
    query: str
    k: int = 5

class FeedbackRequest(BaseModel):
    question: str
    answer: str
    rating: int  # 1-5
    comment: Optional[str] = None

# ====== Endpoints ======
@app.get("/", response_model=HealthResponse)
async def root():
    """الصفحة الرئيسية"""
    return HealthResponse(
        status="healthy",
        version="2.0.0",
        knowledge_stats=knowledge_stats
    )

@app.get("/health", response_model=HealthResponse)
async def health_check():
    """فحص صحة الـ API"""
    return HealthResponse(
        status="healthy" if chatbot else "initializing",
        version="2.0.0",
        knowledge_stats=knowledge_stats
    )

@app.post("/chat", response_model=ChatResponse)
async def chat(request: ChatRequest):
    """إرسال رسالة للـ Chatbot"""
    if not chatbot:
        raise HTTPException(status_code=503, detail="النظام قيد التهيئة")
    
    if not request.message or len(request.message.strip()) == 0:
        raise HTTPException(status_code=400, detail="الرسالة مطلوبة")
    
    if len(request.message) > 1000:
        raise HTTPException(status_code=400, detail="الرسالة طويلة جداً")
    
    # معالجة السؤال
    result = chatbot.ask(request.message, k=request.k)
    
    return ChatResponse(
        success=result["success"],
        answer=result["answer"],
        sources=result.get("sources"),
        error=result.get("error")
    )

@app.post("/search")
async def search(request: SearchRequest):
    """بحث في قاعدة المعرفة"""
    if not chatbot:
        raise HTTPException(status_code=503, detail="النظام قيد التهيئة")
    
    docs = chatbot.similarity_search(request.query, k=request.k)
    
    results = []
    for doc in docs:
        results.append({
            "content": doc.page_content,
            "metadata": doc.metadata
        })
    
    return {"results": results, "count": len(results)}

@app.get("/stats")
async def get_stats():
    """إحصائيات قاعدة المعرفة"""
    return knowledge_stats

@app.post("/feedback")
async def submit_feedback(request: FeedbackRequest, background_tasks: BackgroundTasks):
    """تقديم تقييم للإجابة"""
    # حفظ التقييم في الخلفية
    background_tasks.add_task(save_feedback, request)
    return {"message": "شكراً على تقييمك!"}

async def save_feedback(feedback: FeedbackRequest):
    """حفظ التقييم"""
    import json
    from datetime import datetime
    
    feedback_data = {
        "timestamp": datetime.now().isoformat(),
        "question": feedback.question,
        "answer": feedback.answer,
        "rating": feedback.rating,
        "comment": feedback.comment
    }
    
    # حفظ في ملف
    feedback_file = "feedback_log.json"
    try:
        if os.path.exists(feedback_file):
            with open(feedback_file, 'r', encoding='utf-8') as f:
                data = json.load(f)
        else:
            data = []
        
        data.append(feedback_data)
        
        with open(feedback_file, 'w', encoding='utf-8') as f:
            json.dump(data, f, ensure_ascii=False, indent=2)
    except Exception as e:
        print(f"خطأ في حفظ التقييم: {e}")

@app.get("/categories")
async def get_categories():
    """الحصول على قائمة الفئات"""
    return {"categories": knowledge_stats.get("categories", [])}

# ====== تشغيل السيرفر ======
if __name__ == "__main__":
    uvicorn.run(
        "app:app",
        host="0.0.0.0",
        port=7860,
        reload=True
    )
```

---

## 🔧 الخطوة 5: سكريبت بناء Vector Store

### 📄 build_vectorstore.py

```python
#!/usr/bin/env python3
"""
سكريبت لبناء Vector Store من ملفات JSON
يُستخدم لتسريع عملية التشغيل بعد البناء الأول
"""

import os
import sys
from dotenv import load_dotenv

load_dotenv()

from utils.json_loader import JSONKnowledgeLoader
from utils.document_processor import DocumentProcessor
from utils.rag_chain import HRChatbotRAG

def main():
    print("=" * 50)
    print("🔨 بناء Vector Store لـ Corewise Chatbot")
    print("=" * 50)
    
    # 1. تحميل المعرفة
    print("\n📚 الخطوة 1: تحميل ملفات JSON...")
    loader = JSONKnowledgeLoader("knowledge_base")
    documents = loader.convert_to_documents()
    stats = loader.get_stats()
    
    print(f"   ✅ تم تحميل {stats['total_items']} عنصر")
    print(f"   📄 المستندات: {stats['total_documents']}")
    print(f"   ❓ الأسئلة الشائعة: {stats['total_faq']}")
    
    # 2. معالجة المستندات
    print("\n✂️ الخطوة 2: معالجة المستندات...")
    processor = DocumentProcessor(chunk_size=500, chunk_overlap=50)
    processed_docs = processor.process_for_rag(documents)
    processed_docs = processor.deduplicate(processed_docs)
    processed_docs = processor.enrich_metadata(processed_docs)
    
    print(f"   ✅ تم معالجة {len(processed_docs)} جزء")
    
    # 3. إنشاء Vector Store
    print("\n🔢 الخطوة 3: إنشاء Vector Store...")
    chatbot = HRChatbotRAG(documents=processed_docs)
    
    # 4. حفظ Vector Store
    print("\n💾 الخطوة 4: حفظ Vector Store...")
    vectorstore_path = "embeddings/vectorstore"
    chatbot.save_vectorstore(vectorstore_path)
    
    # 5. اختبار
    print("\n🧪 الخطوة 5: اختبار النظام...")
    test_questions = [
        "متى يتم صرف الراتب؟",
        "كيف أطلب إجازة؟",
        "ما هي ساعات العمل؟"
    ]
    
    for q in test_questions:
        result = chatbot.ask(q, k=3)
        print(f"\n   ❓ السؤال: {q}")
        print(f"   ✅ الإجابة: {result['answer'][:100]}...")
    
    print("\n" + "=" * 50)
    print("✅ تم بناء Vector Store بنجاح!")
    print("=" * 50)

if __name__ == "__main__":
    main()
```

---

## 🤗 الخطوة 6: الرفع على Hugging Face Spaces

### 📄 Dockerfile

```dockerfile
FROM python:3.10-slim

WORKDIR /app

# تثبيت المتطلبات
COPY requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

# نسخ الملفات
COPY . .

# بناء Vector Store
RUN python build_vectorstore.py

# تشغيل التطبيق
EXPOSE 7860
CMD ["uvicorn", "app:app", "--host", "0.0.0.0", "--port", "7860"]
```

### 📄 README.md للـ Space

```markdown
---
title: Corewise Chatbot
emoji: 🤖
colorFrom: blue
colorTo: purple
sdk: docker
pinned: false
license: mit
app_port: 7860
---

# Corewise Chatbot API

API للتواصل مع Chatbot نظام الموارد البشرية باستخدام RAG.

## 📊 الإحصائيات
- 88 مستند
- 111 سؤال وجواب
- 11 فئة

## 🔗 Endpoints

| Method | Endpoint | الوصف |
|--------|----------|-------|
| GET | `/` | Health check |
| GET | `/health` | حالة النظام |
| POST | `/chat` | إرسال رسالة |
| POST | `/search` | بحث في المعرفة |
| GET | `/stats` | الإحصائيات |
| GET | `/categories` | قائمة الفئات |

## 📤 مثال على الاستخدام

\`\`\`bash
curl -X POST "https://YOUR_SPACE.hf.space/chat" \
  -H "Content-Type: application/json" \
  -d '{"message": "متى يتم صرف الراتب؟"}'
\`\`\`
```

### خطوات الرفع:

```bash
# 1. تثبيت Git LFS
git lfs install

# 2. Clone الـ Space
git clone https://huggingface.co/spaces/YOUR_USERNAME/hr-genie-chatbot

# 3. نسخ الملفات
cd hr-genie-chatbot
cp -r /path/to/project/* .

# 4. إضافة الملفات
git add .
git commit -m "Initial commit with RAG chatbot"

# 5. رفع
git push

# 6. إضافة Secret
# من Settings > Repository secrets:
# HUGGINGFACEHUB_API_TOKEN=your_token_here
```

---

## 📬 الخطوة 7: اختبار الـ API

### 🔸 Postman Collection

```json
{
    "info": {
        "name": "Corewise Chatbot API v2",
        "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
    },
    "variable": [
        {"key": "base_url", "value": "https://YOUR_USERNAME-hr-genie-chatbot.hf.space"}
    ],
    "item": [
        {
            "name": "Health Check",
            "request": {
                "method": "GET",
                "url": "{{base_url}}/health"
            }
        },
        {
            "name": "Chat - سؤال عن الراتب",
            "request": {
                "method": "POST",
                "url": "{{base_url}}/chat",
                "header": [{"key": "Content-Type", "value": "application/json"}],
                "body": {
                    "mode": "raw",
                    "raw": "{\"message\": \"متى يتم صرف الراتب؟\", \"k\": 5}"
                }
            }
        },
        {
            "name": "Chat - سؤال عن الإجازات",
            "request": {
                "method": "POST",
                "url": "{{base_url}}/chat",
                "header": [{"key": "Content-Type", "value": "application/json"}],
                "body": {
                    "mode": "raw",
                    "raw": "{\"message\": \"كم يوم إجازة سنوية أستحق؟\"}"
                }
            }
        },
        {
            "name": "Search",
            "request": {
                "method": "POST",
                "url": "{{base_url}}/search",
                "header": [{"key": "Content-Type", "value": "application/json"}],
                "body": {
                    "mode": "raw",
                    "raw": "{\"query\": \"التأمين الطبي\", \"k\": 3}"
                }
            }
        },
        {
            "name": "Get Stats",
            "request": {
                "method": "GET",
                "url": "{{base_url}}/stats"
            }
        },
        {
            "name": "Get Categories",
            "request": {
                "method": "GET",
                "url": "{{base_url}}/categories"
            }
        },
        {
            "name": "Submit Feedback",
            "request": {
                "method": "POST",
                "url": "{{base_url}}/feedback",
                "header": [{"key": "Content-Type", "value": "application/json"}],
                "body": {
                    "mode": "raw",
                    "raw": "{\"question\": \"متى يتم صرف الراتب؟\", \"answer\": \"يوم 25\", \"rating\": 5}"
                }
            }
        }
    ]
}
```

### 🔸 أمثلة cURL

```bash
# Health Check
curl https://YOUR_SPACE.hf.space/health

# Chat
curl -X POST https://YOUR_SPACE.hf.space/chat \
  -H "Content-Type: application/json" \
  -d '{"message": "كيف أطلب إجازة؟"}'

# Search
curl -X POST https://YOUR_SPACE.hf.space/search \
  -H "Content-Type: application/json" \
  -d '{"query": "ترقية", "k": 3}'

# Stats
curl https://YOUR_SPACE.hf.space/stats
```

---

## 🔌 الخطوة 8: الربط مع Laravel

### 📄 app/Services/ChatbotService.php

```php
<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class ChatbotService
{
    protected string $baseUrl;
    protected int $timeout;
    protected bool $enabled;

    public function __construct()
    {
        $this->baseUrl = config('services.chatbot.url', 'https://YOUR_SPACE.hf.space');
        $this->timeout = config('services.chatbot.timeout', 30);
        $this->enabled = config('services.chatbot.enabled', true);
    }

    /**
     * إرسال رسالة للـ Chatbot
     */
    public function sendMessage(string $message, ?string $userId = null, int $k = 5): array
    {
        if (!$this->enabled) {
            return $this->fallbackResponse();
        }

        // التحقق من Cache
        $cacheKey = 'chatbot_' . md5(strtolower(trim($message)));
        if ($cached = Cache::get($cacheKey)) {
            return array_merge($cached, ['cached' => true]);
        }

        try {
            $response = Http::timeout($this->timeout)
                ->post("{$this->baseUrl}/chat", [
                    'message' => $message,
                    'user_id' => $userId ?? auth()->id(),
                    'k' => $k,
                ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if ($data['success']) {
                    // تخزين في Cache
                    Cache::put($cacheKey, $data, now()->addHours(24));
                }
                
                return [
                    'success' => $data['success'] ?? false,
                    'answer' => $data['answer'] ?? 'لم أتمكن من فهم سؤالك',
                    'sources' => $data['sources'] ?? [],
                    'cached' => false,
                ];
            }

            Log::error('Chatbot API Error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return $this->errorResponse('API Error: ' . $response->status());

        } catch (\Exception $e) {
            Log::error('Chatbot Exception', [
                'message' => $e->getMessage(),
            ]);

            return $this->errorResponse($e->getMessage());
        }
    }

    /**
     * البحث في قاعدة المعرفة
     */
    public function search(string $query, int $k = 5): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->post("{$this->baseUrl}/search", [
                    'query' => $query,
                    'k' => $k,
                ]);

            if ($response->successful()) {
                return $response->json();
            }

            return ['results' => [], 'count' => 0];

        } catch (\Exception $e) {
            Log::error('Chatbot Search Error', ['message' => $e->getMessage()]);
            return ['results' => [], 'count' => 0, 'error' => $e->getMessage()];
        }
    }

    /**
     * الحصول على الإحصائيات
     */
    public function getStats(): array
    {
        return Cache::remember('chatbot_stats', now()->addHours(6), function () {
            try {
                $response = Http::timeout(10)->get("{$this->baseUrl}/stats");
                return $response->successful() ? $response->json() : [];
            } catch (\Exception $e) {
                return [];
            }
        });
    }

    /**
     * الحصول على الفئات
     */
    public function getCategories(): array
    {
        return Cache::remember('chatbot_categories', now()->addHours(6), function () {
            try {
                $response = Http::timeout(10)->get("{$this->baseUrl}/categories");
                return $response->successful() ? $response->json()['categories'] ?? [] : [];
            } catch (\Exception $e) {
                return [];
            }
        });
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
     * إرسال تقييم
     */
    public function submitFeedback(string $question, string $answer, int $rating, ?string $comment = null): bool
    {
        try {
            $response = Http::timeout(10)
                ->post("{$this->baseUrl}/feedback", [
                    'question' => $question,
                    'answer' => $answer,
                    'rating' => $rating,
                    'comment' => $comment,
                ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Chatbot Feedback Error', ['message' => $e->getMessage()]);
            return false;
        }
    }

    protected function fallbackResponse(): array
    {
        return [
            'success' => false,
            'answer' => 'المساعد الذكي غير متاح حالياً. يرجى المحاولة لاحقاً.',
            'sources' => [],
            'error' => 'Service disabled',
        ];
    }

    protected function errorResponse(string $error): array
    {
        return [
            'success' => false,
            'answer' => 'عذراً، حدث خطأ في الاتصال بالمساعد الذكي.',
            'sources' => [],
            'error' => $error,
        ];
    }
}
```

### 📄 config/services.php

```php
<?php

return [
    // ... باقي الإعدادات

    'chatbot' => [
        'url' => env('CHATBOT_API_URL', 'https://YOUR_SPACE.hf.space'),
        'timeout' => env('CHATBOT_TIMEOUT', 30),
        'enabled' => env('CHATBOT_ENABLED', true),
    ],
];
```

### 📄 .env

```env
CHATBOT_API_URL=https://YOUR_USERNAME-hr-genie-chatbot.hf.space
CHATBOT_TIMEOUT=30
CHATBOT_ENABLED=true
```

### 📄 app/Http/Controllers/ChatbotController.php

```php
<?php

namespace App\Http\Controllers;

use App\Services\ChatbotService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ChatbotController extends Controller
{
    public function __construct(
        protected ChatbotService $chatbotService
    ) {}

    /**
     * إرسال رسالة للـ Chatbot
     */
    public function chat(Request $request): JsonResponse
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'k' => 'integer|min:1|max:10',
        ]);

        $result = $this->chatbotService->sendMessage(
            $request->message,
            auth()->id(),
            $request->input('k', 5)
        );

        return response()->json($result);
    }

    /**
     * البحث في قاعدة المعرفة
     */
    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'query' => 'required|string|max:500',
            'k' => 'integer|min:1|max:20',
        ]);

        $result = $this->chatbotService->search(
            $request->query,
            $request->input('k', 5)
        );

        return response()->json($result);
    }

    /**
     * التحقق من حالة الـ Chatbot
     */
    public function status(): JsonResponse
    {
        $isHealthy = $this->chatbotService->healthCheck();
        $stats = $this->chatbotService->getStats();

        return response()->json([
            'status' => $isHealthy ? 'online' : 'offline',
            'message' => $isHealthy ? 'المساعد الذكي متاح' : 'المساعد الذكي غير متاح',
            'stats' => $stats,
        ]);
    }

    /**
     * الحصول على الفئات
     */
    public function categories(): JsonResponse
    {
        return response()->json([
            'categories' => $this->chatbotService->getCategories()
        ]);
    }

    /**
     * إرسال تقييم
     */
    public function feedback(Request $request): JsonResponse
    {
        $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        $success = $this->chatbotService->submitFeedback(
            $request->question,
            $request->answer,
            $request->rating,
            $request->comment
        );

        return response()->json([
            'success' => $success,
            'message' => $success ? 'شكراً على تقييمك!' : 'حدث خطأ'
        ]);
    }
}
```

### 📄 routes/web.php

```php
<?php

use App\Http\Controllers\ChatbotController;

Route::middleware(['auth'])->prefix('chatbot')->group(function () {
    Route::post('/chat', [ChatbotController::class, 'chat'])->name('chatbot.chat');
    Route::post('/search', [ChatbotController::class, 'search'])->name('chatbot.search');
    Route::get('/status', [ChatbotController::class, 'status'])->name('chatbot.status');
    Route::get('/categories', [ChatbotController::class, 'categories'])->name('chatbot.categories');
    Route::post('/feedback', [ChatbotController::class, 'feedback'])->name('chatbot.feedback');
});
```

---

## 🎨 الخطوة 9: Livewire Component

### 📄 app/Livewire/Chatbot.php

```php
<?php

namespace App\Livewire;

use App\Services\ChatbotService;
use Livewire\Component;

class Chatbot extends Component
{
    public string $message = '';
    public array $messages = [];
    public bool $isLoading = false;
    public bool $isOpen = false;
    public ?array $stats = null;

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
                'content' => 'مرحباً! أنا المساعد الذكي لنظام Corewise. كيف يمكنني مساعدتك؟',
                'time' => now()->format('H:i'),
                'sources' => [],
            ]
        ];
        
        $this->stats = $this->chatbotService->getStats();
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
            'success' => $result['success'],
            'cached' => $result['cached'] ?? false,
        ];

        $this->isLoading = false;
        
        // Scroll to bottom
        $this->dispatch('scroll-to-bottom');
    }

    public function submitFeedback(int $messageIndex, int $rating)
    {
        $message = $this->messages[$messageIndex] ?? null;
        
        if ($message && $message['type'] === 'bot') {
            // البحث عن سؤال المستخدم السابق
            $userMessage = $this->messages[$messageIndex - 1]['content'] ?? '';
            
            $this->chatbotService->submitFeedback(
                $userMessage,
                $message['content'],
                $rating
            );
            
            $this->messages[$messageIndex]['rated'] = $rating;
        }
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
                'content' => 'مرحباً! أنا المساعد الذكي لنظام Corewise. كيف يمكنني مساعدتك؟',
                'time' => now()->format('H:i'),
                'sources' => [],
            ]
        ];
    }

    public function render()
    {
        return view('livewire.chatbot');
    }
}
```

### 📄 resources/views/livewire/chatbot.blade.php

```blade
<div class="fixed bottom-4 right-4 z-50" dir="rtl">
    {{-- زر فتح الـ Chat --}}
    @if(!$isOpen)
        <button 
            wire:click="toggleChat"
            class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white rounded-full p-4 shadow-lg transition-all duration-300 hover:scale-110 animate-pulse"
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
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-96 h-[550px] flex flex-col overflow-hidden border border-gray-200 dark:border-gray-700">
            {{-- Header --}}
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white p-4 flex justify-between items-center">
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
                        <span class="text-xs text-blue-200 flex items-center gap-1">
                            <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                            متصل الآن
                        </span>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button wire:click="clearChat" class="hover:bg-white/20 rounded-full p-2 transition" title="مسح المحادثة">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                            </path>
                        </svg>
                    </button>
                    <button wire:click="toggleChat" class="hover:bg-white/20 rounded-full p-2 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Messages --}}
            <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50 dark:bg-gray-900" id="chat-messages">
                @foreach($messages as $index => $msg)
                    <div class="flex {{ $msg['type'] === 'user' ? 'justify-start' : 'justify-end' }} animate-fade-in">
                        <div class="max-w-[85%] {{ $msg['type'] === 'user' 
                            ? 'bg-blue-600 text-white rounded-tr-none' 
                            : 'bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-tl-none' 
                        }} rounded-2xl p-3 shadow-md">
                            
                            {{-- محتوى الرسالة --}}
                            <p class="text-sm leading-relaxed {{ $msg['type'] === 'user' ? '' : 'text-gray-800 dark:text-gray-200' }}">
                                {{ $msg['content'] }}
                            </p>
                            
                            {{-- المصادر --}}
                            @if($msg['type'] === 'bot' && !empty($msg['sources']))
                                <div class="mt-2 pt-2 border-t {{ $msg['type'] === 'user' ? 'border-blue-500' : 'border-gray-200 dark:border-gray-600' }}">
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">📚 المصادر:</p>
                                    @foreach(array_slice($msg['sources'], 0, 2) as $source)
                                        <p class="text-xs text-gray-400 dark:text-gray-500 truncate">
                                            • {{ $source['category'] ?? '' }}: {{ $source['topic'] ?? '' }}
                                        </p>
                                    @endforeach
                                </div>
                            @endif
                            
                            {{-- الوقت والتقييم --}}
                            <div class="flex items-center justify-between mt-2">
                                <span class="text-xs {{ $msg['type'] === 'user' ? 'text-blue-200' : 'text-gray-400' }}">
                                    {{ $msg['time'] }}
                                    @if($msg['cached'] ?? false)
                                        <span class="mr-1">⚡</span>
                                    @endif
                                </span>
                                
                                @if($msg['type'] === 'bot' && $index > 0 && !isset($msg['rated']))
                                    <div class="flex gap-1">
                                        <button wire:click="submitFeedback({{ $index }}, 5)" class="text-gray-400 hover:text-green-500 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path>
                                            </svg>
                                        </button>
                                        <button wire:click="submitFeedback({{ $index }}, 1)" class="text-gray-400 hover:text-red-500 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14H5.236a2 2 0 01-1.789-2.894l3.5-7A2 2 0 018.736 3h4.018a2 2 0 01.485.06l3.76.94m-7 10v5a2 2 0 002 2h.096c.5 0 .905-.405.905-.904 0-.715.211-1.413.608-2.008L17 13V4m-7 10h2m5-10h2a2 2 0 012 2v6a2 2 0 01-2 2h-2.5"></path>
                                            </svg>
                                        </button>
                                    </div>
                                @elseif(isset($msg['rated']))
                                    <span class="text-xs {{ $msg['rated'] >= 4 ? 'text-green-500' : 'text-red-500' }}">
                                        {{ $msg['rated'] >= 4 ? '✓ مفيد' : '✗ غير مفيد' }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach

                {{-- Loading indicator --}}
                @if($isLoading)
                    <div class="flex justify-end animate-fade-in">
                        <div class="bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-2xl rounded-tl-none p-4 shadow-md">
                            <div class="flex gap-1.5">
                                <div class="w-2.5 h-2.5 bg-blue-500 rounded-full animate-bounce"></div>
                                <div class="w-2.5 h-2.5 bg-blue-500 rounded-full animate-bounce" style="animation-delay: 0.1s"></div>
                                <div class="w-2.5 h-2.5 bg-blue-500 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Suggestions --}}
            <div class="px-4 py-2 bg-gray-50 dark:bg-gray-900 border-t border-gray-200 dark:border-gray-700">
                <div class="flex gap-2 overflow-x-auto pb-2">
                    @foreach(['كيف أطلب إجازة؟', 'ما هو راتبي؟', 'ساعات العمل'] as $suggestion)
                        <button 
                            wire:click="$set('message', '{{ $suggestion }}')"
                            class="text-xs bg-white dark:bg-gray-700 text-gray-600 dark:text-gray-300 px-3 py-1.5 rounded-full border border-gray-200 dark:border-gray-600 hover:bg-blue-50 dark:hover:bg-gray-600 transition whitespace-nowrap"
                        >
                            {{ $suggestion }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Input --}}
            <div class="p-4 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                <form wire:submit.prevent="sendMessage" class="flex gap-2">
                    <input 
                        type="text"
                        wire:model="message"
                        placeholder="اكتب سؤالك هنا..."
                        class="flex-1 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-xl px-4 py-2.5 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 dark:focus:ring-blue-800 transition"
                        @disabled($isLoading)
                    >
                    <button 
                        type="submit"
                        class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white rounded-xl px-4 py-2.5 transition-all disabled:opacity-50 disabled:cursor-not-allowed"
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

@push('scripts')
<script>
    document.addEventListener('livewire:initialized', () => {
        Livewire.on('scroll-to-bottom', () => {
            const container = document.getElementById('chat-messages');
            if (container) {
                setTimeout(() => {
                    container.scrollTop = container.scrollHeight;
                }, 100);
            }
        });
    });
</script>
@endpush

@push('styles')
<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fade-in 0.3s ease-out;
    }
</style>
@endpush
```

---

## 🔄 الخطوة 10: استخدام training_data.json للتدريب (Fine-tuning)

### سكريبت التدريب مع Hugging Face

```python
#!/usr/bin/env python3
"""
سكريبت لتدريب نموذج مخصص باستخدام training_data.json
"""

import json
from datasets import Dataset
from transformers import (
    AutoModelForCausalLM,
    AutoTokenizer,
    TrainingArguments,
    Trainer,
    DataCollatorForLanguageModeling
)
from peft import LoraConfig, get_peft_model
import torch

def load_training_data(path: str = "knowledge_base/training_data.json"):
    """تحميل بيانات التدريب"""
    with open(path, 'r', encoding='utf-8') as f:
        data = json.load(f)
    return data

def format_prompt(item):
    """تنسيق Prompt للتدريب"""
    return f"""### تعليمات:
{item['instruction']}

### السياق:
{item['input']}

### الإجابة:
{item['output']}"""

def main():
    # 1. تحميل البيانات
    print("📚 تحميل بيانات التدريب...")
    training_data = load_training_data()
    
    # 2. تنسيق البيانات
    formatted_data = [{"text": format_prompt(item)} for item in training_data]
    dataset = Dataset.from_list(formatted_data)
    
    print(f"✅ تم تحميل {len(dataset)} مثال للتدريب")
    
    # 3. تحميل النموذج الأساسي
    model_name = "aubmindlab/aragpt2-base"  # نموذج عربي
    
    print(f"🤖 تحميل النموذج: {model_name}")
    tokenizer = AutoTokenizer.from_pretrained(model_name)
    model = AutoModelForCausalLM.from_pretrained(
        model_name,
        torch_dtype=torch.float16,
        device_map="auto"
    )
    
    # 4. إعداد LoRA
    lora_config = LoraConfig(
        r=16,
        lora_alpha=32,
        target_modules=["q_proj", "v_proj"],
        lora_dropout=0.05,
        bias="none",
        task_type="CAUSAL_LM"
    )
    
    model = get_peft_model(model, lora_config)
    
    # 5. Tokenization
    def tokenize(examples):
        return tokenizer(
            examples["text"],
            truncation=True,
            max_length=512,
            padding="max_length"
        )
    
    tokenized_dataset = dataset.map(tokenize, batched=True)
    
    # 6. إعداد التدريب
    training_args = TrainingArguments(
        output_dir="./hr-genie-model",
        num_train_epochs=3,
        per_device_train_batch_size=4,
        gradient_accumulation_steps=4,
        warmup_steps=100,
        learning_rate=2e-4,
        fp16=True,
        logging_steps=10,
        save_strategy="epoch",
        evaluation_strategy="no"
    )
    
    # 7. التدريب
    trainer = Trainer(
        model=model,
        args=training_args,
        train_dataset=tokenized_dataset,
        data_collator=DataCollatorForLanguageModeling(
            tokenizer=tokenizer,
            mlm=False
        )
    )
    
    print("🚀 بدء التدريب...")
    trainer.train()
    
    # 8. حفظ النموذج
    model.save_pretrained("./hr-genie-model-final")
    tokenizer.save_pretrained("./hr-genie-model-final")
    
    print("✅ تم حفظ النموذج المدرب!")

if __name__ == "__main__":
    main()
```

---

## 📊 ملخص الملفات

| الملف | الوصف | العدد |
|-------|-------|-------|
| `salaries_benefits.json` | الرواتب والمزايا | 9 docs + 10 FAQ |
| `training_development.json` | التدريب والتطوير | 9 docs + 10 FAQ |
| `performance_evaluation.json` | تقييم الأداء | 7 docs + 10 FAQ |
| `resignation_termination.json` | الاستقالة | 8 docs + 11 FAQ |
| `remote_work.json` | العمل عن بعد | 7 docs + 10 FAQ |
| `workplace_conduct.json` | السلوك المهني | 8 docs + 10 FAQ |
| `health_safety.json` | الصحة والسلامة | 8 docs + 10 FAQ |
| `promotions_rewards.json` | الترقيات | 8 docs + 10 FAQ |
| `complaints_grievances.json` | الشكاوى | 8 docs + 10 FAQ |
| `documents_certificates.json` | المستندات | 8 docs + 10 FAQ |
| `company_culture.json` | ثقافة الشركة | 8 docs + 10 FAQ |
| **المجموع** | | **88 docs + 111 FAQ = 199** |

---

## 🔗 روابط مفيدة

- [LangChain Documentation](https://python.langchain.com/)
- [Hugging Face Spaces](https://huggingface.co/spaces)
- [FastAPI Documentation](https://fastapi.tiangolo.com/)
- [FAISS Documentation](https://faiss.ai/)
- [Livewire Documentation](https://livewire.laravel.com/)

---

## ✅ قائمة التحقق للنشر

- [ ] إنشاء ملفات JSON للمعرفة
- [ ] إنشاء مشروع Python مع RAG
- [ ] اختبار محلي باستخدام `python app.py`
- [ ] إنشاء Hugging Face Space
- [ ] رفع الملفات وإضافة الـ Secrets
- [ ] اختبار الـ API على Postman
- [ ] إنشاء Laravel Service
- [ ] إنشاء Livewire Component
- [ ] اختبار التكامل الكامل
- [ ] نشر على Production

---

> 💡 **ملاحظة:** تأكد من تحديث `YOUR_USERNAME` و `YOUR_SPACE` بالقيم الصحيحة في جميع الروابط.
