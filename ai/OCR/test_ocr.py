import os
import io
import sys
import numpy as np
from fastapi.testclient import TestClient
from unittest.mock import MagicMock

# Mock cv2 to avoid numpy 2.x compatibility issues on the local machine during basic tests
sys.modules['cv2'] = MagicMock()

# Add current directory to path so we can import main
sys.path.append(os.path.dirname(os.path.abspath(__file__)))
import main
from main import (
    app,
    fix_arabic_text,
    detect_script,
    smart_clean_arabic_text,
    extract_recognition_payload,
    normalize_items
)

client = TestClient(app)

# Colors for output
GREEN = "\033[92m"
RED   = "\033[91m"
CYAN  = "\033[96m"
RESET = "\033[0m"

passed = 0
failed = 0
category = ""

def print_category(name):
    global category
    category = name
    print(f"\n{CYAN}════════════════════════════════════════════════════════════{RESET}")
    print(f"{CYAN}  {name}{RESET}")
    print(f"{CYAN}════════════════════════════════════════════════════════════{RESET}")

def run_test(desc, condition):
    global passed, failed
    if condition:
        passed += 1
        print(f"  {GREEN}✓ PASS{RESET}  {desc}")
    else:
        failed += 1
        print(f"  {RED}✗ FAIL{RESET}  {desc}")

print_category("1. Text Processing & Cleaning")
run_test("detect_script (arabic)", detect_script("مرحبا بكم") == "arabic")
run_test("detect_script (latin)", detect_script("Hello World") == "latin")
run_test("detect_script (mixed mostly arabic)", detect_script("مرحبا 123 ABC") == "arabic")
run_test("detect_script (empty)", detect_script("") == "unknown")

run_test("smart_clean_arabic_text (remove tashkeel)", len(smart_clean_arabic_text("مَرْحَباً")) == len("مرحبا"))
run_test("smart_clean_arabic_text (keep numbers)", "123" in smart_clean_arabic_text("مرحبا 123"))

print_category("2. API Endpoints (No Models required)")
res = client.get("/")
run_test("GET / (root) returns 200", res.status_code == 200 and res.json()["status"] == "ok")

res = client.get("/health")
run_test("GET /health returns healthy", res.status_code == 200 and res.json()["status"] == "healthy")

res = client.get("/versions")
run_test("GET /versions returns dict", res.status_code == 200 and "paddle" in res.json())

print_category("3. Error Handling (Images)")
# Test invalid image
res = client.post("/ocr", files={"file": ("test.txt", b"not an image", "text/plain")})
run_test("POST /ocr with invalid image fails gracefully", res.status_code == 400)

print_category("4. Helper Functions")
# extract_recognition_payload tests
payload = extract_recognition_payload({"rec_text": "Hello", "rec_score": 0.99})
run_test("extract_recognition_payload (dict)", payload["raw_text"] == "Hello" and payload["score"] == 0.99)

payload = extract_recognition_payload([{"text": "Test", "score": 0.85}])
run_test("extract_recognition_payload (list of dicts)", payload["raw_text"] == "Test" and payload["score"] == 0.85)

run_test("normalize_items (numpy array)", isinstance(normalize_items(np.array([1, 2, 3])), list))
run_test("normalize_items (single item)", normalize_items("test") == ["test"])

# Note: We skip live model inference tests in standard test suite to avoid downloading heavy PaddleOCR models
# if they are not already cached.

print(f"\n{CYAN}════════════════════════════════════════════════════════════{RESET}")
print(f"  {GREEN}PASSED: {passed}{RESET}  |  {RED}FAILED: {failed}{RESET}")
print(f"{CYAN}════════════════════════════════════════════════════════════{RESET}\n")

if failed > 0:
    sys.exit(1)
