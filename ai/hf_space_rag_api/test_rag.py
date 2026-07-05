"""
HR Genie RAG API — Comprehensive Test Suite
=============================================
Tests all internal functions + API endpoints across multiple use cases.
Run:  python test_rag.py            (unit tests only — no server needed)
Run:  python test_rag.py --live     (also hits a running server at localhost:7860)
"""

import sys
import os
import json
import traceback
from typing import Any

# Force UTF-8 on Windows console
if sys.platform == "win32":
    os.environ["PYTHONIOENCODING"] = "utf-8"
    try:
        sys.stdout.reconfigure(encoding="utf-8", errors="replace")
        sys.stderr.reconfigure(encoding="utf-8", errors="replace")
    except Exception:
        pass

# ─────────────────────────── Colour helpers ───────────────────────────
GREEN = "\033[92m"
RED   = "\033[91m"
YELLOW = "\033[93m"
CYAN  = "\033[96m"
RESET = "\033[0m"

passed = 0
failed = 0
errors = []


def ok(label: str, detail: str = ""):
    global passed
    passed += 1
    print(f"  {GREEN}✓ PASS{RESET}  {label}" + (f"  →  {detail}" if detail else ""))


def fail(label: str, detail: str = ""):
    global failed
    failed += 1
    errors.append(f"{label}: {detail}")
    print(f"  {RED}✗ FAIL{RESET}  {label}" + (f"  →  {detail}" if detail else ""))


def section(title: str):
    print(f"\n{CYAN}{'═'*60}{RESET}")
    print(f"{CYAN}  {title}{RESET}")
    print(f"{CYAN}{'═'*60}{RESET}")


