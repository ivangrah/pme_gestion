import re

file_path = "resources/views/filament/pages/help-page.blade.php"
with open(file_path, "r") as f:
    content = f.read()

# Replace p-8 space-y-6 with p-10 space-y-12
content = content.replace('class="p-8 space-y-6"', 'class="p-10 space-y-12"')

with open(file_path, "w") as f:
    f.write(content)
