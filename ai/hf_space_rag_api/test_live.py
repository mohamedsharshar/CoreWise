"""Live test against the running HF Space — Arabic use cases."""
import sys, os
sys.stdout.reconfigure(encoding="utf-8", errors="replace")
sys.stderr.reconfigure(encoding="utf-8", errors="replace")

import requests, json, time

BASE = "https://sharshar1-hr-chatbot.hf.space"

GREEN = "\033[92m"
RED   = "\033[91m"
CYAN  = "\033[96m"
RESET = "\033[0m"

tests = [
    # (message, label)
    ("مرحبا",                              "تحية بسيطة"),
    ("ما هي سياسة الإجازات؟",              "سؤال فصحى - إجازات"),
    ("عاوز أعرف عن نظام الحضور والانصراف",  "سؤال مصري - حضور"),
    ("ازاي أقدم استقالة؟",                 "سؤال مصري - استقالة"),
    ("ما هي قيم الشركة الأساسية؟",         "قيم الشركة"),
    ("لخص لي سياسة الرواتب",              "تلخيص سياسة"),
    ("What is the leave policy?",          "سؤال إنجليزي"),
    ("كم يوم إجازة سنوية يحق للموظف؟",    "سؤال تفصيلي"),
    ("هل تدعم الشركة التعليم المستمر؟",    "تعليم وتدريب"),
    ("ما هو لون السماء على المريخ؟",       "سؤال خارج النطاق"),
]

passed = 0
failed = 0

print(f"\n{CYAN}{'='*70}{RESET}")
print(f"{CYAN}  HR Genie RAG - Live Arabic Test Suite{RESET}")
print(f"{CYAN}  Endpoint: {BASE}{RESET}")
print(f"{CYAN}{'='*70}{RESET}\n")

for msg, label in tests:
    try:
        start = time.time()
        r = requests.post(
            f"{BASE}/chat",
            json={"message": msg},
            timeout=60,
        )
        elapsed = int((time.time() - start) * 1000)

        if r.status_code == 200:
            data = r.json()
            answer = data.get("answer", "")[:150]
            sources = data.get("sources", [])
            latency = data.get("latency_ms", -1)
            passed += 1
            print(f"  {GREEN}PASS{RESET}  [{label}]")
            print(f"        Query:   {msg}")
            print(f"        Answer:  {answer}...")
            print(f"        Sources: {len(sources)} | Latency: {latency}ms (total: {elapsed}ms)")
            print()
        else:
            failed += 1
            print(f"  {RED}FAIL{RESET}  [{label}] HTTP {r.status_code}: {r.text[:100]}")
            print()
    except Exception as e:
        failed += 1
        print(f"  {RED}FAIL{RESET}  [{label}] {e}")
        print()

print(f"{CYAN}{'='*70}{RESET}")
print(f"  {GREEN}PASSED: {passed}{RESET}  |  {RED}FAILED: {failed}{RESET}")
print(f"{CYAN}{'='*70}{RESET}\n")