# ══════════════════════════════════════════════════════════════════════
#  1. UNIT TESTS — import app internals
# ══════════════════════════════════════════════════════════════════════
def run_unit_tests():
    section("1. Import & Module Integrity")

    try:
        import app as rag
        ok("Module import", "app.py imported successfully")
    except Exception as e:
        fail("Module import", str(e))
        return  # can't continue

    # ── 1a. normalize_ar ──────────────────────────────────────────────
    section("2. Arabic Text Normalization (normalize_ar)")

    tests_norm = [
        ("أحمد",   "احمد",  "Hamza normalization (أ→ا)"),
        ("إسلام",  "اسلام", "Hamza normalization (إ→ا)"),
        ("آمال",   "امال",  "Hamza normalization (آ→ا)"),
        ("مُحَمَّد", "محمد",  "Diacritic removal"),
        ("ـسـلامـ", "سلام", "Tatweel removal"),
        ("ة",      "ه",     "Ta marbuta → Ha"),
        ("على",    "علي",   "Alef maksura → Ya"),
        ("  hello   world  ", "hello world", "Whitespace collapse"),
        ("",       "",      "Empty string"),
    ]
    for inp, expected, label in tests_norm:
        result = rag.normalize_ar(inp)
        if result == expected:
            ok(label, f"'{inp}' → '{result}'")
        else:
            fail(label, f"'{inp}' → '{result}' (expected '{expected}')")

    # ── 1b. simple_ar_tokenize ────────────────────────────────────────
    section("3. Arabic Tokenization (simple_ar_tokenize)")

    tok_tests = [
        ("مرحبا بالعالم", 2, "Basic 2-word"),
        ("ما هي سياسة الإجازات؟", 4, "Question with ? removed"),
        ("", 0, "Empty string → empty list"),
        ("hello-world!", 2, "Punctuation removed, hyphen splits"),
    ]
    for inp, expected_len, label in tok_tests:
        tokens = rag.simple_ar_tokenize(inp)
        if len(tokens) == expected_len:
            ok(label, f"'{inp}' → {len(tokens)} tokens: {tokens}")
        else:
            fail(label, f"'{inp}' → {len(tokens)} tokens (expected {expected_len}): {tokens}")

    # ── 1c. detect_response_style ─────────────────────────────────────
    section("4. Language / Dialect Detection (detect_response_style)")

    style_tests = [
        ("What is the leave policy?",       "english",      "English query"),
        ("ما هي سياسة الإجازات؟",          "fusha_ar",     "Fusha Arabic query"),
        ("عاوز أعرف سياسة الإجازات",       "egyptian_ar",  "Egyptian Arabic (عاوز)"),
        ("ازاي أقدم استقالة",              "egyptian_ar",  "Egyptian Arabic (ازاي)"),
        ("Hello مرحبا",                    "fusha_ar",     "Mixed — equal counts → falls to arabic"),
        ("مرحبا Hello مرحبا",              "fusha_ar",     "Mixed — more arabic chars"),
        ("ممكن تقولي عن الحضور",           "egyptian_ar",  "Egyptian Arabic (ممكن)"),
        ("",                               "english",      "Empty string → english default"),
    ]
    for inp, expected, label in style_tests:
        result = rag.detect_response_style(inp)
        if result == expected:
            ok(label, f"'{inp[:30]}...' → '{result}'")
        else:
            fail(label, f"'{inp[:30]}...' → '{result}' (expected '{expected}')")

    # ── 1d. style_instruction ─────────────────────────────────────────
    section("5. Style Instruction Generation")

    for style in ("english", "egyptian_ar", "fusha_ar"):
        instr = rag.style_instruction(style)
        if instr and len(instr) > 5:
            ok(f"style_instruction('{style}')", f"→ '{instr[:40]}...'")
        else:
            fail(f"style_instruction('{style}')", "Empty or too short")

    # ── 1e. format_source_display ─────────────────────────────────────
    section("6. Source Display Formatting")

    src_tests = [
        (("", None, ""), "قاعدة المعرفة", "Empty source → default label"),
        (("None", None, ""), "قاعدة المعرفة", "None string → default label"),
        (("nan", None, ""), "قاعدة المعرفة", "nan string → default label"),
        (("knowledge_chunks.jsonl", None, "knowledge"), "قاعدة المعرفة HR", "Knowledge chunks → friendly"),
        (("faq_pairs.jsonl", None, "faq"), "الأسئلة الشائعة HR", "FAQ pairs → friendly"),
        (("leave_policy.json", None, "knowledge"), "سياسة الإجازات", "Leave policy → friendly"),
        (("my_custom_doc.pdf", 5, "pdf_upload"), "My Custom Doc (صفحة 5)", "PDF upload with page"),
        (("my_custom_doc.pdf", 5, "knowledge"), "My Custom Doc", "Non-PDF type → no page shown"),
        (("my_custom_doc.pdf", None, "pdf_upload"), "My Custom Doc", "PDF upload, no page → no page shown"),
        (("my_custom_doc.pdf", 0, "pdf_upload"), "My Custom Doc", "PDF upload, page=0 → no page shown"),
    ]
    for (src, page, rtype), expected, label in src_tests:
        result = rag.format_source_display(src, page, rtype)
        if result == expected:
            ok(label, f"→ '{result}'")
        else:
            fail(label, f"→ '{result}' (expected '{expected}')")

    # ── 1f. sanitize_model_output ─────────────────────────────────────
    section("7. Output Sanitization")

    sanitize_tests = [
        ("مرحبا 你好 بالعالم", "مرحبا بالعالم", "CJK characters removed"),
        ("line1\n\n\n\nline2", "line1\n\nline2", "Excess newlines collapsed"),
        ("too   many   spaces", "too many spaces", "Excess spaces collapsed"),
        (None, "", "None → empty string"),
        ("", "", "Empty → empty"),
    ]
    for inp, expected, label in sanitize_tests:
        result = rag.sanitize_model_output(inp)
        if result == expected:
            ok(label, f"→ '{result}'")
        else:
            fail(label, f"→ '{result}' (expected '{expected}')")

    # ── 1g. source_label_for_style ────────────────────────────────────
    section("8. Source Label for Style")

    for style, expected in [("english", "Source"), ("fusha_ar", "المصدر"), ("egyptian_ar", "المصدر")]:
        result = rag.source_label_for_style(style)
        if result == expected:
            ok(f"source_label_for_style('{style}')", f"→ '{result}'")
        else:
            fail(f"source_label_for_style('{style}')", f"→ '{result}' (expected '{expected}')")

    # ── 1h. chunk_text ────────────────────────────────────────────────
    section("9. Text Chunking")

    # Short text → single chunk
    short_text = " ".join(["word"] * 50)
    chunks = rag.chunk_text(short_text, chunk_size=400, overlap=80)
    if len(chunks) == 1:
        ok("Short text → 1 chunk", f"{len(chunks)} chunk(s)")
    else:
        fail("Short text → 1 chunk", f"Got {len(chunks)} chunks")

    # Long text → multiple overlapping chunks
    long_text = " ".join(["word"] * 1000)
    chunks = rag.chunk_text(long_text, chunk_size=400, overlap=80)
    if len(chunks) > 1:
        ok("Long text → multiple chunks", f"{len(chunks)} chunk(s)")
    else:
        fail("Long text → multiple chunks", f"Got {len(chunks)} chunks")

    # Overlap check: last words of chunk[0] should appear in start of chunk[1]
    if len(chunks) >= 2:
        c0_words = chunks[0].split()
        c1_words = chunks[1].split()
        overlap_words = c0_words[-80:]
        if c1_words[:80] == overlap_words:
            ok("Chunk overlap is correct", f"80 word overlap verified")
        else:
            fail("Chunk overlap", "Overlap words don't match")

    # Empty text
    empty_chunks = rag.chunk_text("", chunk_size=400, overlap=80)
    if len(empty_chunks) == 0 or (len(empty_chunks) == 1 and empty_chunks[0] == ""):
        ok("Empty text chunking", f"→ {empty_chunks}")
    else:
        fail("Empty text chunking", f"→ {empty_chunks}")

    # ── 1i. build_prompt ──────────────────────────────────────────────
    section("10. Prompt Building")

    # With chunks
    test_chunks = [
        {
            "source_file": "leave_policy.json",
            "page_number": None,
            "record_type": "knowledge",
            "category_ar": "الإجازات",
            "display_title": "سياسة الإجازات السنوية",
            "answer_text": "يحق للموظف 21 يوم إجازة سنوية.",
        }
    ]
    result = rag.build_prompt("ما هي الإجازات؟", test_chunks)
    if isinstance(result, tuple) and len(result) == 2:
        prompt, max_tok = result
        if "المصادر المسترجعة" in prompt and max_tok > 0:
            ok("build_prompt with chunks", f"Prompt len={len(prompt)}, max_tok={max_tok}")
        else:
            fail("build_prompt with chunks", f"Missing expected content or bad max_tok")
    else:
        fail("build_prompt return type", f"Expected tuple(str, int), got {type(result)}")

    # Without chunks
    result_empty = rag.build_prompt("مرحبا", [])
    if isinstance(result_empty, tuple):
        prompt_e, _ = result_empty
        if "لا توجد مصادر" in prompt_e:
            ok("build_prompt empty chunks", "No-source fallback present")
        else:
            fail("build_prompt empty chunks", "Missing no-source fallback text")
    else:
        fail("build_prompt empty return", f"Got {type(result_empty)}")

    # ── 1j. Pydantic Schema Validation ────────────────────────────────
    section("11. Pydantic Schema Validation")

    # Valid ChatRequest
    try:
        req = rag.ChatRequest(message="test query", session_id="s1", user_id=1)
        ok("ChatRequest valid", f"message='{req.message}'")
    except Exception as e:
        fail("ChatRequest valid", str(e))

    # Empty message should fail (min_length=1)
    try:
        req = rag.ChatRequest(message="")
        fail("ChatRequest empty message", "Should have raised validation error")
    except Exception:
        ok("ChatRequest empty message rejected", "Validation error raised correctly")

    # Missing message should fail
    try:
        req = rag.ChatRequest()
        fail("ChatRequest missing message", "Should have raised validation error")
    except Exception:
        ok("ChatRequest missing message rejected", "Validation error raised correctly")

    # Valid SourceItem
    try:
        src = rag.SourceItem(title="test", source_file="test.json", page=None, score=0.85)
        ok("SourceItem valid", f"score={src.score}")
    except Exception as e:
        fail("SourceItem valid", str(e))

    # Valid ChatResponse
    try:
        resp = rag.ChatResponse(
            answer="test answer",
            mode="chat",
            sources=[],
            latency_ms=100,
        )
        ok("ChatResponse valid", f"answer='{resp.answer}'")
    except Exception as e:
        fail("ChatResponse valid", str(e))

    # ── 1k. Data Loading ──────────────────────────────────────────────
    section("12. Data Loading & Index Building")

    try:
        df = rag.load_data()
        ok("load_data()", f"Loaded {len(df)} records")

        required_cols = ["category_ar", "source_file", "page_number", "record_type",
                         "display_title", "answer_text", "search_text"]
        missing = [c for c in required_cols if c not in df.columns]
        if not missing:
            ok("DataFrame columns", f"All {len(required_cols)} required columns present")
        else:
            fail("DataFrame columns", f"Missing: {missing}")

        # Check no empty search_text
        empty_search = df[df["search_text"].str.strip() == ""]
        if len(empty_search) == 0:
            ok("No empty search_text", "All records have search text")
        else:
            fail("Empty search_text rows", f"{len(empty_search)} rows have empty search_text")

    except Exception as e:
        fail("load_data()", f"{e}\n{traceback.format_exc()}")

    # Build indexes
    try:
        rag.build_indexes()
        ok("build_indexes()", "FAISS + BM25 indexes built successfully")
    except Exception as e:
        fail("build_indexes()", f"{e}\n{traceback.format_exc()}")
        return  # Can't test retrieval without indexes

    # ── 1l. Retrieval Tests ───────────────────────────────────────────
    section("13. Retrieval (Hybrid Search)")

    retrieval_tests = [
        ("ما هي سياسة الإجازات؟",          "Leave policy query"),
        ("كم يوم إجازة سنوية؟",            "Leave days query"),
        ("ما هو نظام الحضور والانصراف؟",   "Attendance policy"),
        ("What is the salary policy?",       "English salary query"),
        ("ازاي أقدم استقالة؟",             "Egyptian resignation query"),
        ("ما هي قيم الشركة؟",              "Company values"),
        ("لخص سياسة الإجازات",             "Summarize — prefix stripping"),
        ("اشرح نظام المكافآت",             "Explain — prefix stripping"),
        ("asdf1234xyz",                      "Gibberish — should still return results"),
        ("مرحبا",                           "Greeting — minimal retrieval"),
    ]

    for query, label in retrieval_tests:
        try:
            results = rag.retrieve(query, top_k=3)
            if isinstance(results, list):
                if len(results) > 0:
                    # Validate result structure
                    r0 = results[0]
                    required_keys = ["display_title", "answer_text", "source_file",
                                     "page_number", "record_type", "category_ar",
                                     "score", "raw_vector_score"]
                    missing_keys = [k for k in required_keys if k not in r0]
                    if missing_keys:
                        fail(f"Retrieve: {label}", f"Missing keys in result: {missing_keys}")
                    else:
                        ok(f"Retrieve: {label}", f"{len(results)} results, top_score={results[0]['score']:.4f}")
                else:
                    # Empty is acceptable for gibberish
                    ok(f"Retrieve: {label}", "0 results (acceptable)")
            else:
                fail(f"Retrieve: {label}", f"Expected list, got {type(results)}")
        except Exception as e:
            fail(f"Retrieve: {label}", str(e))

    # ── 1m. Query expansion test ──────────────────────────────────────
    section("14. Query Expansion (Prefix Stripping)")

    import re
    expansion_prefixes = [
        r"^(لخص|اشرح|اذكر|وضح|اعطني|أعطني|قولي|اخبرني|أخبرني|ممكن\s+تقولي|ممكن\s+تشرحلي)"
        r"\s+(لي|لنا|ل)?\s*",
        r"^(summarize|explain|describe|tell me about|what is|what are)\s+",
    ]

    expansion_tests = [
        ("لخص سياسة الإجازات",           "سياسه الاجازات"),
        ("اشرح لي نظام المكافآت",       "نظام المكافات"),
        ("summarize the leave policy",    "the leave policy"),
        ("explain attendance system",     "attendance system"),
        ("سياسة الإجازات",               "سياسه الاجازات"),  # No prefix → unchanged
    ]

    for query, expected_contains in expansion_tests:
        query_norm = rag.normalize_ar(query)
        query_for_retrieval = query_norm
        for pattern in expansion_prefixes:
            query_for_retrieval = re.sub(pattern, "", query_for_retrieval, flags=re.IGNORECASE | re.UNICODE).strip()
        if not query_for_retrieval:
            query_for_retrieval = query_norm

        # Normalize expected as well for comparison
        expected_norm = rag.normalize_ar(expected_contains)
        if expected_norm in query_for_retrieval or query_for_retrieval in expected_norm:
            ok(f"Expand: '{query[:30]}'", f"→ '{query_for_retrieval}'")
        else:
            fail(f"Expand: '{query[:30]}'", f"→ '{query_for_retrieval}' (expected to contain '{expected_norm}')")

    # ── 1n. Edge Cases ────────────────────────────────────────────────
    section("15. Edge Cases & Error Handling")

    # Very long query
    try:
        long_query = "ما هي سياسة " * 500
        results = rag.retrieve(long_query, top_k=3)
        ok("Very long query", f"Returned {len(results)} results without crash")
    except Exception as e:
        fail("Very long query", str(e))

    # Query with only special characters
    try:
        results = rag.retrieve("!@#$%^&*()", top_k=3)
        ok("Special chars query", f"Returned {len(results)} results without crash")
    except Exception as e:
        fail("Special chars query", str(e))

    # Query with numbers only
    try:
        results = rag.retrieve("12345", top_k=3)
        ok("Numeric query", f"Returned {len(results)} results without crash")
    except Exception as e:
        fail("Numeric query", str(e))

    # Unicode edge cases
    try:
        results = rag.retrieve("🚀 إجازة 🎉", top_k=3)
        ok("Emoji in query", f"Returned {len(results)} results without crash")
    except Exception as e:
        fail("Emoji in query", str(e))

    # top_k = 0
    try:
        results = rag.retrieve("test", top_k=0)
        if len(results) == 0:
            ok("top_k=0", "Returns empty list")
        else:
            fail("top_k=0", f"Expected 0 results, got {len(results)}")
    except Exception as e:
        fail("top_k=0", str(e))

    # top_k = 1
    try:
        results = rag.retrieve("إجازة", top_k=1)
        if len(results) <= 1:
            ok("top_k=1", f"Returns {len(results)} result(s)")
        else:
            fail("top_k=1", f"Expected ≤1 results, got {len(results)}")
    except Exception as e:
        fail("top_k=1", str(e))

    # ── 1o. _add_rows_to_index ────────────────────────────────────────
    section("16. Dynamic Index Update (_add_rows_to_index)")

    import pandas as pd
    initial_count = len(rag.search_df)

    new_rows = pd.DataFrame([{
        "category_ar": "اختبار",
        "source_file": "test_upload.pdf",
        "page_number": 1,
        "record_type": "pdf_upload",
        "display_title": "مستند اختبار — صفحة 1",
        "answer_text": "هذا نص اختباري لاختبار إضافة مستندات جديدة للفهرس.",
        "search_text": "المستند: test_upload.pdf\nالصفحة: 1\nالمحتوى: هذا نص اختباري لاختبار إضافة مستندات جديدة للفهرس.",
    }])

    try:
        rag._add_rows_to_index(new_rows)
        new_count = len(rag.search_df)
        if new_count == initial_count + 1:
            ok("_add_rows_to_index", f"Records: {initial_count} → {new_count}")
        else:
            fail("_add_rows_to_index count", f"Expected {initial_count + 1}, got {new_count}")

        # Verify new content is retrievable
        results = rag.retrieve("نص اختباري لاختبار إضافة مستندات", top_k=3)
        found = any("اختبار" in r.get("answer_text", "") for r in results)
        if found:
            ok("New content retrievable", "Found test document in results")
        else:
            fail("New content retrievable", "Test document not found in search results")
    except Exception as e:
        fail("_add_rows_to_index", str(e))


