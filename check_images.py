import re

file_path = "resources/views/filament/pages/help-page.blade.php"
with open(file_path, "r") as f:
    content = f.read()

images = re.findall(r'<img src="\{\{ asset\(\'images/guide/([^\']+)\'\) \}\}"', content)
print(f"Total images found: {len(images)}")
print(images)
