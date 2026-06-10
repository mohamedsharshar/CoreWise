import io
import os
import re
import time
from typing import List, Optional

import faiss
import numpy as np
import pandas as pd
import requests
from datasets import load_dataset
from fastapi import FastAPI, File, HTTPException, UploadFile
from pydantic import BaseModel, Field
from rank_bm25 import BM25Okapi
from sentence_transformers import SentenceTransformer

# ─────────────────────────── Config ───────────────────────────
MODEL_NAME = os.getenv("OPENROUTER_MODEL", "deepseek/deepseek-chat-v3-0324")
OPENROUTER_API_KEY = os.getenv("OPENROUTER_API_KEY", "").strip()

KNOWLEDGE_URL = os.getenv(
    "KNOWLEDGE_URL",
    "https://huggingface.co/datasets/sharshar1/arabic-hr-rag-dataset/resolve/main/knowledge_chunks.jsonl",
)
FAQ_URL = os.getenv(
    "FAQ_URL",
    "https://huggingface.co/datasets/sharshar1/arabic-hr-rag-dataset/resolve/main/faq_pairs.jsonl",
)

app = FastAPI(title="HR Genie RAG API", version="2.0.0")

# Minimum cosine-similarity score for RAG context to be considered relevant.
# Queries whose top retrieved chunk scores below this are treated as out-of-scope.
MIN_VECTOR_SCORE: float = float(os.getenv("MIN_VECTOR_SCORE", "0.28"))

# ─────────────────────────── Schemas ───────────────────────────
class ChatRequest(BaseModel):
    message: str = Field(..., min_length=1, max_length=10000)
    session_id: Optional[str] = None
    user_id: Optional[int] = None


class SourceItem(BaseModel):
    title: str
    source_file: str
    page: Optional[int] = None
    score: float


class ChatResponse(BaseModel):
    answer: str
    mode: str
    sources: List[SourceItem]
    latency_ms: int


class UploadResponse(BaseModel):
    filename: str
    chunks_added: int
    summary: str


# ─────────────────────────── Global state ───────────────────────────
search_df: Optional[pd.DataFrame] = None
embedding_model: Optional[SentenceTransformer] = None
faiss_index = None
bm25 = None


# ─────────────────────────── Arabic helpers ───────────────────────────
def normalize_ar(text: str) -> str:
    text = str(text)
    text = re.sub(r"[\u064B-\u0652\u0670\u0640]", "", text)
    text = re.sub(r"[أإآٱ]", "ا", text)
    text = text.replace("ى", "ي").replace("ة", "ه")
    text = re.sub(r"\s+", " ", text).strip()
    return text


def simple_ar_tokenize(text: str) -> List[str]:
    text = normalize_ar(text)
    text = re.sub(r"[^\w\s]", " ", text)
    return text.split()


def detect_response_style(query: str) -> str:
    text = str(query).strip()
    arabic_chars = len(re.findall(r"[\u0600-\u06FF]", text))
    latin_chars = len(re.findall(r"[A-Za-z]", text))

    if latin_chars > arabic_chars and latin_chars > 0:
        return "english"

    if arabic_chars > 0:
        egyptian_markers = ["ازاي", "عاوز", "عايز", "ليه", "عامل", "ازيك", "دلوقتي", "ممكن"]
        if any(m in text.lower() for m in egyptian_markers):
            return "egyptian_ar"
        return "fusha_ar"

    return "english"


def style_instruction(style: str) -> str:
    if style == "english":
        return "Answer in clear natural English."
    if style == "egyptian_ar":
        return "أجب باللهجة المصرية بشكل طبيعي وواضح، وبأسلوب شات بوت ودود."
    return "أجب بالعربية الفصحى بشكل واضح ومهذب."


def source_label_for_style(style: str) -> str:
    return "Source" if style == "english" else "المصدر"


# ─────────────────────────── Greeting detection ───────────────────────────
_GREETING_TOKENS = {
    # Arabic
    "اهل", "اهلا", "اهلاً", "أهلا", "أهلاً",
    "مرحب", "مرحبا", "مرحباً",
    "هاي", "هلو", "هلا",
    "سلام", "السلام",
    "صباح", "مساء",
    "ازيك", "عامل", "كيفك",
    "اخبار", "الاخبار", "ايه", "اي", "شالاخبار", "شخبارك",
    # English
    "hi", "hello", "hey", "howdy", "greetings",
}