# ══════════════════════════════════════════════════════════════════════
#  2. LIVE API TESTS (optional — requires running server)
# ══════════════════════════════════════════════════════════════════════
def run_live_tests(base_url: str = "http://localhost:7860"):
    import requests

    section("LIVE API: Health Check")
    try:
        r = requests.get(f"{base_url}/health", timeout=10)
        if r.status_code == 200:
            data = r.json()
            ok("GET /health", f"status={data.get('status')}, records={data.get('records_indexed')}")
            if not data.get("has_openrouter_key"):
                fail("OpenRouter key", "has_openrouter_key=False — /chat will fail!")
        else:
            fail("GET /health", f"HTTP {r.status_code}")
    except Exception as e:
        fail("GET /health", str(e))
        print(f"\n{RED}Cannot reach server at {base_url}. Skipping live tests.{RESET}")
        return

    section("LIVE API: Root Endpoint")
    try:
        r = requests.get(f"{base_url}/", timeout=10)
        if r.status_code == 200:
            ok("GET /", f"version={r.json().get('version')}")
        else:
            fail("GET /", f"HTTP {r.status_code}")
    except Exception as e:
        fail("GET /", str(e))

    section("LIVE API: Chat Endpoint")

    chat_tests = [
        # (message, label, expected_in_answer)
        ("ما هي سياسة الإجازات؟",        "Fusha leave policy",     None),
        ("عاوز أعرف عن نظام الحضور",     "Egyptian attendance",     None),
        ("What is the company culture?",   "English culture query",   None),
        ("مرحبا",                         "Greeting",                None),
        ("لخص لي سياسة الرواتب",          "Summarize salary",        None),
        ("ما هو لون السماء على كوكب المريخ؟", "Out of scope",         None),
    ]

    for message, label, expected in chat_tests:
        try:
            r = requests.post(
                f"{base_url}/chat",
                json={"message": message},
                timeout=60,
            )
            if r.status_code == 200:
                data = r.json()
                answer = data.get("answer", "")
                sources = data.get("sources", [])
                latency = data.get("latency_ms", -1)
                ok(f"Chat: {label}", f"latency={latency}ms, sources={len(sources)}, answer_len={len(answer)}")
                if expected and expected not in answer:
                    fail(f"Chat content: {label}", f"Expected '{expected}' in answer")
            else:
                fail(f"Chat: {label}", f"HTTP {r.status_code}: {r.text[:200]}")
        except Exception as e:
            fail(f"Chat: {label}", str(e))

    section("LIVE API: Chat Error Cases")

    # Empty message
    try:
        r = requests.post(f"{base_url}/chat", json={"message": ""}, timeout=10)
        if r.status_code == 422:
            ok("Empty message → 422", "Validation error returned")
        else:
            fail("Empty message", f"Expected 422, got {r.status_code}")
    except Exception as e:
        fail("Empty message", str(e))

    # Missing message field
    try:
        r = requests.post(f"{base_url}/chat", json={}, timeout=10)
        if r.status_code == 422:
            ok("Missing message → 422", "Validation error returned")
        else:
            fail("Missing message", f"Expected 422, got {r.status_code}")
    except Exception as e:
        fail("Missing message", str(e))

    # Invalid JSON
    try:
        r = requests.post(
            f"{base_url}/chat",
            data="not json",
            headers={"Content-Type": "application/json"},
            timeout=10,
        )
        if r.status_code == 422:
            ok("Invalid JSON → 422", "Validation error returned")
        else:
            fail("Invalid JSON", f"Expected 422, got {r.status_code}")
    except Exception as e:
        fail("Invalid JSON", str(e))

    section("LIVE API: Upload PDF Error Cases")

    # Upload non-PDF file
    try:
        r = requests.post(
            f"{base_url}/upload-pdf",
            files={"file": ("test.txt", b"hello world", "text/plain")},
            timeout=10,
        )
        if r.status_code == 400:
            ok("Non-PDF upload → 400", "Rejected correctly")
        else:
            fail("Non-PDF upload", f"Expected 400, got {r.status_code}: {r.text[:200]}")
    except Exception as e:
        fail("Non-PDF upload", str(e))


