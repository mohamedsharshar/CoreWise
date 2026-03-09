#!/usr/bin/env python3
"""
Validate JSONL quality for RAG datasets in this folder.

Checks:
- JSON validity per line
- Required fields presence and non-empty
- Duplicate IDs and duplicate semantic pairs
- Length distribution (ideal 100-500 for chunks)
- Arabic diacritics presence
"""

from __future__ import annotations

import argparse
import json
import re
from collections import defaultdict
from pathlib import Path
from statistics import mean, median
from typing import Dict, List

BASE_DIR = Path(__file__).resolve().parent

SCHEMAS: Dict[str, Dict] = {
    "knowledge_chunks.jsonl": {
        "required": [
            "id",
            "category",
            "category_ar",
            "topic",
            "content",
            "keywords",
            "language",
            "source_file",
            "source_section",
            "type",
            "text_for_embedding",
        ],
        "length_field": "content",
        "dup_fields": ["topic", "content"],
        "text_fields": ["topic", "content", "text_for_embedding"],
    },
    "faq_pairs.jsonl": {
        "required": [
            "id",
            "category",
            "category_ar",
            "question",
            "answer",
            "keywords",
            "language",
            "source_file",
            "source_section",
            "type",
            "text_for_embedding",
        ],
        "length_field": "answer",
        "dup_fields": ["question", "answer"],
        "text_fields": ["question", "answer", "text_for_embedding"],
    },
    "eval_set.jsonl": {
        "required": [
            "id",
            "question",
            "ground_truth_answer",
            "expected_category",
            "expected_category_ar",
            "source_file",
            "source_section",
            "source_id",
            "language",
            "difficulty",
            "origin",
        ],
        "length_field": "ground_truth_answer",
        "dup_fields": ["question", "ground_truth_answer"],
        "text_fields": ["question", "ground_truth_answer"],
    },
}

DIAC_RE = re.compile(r"[\u0610-\u061A\u064B-\u065F\u0670\u06D6-\u06ED]")
SPACE_RE = re.compile(r"\s+")


def norm(s: str) -> str:
    s = str(s or "").strip().lower()
    s = DIAC_RE.sub("", s)
    s = SPACE_RE.sub(" ", s)
    return s


def validate_file(path: Path, cfg: Dict) -> Dict:
    rows: List[Dict] = []
    parse_errors = []
    for ln, line in enumerate(path.open("r", encoding="utf-8"), start=1):
        raw = line.rstrip("\n")
        if not raw.strip():
            parse_errors.append({"line": ln, "error": "empty line"})
            continue
        try:
            rows.append(json.loads(raw))
        except Exception as e:
            parse_errors.append({"line": ln, "error": str(e)})

    missing = []
    empty = []
    dup_ids = []
    seen_ids = set()
    dup_bucket = defaultdict(list)
    lengths = []
    embedding_lengths = []
    di_rows = 0
    di_count = 0

    for i, obj in enumerate(rows, start=1):
        m = [k for k in cfg["required"] if k not in obj]
        if m:
            missing.append({"line": i, "missing": m})

        e = []
        for k in cfg["required"]:
            if k not in obj:
                continue
            v = obj[k]
            if v is None or (isinstance(v, str) and not v.strip()):
                e.append(k)
        if e:
            empty.append({"line": i, "empty": e})

        rid = obj.get("id")
        if rid in seen_ids:
            dup_ids.append({"line": i, "id": rid})
        else:
            seen_ids.add(rid)

        dkey = tuple(norm(obj.get(k, "")) for k in cfg["dup_fields"])
        if all(dkey):
            dup_bucket[dkey].append(i)

        L = len(str(obj.get(cfg["length_field"], "")))
        lengths.append(L)
        if "text_for_embedding" in obj:
            embedding_lengths.append(len(str(obj.get("text_for_embedding", ""))))

        txt = " ".join(str(obj.get(k, "")) for k in cfg["text_fields"])
        mm = DIAC_RE.findall(txt)
        if mm:
            di_rows += 1
            di_count += len(mm)

    dup_groups = [v for v in dup_bucket.values() if len(v) > 1]

    out = {
        "rows": len(rows),
        "json_errors": len(parse_errors),
        "json_error_sample": parse_errors[:10],
        "missing_required": len(missing),
        "missing_required_sample": missing[:10],
        "empty_required": len(empty),
        "empty_required_sample": empty[:10],
        "duplicate_ids": len(dup_ids),
        "duplicate_id_sample": dup_ids[:10],
        "duplicate_content_groups": len(dup_groups),
        "duplicate_content_rows": sum(len(v) for v in dup_groups),
        "diacritics_rows": di_rows,
        "diacritics_count": di_count,
        "length_stats": {
            "min": min(lengths) if lengths else 0,
            "max": max(lengths) if lengths else 0,
            "avg": round(mean(lengths), 2) if lengths else 0,
            "median": median(lengths) if lengths else 0,
            "lt100": sum(1 for x in lengths if x < 100),
            "ideal_100_500": sum(1 for x in lengths if 100 <= x <= 500),
            "gt500": sum(1 for x in lengths if x > 500),
        },
    }
    if embedding_lengths:
        out["embedding_text_length_stats"] = {
            "min": min(embedding_lengths),
            "max": max(embedding_lengths),
            "avg": round(mean(embedding_lengths), 2),
            "median": median(embedding_lengths),
            "lt100": sum(1 for x in embedding_lengths if x < 100),
            "ideal_100_500": sum(1 for x in embedding_lengths if 100 <= x <= 500),
            "gt500": sum(1 for x in embedding_lengths if x > 500),
        }
    return out


def main() -> None:
    parser = argparse.ArgumentParser()
    parser.add_argument("--write-report", default="", help="Optional output path for JSON report")
    args = parser.parse_args()

    report = {}
    for fname, cfg in SCHEMAS.items():
        path = BASE_DIR / fname
        if not path.exists():
            report[fname] = {"error": "file_not_found"}
            continue
        report[fname] = validate_file(path, cfg)

    print(json.dumps(report, ensure_ascii=False, indent=2))

    if args.write_report:
        out = Path(args.write_report)
        out.write_text(json.dumps(report, ensure_ascii=False, indent=2), encoding="utf-8")


if __name__ == "__main__":
    main()