def is_greeting(text: str) -> bool:
    """Return True when the message is a short social greeting with no HR question."""
    text = text.strip()
    # Never treat long messages as pure greetings
    if len(text.split()) > 7:
        return False
    norm = normalize_ar(text.lower())
    tokens = set(re.sub(r"[^\w\s]", " ", norm).split())
    return bool(tokens & _GREETING_TOKENS)


def sanitize_model_output(text: str) -> str:
    text = str(text or "")
    text = re.sub(r"[\u4e00-\u9fff]+", " ", text)
    text = re.sub(r"\n{3,}", "\n\n", text)
    return re.sub(r"[ \t]{2,}", " ", text).strip()


# ─────────────────────────── Source formatting ───────────────────────────
def format_source_display(source_file: str, page: Optional[int] = None) -> str:
    """
    Convert raw source_file value into a human-readable label.
    Examples:
      'hr_policy_2024.pdf'  + page=3  → 'hr_policy_2024.pdf (صفحة 3)'
      'knowledge_chunks.jsonl'         → 'قاعدة المعرفة HR'
      'faq_pairs.jsonl'                → 'الأسئلة الشائعة HR'
      'uploaded_cv.pdf'               → 'uploaded_cv.pdf'
    """
    if not source_file or source_file in ("", "nan", "None"):
        return "قاعدة المعرفة"

    name = str(source_file).strip()

    # Map known internal dataset files to friendly names
    friendly_map = {
        # Dataset files
        "knowledge_chunks.jsonl":        "قاعدة المعرفة HR",
        "faq_pairs.jsonl":               "الأسئلة الشائعة HR",
        "knowledge_chunks":              "قاعدة المعرفة HR",
        "faq_pairs":                     "الأسئلة الشائعة HR",
        # Common HR policy files
        "resignation_termination.json":  "سياسة الاستقالة والإنهاء",
        "resignation_termination.jsonl": "سياسة الاستقالة والإنهاء",
        "resignation_termination":       "سياسة الاستقالة والإنهاء",
        "leave_policy.json":             "سياسة الإجازات",
        "leave_policy.jsonl":            "سياسة الإجازات",
        "leave_policy":                  "سياسة الإجازات",
        "salary_policy.json":            "سياسة الرواتب",
        "salary_policy.jsonl":           "سياسة الرواتب",
        "salary_policy":                 "سياسة الرواتب",
        "hr_policy.json":                "السياسة العامة HR",
        "hr_policy.jsonl":               "السياسة العامة HR",
        "hr_policy":                     "السياسة العامة HR",
        "attendance_policy.json":        "سياسة الحضور والانصراف",
        "attendance_policy.jsonl":       "سياسة الحضور والانصراف",
        "attendance_policy":             "سياسة الحضور والانصراف",
        "benefits_policy.json":          "سياسة المزايا والمكافآت",
        "benefits_policy.jsonl":         "سياسة المزايا والمكافآت",
        "benefits_policy":               "سياسة المزايا والمكافآت",
        "recruitment_policy.json":       "سياسة التوظيف",
        "recruitment_policy.jsonl":      "سياسة التوظيف",
        "recruitment_policy":            "سياسة التوظيف",
        "performance_policy.json":       "سياسة تقييم الأداء",
        "performance_policy.jsonl":      "سياسة تقييم الأداء",
        "performance_policy":            "سياسة تقييم الأداء",
    }

    # Also check without extension for any file not in the explicit map
    name_no_ext = re.sub(r"\.(json|jsonl|pdf|csv|xlsx)$", "", name, flags=re.IGNORECASE)
    if name in friendly_map:
        return friendly_map[name]
    if name_no_ext in friendly_map:
        return friendly_map[name_no_ext]

    # Convert snake_case filenames to readable Arabic-friendly label
    # e.g.  "some_policy_2024.json" → "Some Policy 2024"
    name = os.path.basename(name)
    readable = re.sub(r"\.(json|jsonl|pdf|csv|xlsx)$", "", name, flags=re.IGNORECASE)
    readable = readable.replace("_", " ").replace("-", " ").strip()

    # Append page number if present
    if page and page > 0:
        return f"{readable} (صفحة {page})"

    return readable


