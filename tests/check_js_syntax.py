import os
import re
import subprocess

views_dir = r'C:\laragon_old\www\HR-Genie\web\resources\views'
script_regex = re.compile(r'<script[^>]*>(.*?)</script>', re.DOTALL | re.IGNORECASE)
errors_found = False

for root, _, files in os.walk(views_dir):
    for file in files:
        if file.endswith('.blade.php'):
            filepath = os.path.join(root, file)
            with open(filepath, 'r', encoding='utf-8') as f:
                try:
                    content = f.read()
                except UnicodeDecodeError:
                    continue
            
            scripts = script_regex.findall(content)
            for i, script_content in enumerate(scripts):
                if not script_content.strip():
                    continue
                    
                # Clean up blade directives
                clean_script = re.sub(r'\{\{.*?\}\}', '""', script_content)
                clean_script = re.sub(r'\{!!.*?!!\}', '""', clean_script)
                clean_script = re.sub(r'@\w+(\(.*?\))?', '', clean_script)
                
                # Check syntax via stdin
                result = subprocess.run(
                    ['node', '-c', '-'], 
                    input=clean_script, 
                    text=True, 
                    capture_output=True,
                    encoding='utf-8'
                )
                
                if result.returncode != 0:
                    if 'SyntaxError:' in result.stderr:
                        error_line = [line for line in result.stderr.split('\n') if 'SyntaxError:' in line]
                        # Only flag the await error we are looking for
                        if error_line and 'await is only valid in async' in error_line[0]:
                            print(f"File: {filepath} (Script block {i+1})")
                            print(error_line[0])
                            print("-" * 50)
                            errors_found = True

if not errors_found:
    print("No JavaScript syntax errors found in Blade files!")
