"""
Push updated RAG files to HuggingFace Space.
"""
import sys
sys.stdout.reconfigure(encoding="utf-8", errors="replace")
sys.stderr.reconfigure(encoding="utf-8", errors="replace")

from huggingface_hub import HfApi

api = HfApi()
space_id = "sharshar1/hr_chatbot"

files_to_upload = [
    ("app.py", "app.py"),
    ("requirements.txt", "requirements.txt"),
    ("Dockerfile", "Dockerfile"),
    ("README.md", "README.md"),
]

print(f"Pushing to space: {space_id}")
for local_file, remote_path in files_to_upload:
    print(f"  Uploading {local_file} -> {remote_path} ...")
    api.upload_file(
        path_or_fileobj=local_file,
        path_in_repo=remote_path,
        repo_id=space_id,
        repo_type="space",
        commit_message=f"fix: update {local_file} - RAG improvements (CORS, retry, thread-safety, lifespan, logging)",
    )
    print(f"  Done: {local_file}")

print("\nAll files pushed successfully!")
print(f"Space URL: https://huggingface.co/spaces/{space_id}")