# ─────────────────────────── OpenRouter ───────────────────────────
def openrouter_chat(
    messages: List[dict],
    temperature: float = 0.2,
    max_tokens: int = 300,
) -> str:
    if not OPENROUTER_API_KEY:
        raise RuntimeError("OPENROUTER_API_KEY is missing.")

    headers = {
        "Authorization": f"Bearer {OPENROUTER_API_KEY}",
        "Content-Type": "application/json",
    }
    payload = {
        "model": MODEL_NAME,
        "messages": messages,
        "temperature": temperature,
        "max_tokens": max_tokens,
    }
    response = requests.post(
        "https://openrouter.ai/api/v1/chat/completions",
        headers=headers,
        json=payload,
        timeout=60,
    )
    response.raise_for_status()
    return sanitize_model_output(response.json()["choices"][0]["message"]["content"])


# ─────────────────────────── Data loading ───────────────────────────
def _safe_col(df: pd.DataFrame, *candidates: str, default: str = "") -> pd.Series:
    """Return first existing column from candidates, or a constant default series."""
    for col in candidates:
        if col in df.columns:
            return df[col].fillna(default)
    return pd.Series([default] * len(df), index=df.index)


def load_data() -> pd.DataFrame:
    knowledge_ds = load_dataset("json", data_files=KNOWLEDGE_URL)["train"]
    faq_ds = load_dataset("json", data_files=FAQ_URL)["train"]

    knowledge_df = pd.DataFrame(knowledge_ds)
    faq_df = pd.DataFrame(faq_ds)

    # ── Knowledge chunks ──────────────────────────────────────────
    k = knowledge_df.copy()
    k["search_text"] = (
        "الفئة: " + _safe_col(k, "category_ar", "category")
        + "\nالعنوان: " + _safe_col(k, "topic", "title", "subject")
        + "\nالمحتوى: " + _safe_col(k, "content", "text", "body")
    )
    k["answer_text"]   = _safe_col(k, "content", "text", "body")
    k["display_title"] = _safe_col(k, "topic", "title", "subject")
    k["source_file"]   = _safe_col(k, "source_file", "source", "file")
    k["page_number"]   = _safe_col(k, "page", "page_number", "page_num").replace("", None)
    k["record_type"]   = "knowledge"
    k["category_ar"]   = _safe_col(k, "category_ar", "category")

    # ── FAQ pairs ─────────────────────────────────────────────────
    f = faq_df.copy()
    f["search_text"] = (
        "الفئة: " + _safe_col(f, "category_ar", "category")
        + "\nالسؤال: " + _safe_col(f, "question", "q")
        + "\nالإجابة: " + _safe_col(f, "answer", "a", "response")
    )
    f["answer_text"]   = _safe_col(f, "answer", "a", "response")
    f["display_title"] = _safe_col(f, "question", "q")
    f["source_file"]   = _safe_col(f, "source_file", "source", "file")
    f["page_number"]   = _safe_col(f, "page", "page_number", "page_num").replace("", None)
    f["record_type"]   = "faq"
    f["category_ar"]   = _safe_col(f, "category_ar", "category")

    common_cols = [
        "category_ar",
        "source_file",
        "page_number",
        "record_type",
        "display_title",
        "answer_text",
        "search_text",
    ]
    return pd.concat([k[common_cols], f[common_cols]], ignore_index=True)


# ─────────────────────────── Index building ───────────────────────────
def build_indexes() -> None:
    global search_df, embedding_model, faiss_index, bm25

    search_df = load_data()
    print(f"[startup] Loaded {len(search_df)} records.")

    embedding_model = SentenceTransformer(
        "sentence-transformers/paraphrase-multilingual-MiniLM-L12-v2"
    )

    search_texts = search_df["search_text"].apply(normalize_ar).tolist()
    vectors = embedding_model.encode(
        search_texts,
        batch_size=32,
        convert_to_numpy=True,
        normalize_embeddings=True,
    ).astype("float32")

    faiss_index = faiss.IndexFlatIP(vectors.shape[1])
    faiss_index.add(vectors)

    bm25 = BM25Okapi([simple_ar_tokenize(t) for t in search_df["search_text"].tolist()])
    print("[startup] Indexes ready.")


def _add_rows_to_index(new_df: pd.DataFrame) -> None:
    """Append new rows to the live indexes without full rebuild."""
    global search_df, faiss_index, bm25

    search_df = pd.concat([search_df, new_df], ignore_index=True)

    texts = new_df["search_text"].apply(normalize_ar).tolist()
    vectors = embedding_model.encode(
        texts,
        batch_size=32,
        convert_to_numpy=True,
        normalize_embeddings=True,
    ).astype("float32")
    faiss_index.add(vectors)

    bm25 = BM25Okapi([simple_ar_tokenize(t) for t in search_df["search_text"].tolist()])