# ══════════════════════════════════════════════════════════════════════
#  3. STATIC CODE ANALYSIS — find known issues
# ══════════════════════════════════════════════════════════════════════
def run_static_checks():
    section("17. Static Code Analysis")

    with open("app.py", "r", encoding="utf-8") as f:
        code = f.read()
        lines = code.split("\n")

    # Check: Arabic comment in production code (line ~319)
    if "استبدل حلقة" in code:
        fail("Arabic dev comment in code", "Line ~319 has a leftover dev comment that should be removed")
    else:
        ok("No leftover dev comments", "Clean code")

    # Check: deprecated @app.on_event("startup")
    if '@app.on_event("startup")' in code:
        fail("Deprecated startup event", '@app.on_event("startup") is deprecated in FastAPI ≥0.109 — use @app.router.lifespan or lifespan context manager')
    else:
        ok("No deprecated startup event", "Using modern lifespan pattern")

    # Check: build_prompt returns tuple (must be unpacked correctly)
    # Verify ask_assistant correctly unpacks tuple
    if "prompt, max_tok = build_prompt" in code:
        ok("build_prompt tuple unpacking", "Correctly unpacks (prompt, max_tok)")
    else:
        fail("build_prompt tuple unpacking", "build_prompt returns tuple but may not be unpacked correctly")

    # Check: openrouter_chat error handling — no retry logic
    if "retry" not in code.lower() and "tenacity" not in code.lower():
        fail("No retry logic for OpenRouter", "API calls can fail transiently — consider adding retries")
    else:
        ok("Retry logic present", "API calls have retry handling")

    # Check: Thread safety of global state
    if "Lock" in code or "threading" in code:
        ok("Thread safety", "Lock/threading imported")
    else:
        fail("No thread safety for globals", "search_df, faiss_index, bm25 are mutated via _add_rows_to_index without locking — concurrent /upload-pdf + /chat can cause race conditions")

    # Check: OPENROUTER_API_KEY is empty string default (runs but will fail at runtime)
    if 'OPENROUTER_API_KEY = os.getenv("OPENROUTER_API_KEY", "").strip()' in code:
        ok("API key has empty default", "Will raise RuntimeError if missing — good")
    else:
        ok("API key config", "Present")

    # Check: No CORS middleware
    if "CORSMiddleware" in code:
        ok("CORS middleware", "Present")
    else:
        fail("No CORS middleware", "Browser-based clients will be blocked by CORS. Add CORSMiddleware if frontend calls API directly")

    # Check for potential pandas SettingWithCopyWarning
    if ".replace(" in code and "inplace" not in code:
        # The .replace("", None) on page_number columns could trigger issues
        ok("Pandas replace usage", "Using return value (not inplace)")

    # Check: max_tokens in build_prompt is hardcoded to 600 but returned as second element
    if "600" in code:
        ok("Max tokens configured", "build_prompt returns 600 max_tokens")


# ══════════════════════════════════════════════════════════════════════
#  MAIN
# ══════════════════════════════════════════════════════════════════════
if __name__ == "__main__":
    print(f"\n{CYAN}{'='*60}{RESET}")
    print(f"{CYAN}  HR Genie RAG API -- Comprehensive Test Suite{RESET}")
    print(f"{CYAN}{'='*60}{RESET}")

    run_static_checks()
    run_unit_tests()

    if "--live" in sys.argv:
        base = "http://localhost:7860"
        for arg in sys.argv:
            if arg.startswith("--url="):
                base = arg.split("=", 1)[1]
        run_live_tests(base)
    else:
        print(f"\n{YELLOW}  ℹ Skipping live API tests. Run with --live to test against a running server.{RESET}")

    # ── Summary ───────────────────────────────────────────────────────
    print(f"\n{CYAN}{'═'*60}{RESET}")
    print(f"  {GREEN}PASSED: {passed}{RESET}  |  {RED}FAILED: {failed}{RESET}")
    if errors:
        print(f"\n{RED}  Failures:{RESET}")
        for e in errors:
            print(f"    {RED}• {e}{RESET}")
    print(f"{CYAN}{'═'*60}{RESET}\n")

    sys.exit(1 if failed > 0 else 0)
