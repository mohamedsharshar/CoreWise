import sys
sys.stdout.reconfigure(encoding="utf-8", errors="replace")
sys.stderr.reconfigure(encoding="utf-8", errors="replace")

from huggingface_hub import HfApi

api = HfApi()
space_id = "sharshar1/hr_chatbot"

print(f"Syncing folder with space: {space_id}")
api.upload_folder(
    folder_path=".",
    repo_id=space_id,
    repo_type="space",
    delete_patterns="*",
    ignore_patterns=["temp_hf_space/*", "temp_hf_space", "__pycache__/*", "*.pyc", "push_to_hf.py"],
    commit_message="Sync RAG chatbot files (Delete old & Upload new)"
)

print("\nAll files pushed successfully!")
print(f"Space URL: https://huggingface.co/spaces/{space_id}")