# ─────────────────────────── Retrieval ───────────────────────────
def retrieve(query: str, top_k: int = 3) -> List[dict]:
    if search_df is None or embedding_model is None or faiss_index is None or bm25 is None:
        raise RuntimeError("Indexes are not initialized.")

    query_norm = normalize_ar(query)

    query_vec = embedding_model.encode(
        [query_norm],
        convert_to_numpy=True,
        normalize_embeddings=True,
    ).astype("float32")

    vector_scores, vector_indices = faiss_index.search(query_vec, 8)
    bm25_scores = bm25.get_scores(simple_ar_tokenize(query_norm))
    bm25_top_idx = np.argsort(bm25_scores)[::-1][:8]

    merged: dict = {}
    for rank, (score, idx) in enumerate(zip(vector_scores[0], vector_indices[0]), start=1):
        merged[int(idx)] = {"vector_rank": rank, "vector_score": float(score), "bm25_rank": None}
    for rank, idx in enumerate(bm25_top_idx, start=1):
        idx = int(idx)
        merged.setdefault(idx, {"vector_rank": None, "vector_score": 0.0, "bm25_rank": None})
        merged[idx]["bm25_rank"] = rank

    items = []
    for idx, s in merged.items():
        v = 1.0 / s["vector_rank"] if s["vector_rank"] else 0.0
        b = 1.0 / s["bm25_rank"]   if s["bm25_rank"]   else 0.0
        hybrid = 0.65 * v + 0.35 * b
        row = search_df.iloc[idx]

        # Resolve page number safely
        raw_page = row.get("page_number", None)
        try:
            page_num = int(float(raw_page)) if raw_page not in (None, "", "nan", "None") else None
        except (ValueError, TypeError):
            page_num = None

        items.append({
            "display_title":    str(row.get("display_title", "") or ""),
            "answer_text":      str(row.get("answer_text",   "") or ""),
            "source_file":      str(row.get("source_file",   "") or ""),
            "page_number":      page_num,
            "record_type":      str(row.get("record_type",   "") or ""),
            "category_ar":      str(row.get("category_ar",   "") or ""),
            "score":            float(hybrid),
            "raw_vector_score": float(s.get("vector_score", 0.0)),  # cosine similarity
        })

    return sorted(items, key=lambda x: x["score"], reverse=True)[:top_k]


# ─────────────────────────── Prompt building ───────────────────────────
def build_prompt(query: str, chunks: List[dict]) -> str:
    style = detect_response_style(query)

    context_parts = []
    for i, c in enumerate(chunks, start=1):
        src_display = format_source_display(c["source_file"], c.get("page_number"))
        context_parts.append(
            f"[المصدر {i}]\n"
            f"النوع: {c['record_type']}\n"
            f"الفئة: {c['category_ar']}\n"
            f"العنوان: {c['display_title']}\n"
            f"المحتوى: {c['answer_text']}\n"
            f"المرجع: {src_display}"
        )

    context_text = "\n\n".join(context_parts)

    return (
        "أنت مساعد HR ذكي داخل شركة.\n\n"
        f"{style_instruction(style)}\n\n"
        "استخدم المصادر المقدمة فقط للإجابة.\n"
        "⚠️ إذا كانت المصادر غير ذات صلة بالسؤال، قل بوضوح: 'عذراً، لا أملك معلومات حول هذا الموضوع في قاعدة بياناتي.' ولا تضف أي شيء آخر.\n"
        "لا تجب أبداً من معرفتك العامة، ولا تخترع معلومات.\n"
        "لا تذكر عملية الاسترجاع أو أي استدلال خفي.\n"
        "اجعل الإجابات قصيرة وواضحة وعملية.\n"
        "⚠️ مهم جداً: لا تكتب أي سطر مصدر أو مرجع في نهاية إجابتك. لا تكتب كلمة 'المصدر' أو 'Source' أو أي اسم ملف أو مسار. النظام سيضيف المصدر تلقائياً.\n\n"
        f"المصادر:\n{context_text}\n\n"
        f"سؤال المستخدم:\n{query}\n\n"
        "الإجابة النهائية (بدون أي سطر مصدر):"
    )


# ─────────────────────────── PDF processing ───────────────────────────
def extract_pdf_text(file_bytes: bytes) -> List[dict]:
    """
    Extract text from PDF pages. Returns list of {page, text} dicts.
    Requires PyMuPDF (fitz) installed.
    """
    try:
        import fitz  # PyMuPDF
    except ImportError:
        raise RuntimeError("PyMuPDF غير مثبت. أضف 'pymupdf' لـ requirements.txt")

    doc = fitz.open(stream=file_bytes, filetype="pdf")
    pages = []
    for i, page in enumerate(doc, start=1):
        text = page.get_text("text").strip()
        if text:
            pages.append({"page": i, "text": text})
    doc.close()
    return pages


def chunk_text(text: str, chunk_size: int = 400, overlap: int = 80) -> List[str]:
    """Split text into overlapping chunks by word count."""
    words = text.split()
    chunks = []
    start = 0
    while start < len(words):
        end = min(start + chunk_size, len(words))
        chunks.append(" ".join(words[start:end]))
        if end == len(words):
            break
        start += chunk_size - overlap
    return chunks


def summarize_text(text: str, filename: str, style: str = "fusha_ar") -> str:
    """Ask the LLM to summarize extracted PDF content."""
    prompt = (
        f"{style_instruction(style)}\n\n"
        f"لديك محتوى مستخرج من ملف '{filename}'.\n"
        "اكتب ملخصاً موجزاً في 3-5 جمل يوضح أهم النقاط.\n\n"
        f"المحتوى:\n{text[:3000]}\n\n"
        "الملخص:"
    )
    return openrouter_chat(
        [{"role": "user", "content": prompt}],
        temperature=0.2,
        max_tokens=400,
    )


# ─────────────────────────── Core logic ───────────────────────────
def ask_assistant(query: str) -> dict:
    style = detect_response_style(query)

    # ── 1. Greeting / small-talk – no RAG needed ─────────────────
    if is_greeting(query):
        greet_responses = {
            "english":     "Hello! 👋 I'm HR Genie, your HR assistant. How can I help you today?",
            "egyptian_ar": "أهلاً وسهلاً! 👋 أنا مساعد الموارد البشرية. أقدر أساعدك بإيه النهارده؟",
            "fusha_ar":    "أهلاً وسهلاً! 👋 أنا مساعد الموارد البشرية. كيف يمكنني مساعدتك اليوم؟",
        }
        return {
            "answer":  greet_responses.get(style, greet_responses["fusha_ar"]),
            "mode":    "greeting",
            "sources": [],
        }

    # ── 2. Retrieve from knowledge base ──────────────────────────
    chunks = retrieve(query, top_k=3)
    source_label = source_label_for_style(style)

    if not chunks:
        # Index not ready or empty dataset
        fallback = {
            "english":     "I'm sorry, I couldn't find relevant information right now.",
            "egyptian_ar": "آسف، ملقتش معلومات مناسبة دلوقتي.",
            "fusha_ar":    "عذراً، لم أتمكن من إيجاد معلومات مناسبة في الوقت الحالي.",
        }
        return {"answer": fallback.get(style, fallback["fusha_ar"]), "mode": "no_data", "sources": []}

    # ── 3. Relevance threshold – reject out-of-scope queries ──────
    top_vector_score = chunks[0].get("raw_vector_score", 0.0)
    if top_vector_score < MIN_VECTOR_SCORE:
        out_of_scope = {
            "english":     "I'm sorry, I don't have information about this topic in my knowledge base. I'm specialized in HR matters only.",
            "egyptian_ar": "آسف، معنديش معلومات عن الموضوع ده في قاعدة معرفتي. أنا بتخصص في شؤون الموارد البشرية بس.",
            "fusha_ar":    "عذراً، لا أملك معلومات حول هذا الموضوع في قاعدة بياناتي. أنا متخصص في شؤون الموارد البشرية فقط.",
        }
        return {
            "answer":  out_of_scope.get(style, out_of_scope["fusha_ar"]),
            "mode":    "out_of_scope",
            "sources": [],
        }

    # ── 4. RAG answer ─────────────────────────────────────────────
    prompt = build_prompt(query, chunks)
    answer = openrouter_chat([{"role": "user", "content": prompt}], temperature=0.15, max_tokens=350)
    answer = sanitize_model_output(answer)

    # Strip any source/reference lines the LLM wrote despite instructions
    source_line_pattern = re.compile(
        r"\n?[\-\u2013\u2014\s]*("
        r"المصدر|Source|المرجع|المصادر|الملف|اسم الملف|المستند"
        r")[^\n]*",
        re.IGNORECASE,
    )
    answer = source_line_pattern.sub("", answer).strip()
    # Strip any raw filenames that leaked (e.g. something.json / something.pdf)
    answer = re.sub(r"\n?[^\n]*\.(json|jsonl|pdf|csv|xlsx)[^\n]*", "", answer, flags=re.IGNORECASE).strip()

    # If the LLM itself said it has no info (after the context check), honour it – no source footer
    no_info_phrases = ["لا أملك معلومات", "ليس لدي معلومات", "لا تتوفر", "I don't have information", "معنديش معلومات"]
    if any(p in answer for p in no_info_phrases):
        return {"answer": answer, "mode": "out_of_scope", "sources": []}

    # System-controlled source footer
    top = chunks[0]
    top_src_display = format_source_display(top["source_file"], top.get("page_number"))
    if top_src_display:
        answer = f"{answer}\n\n{source_label}: {top_src_display}"

    sources = [
        {
            "title":       c["display_title"],
            "source_file": format_source_display(c["source_file"], c.get("page_number")),
            "page":        c.get("page_number"),
            "score":       round(c["score"], 4),
        }
        for c in chunks
    ]

    return {"answer": answer, "mode": "rag", "sources": sources}


# ─────────────────────────── FastAPI routes ───────────────────────────
@app.on_event("startup")
def on_startup() -> None:
    build_indexes()


@app.get("/")
def root() -> dict:
    return {
        "name": "HR Genie RAG API",
        "version": "2.0.0",
        "status": "running",
        "endpoints": {
            "health":     "/health",
            "chat":       "/chat",
            "upload_pdf": "/upload-pdf",
            "docs":       "/docs",
        },
    }


@app.get("/health")
def health() -> dict:
    record_count = len(search_df) if search_df is not None else 0
    return {
        "status":           "ok",
        "model":            MODEL_NAME,
        "has_openrouter_key": bool(OPENROUTER_API_KEY),
        "records_indexed":  record_count,
    }


@app.post("/chat", response_model=ChatResponse)
def chat(payload: ChatRequest) -> ChatResponse:
    start = time.time()
    try:
        result = ask_assistant(payload.message.strip())
    except Exception as exc:
        raise HTTPException(status_code=500, detail=str(exc)) from exc

    latency_ms = int((time.time() - start) * 1000)
    sources = [SourceItem(**src) for src in result.get("sources", [])]

    return ChatResponse(
        answer=result.get("answer", ""),
        mode=result.get("mode", "unknown"),
        sources=sources,
        latency_ms=latency_ms,
    )


@app.post("/upload-pdf", response_model=UploadResponse)
async def upload_pdf(file: UploadFile = File(...)) -> UploadResponse:
    """
    Upload a PDF file → extract text → chunk → add to live knowledge base → return summary.
    The uploaded content is available immediately for /chat queries.
    """
    if not file.filename or not file.filename.lower().endswith(".pdf"):
        raise HTTPException(status_code=400, detail="فقط ملفات PDF مدعومة.")

    if search_df is None:
        raise HTTPException(status_code=503, detail="الـ indexes لم تُهيأ بعد.")

    file_bytes = await file.read()
    if len(file_bytes) > 50 * 1024 * 1024:  # 50 MB limit
        raise HTTPException(status_code=413, detail="حجم الملف يتجاوز 50 MB.")

    try:
        pages = extract_pdf_text(file_bytes)
    except RuntimeError as exc:
        raise HTTPException(status_code=500, detail=str(exc)) from exc

    if not pages:
        raise HTTPException(status_code=422, detail="لم يتم استخراج أي نص من الملف. تأكد أنه PDF نصي وليس صورة.")

    # Build chunks dataframe
    rows = []
    for p in pages:
        for chunk in chunk_text(p["text"]):
            rows.append({
                "category_ar":   "مستند مرفوع",
                "source_file":   file.filename,
                "page_number":   p["page"],
                "record_type":   "pdf_upload",
                "display_title": f"{file.filename} — صفحة {p['page']}",
                "answer_text":   chunk,
                "search_text":   (
                    f"المستند: {file.filename}\n"
                    f"الصفحة: {p['page']}\n"
                    f"المحتوى: {chunk}"
                ),
            })

    if not rows:
        raise HTTPException(status_code=422, detail="لم ينتج أي chunk من الملف.")

    new_df = pd.DataFrame(rows)
    _add_rows_to_index(new_df)

    # Summarize first ~3000 chars of the document
    full_text = " ".join(p["text"] for p in pages)
    summary = summarize_text(full_text, file.filename)

    return UploadResponse(
        filename=file.filename,
        chunks_added=len(rows),
        summary=summary,
    )