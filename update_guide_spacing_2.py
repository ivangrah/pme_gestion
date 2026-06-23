import re

file_path = "resources/views/filament/pages/help-page.blade.php"

with open(file_path, "r") as f:
    content = f.read()

# Remove the explicit mb-8 I added to images previously
content = re.sub(r' mb-8"', '"', content)

# The container of the image and explanation has p-10 space-y-12. Let's change space-y-12 to space-y-[10px]
# This makes the gap between image and explanation exactly 10px
content = content.replace('p-10 space-y-12', 'p-6 space-y-[10px]')

# The parent container spacing for scenarios: currently space-y-8
# We will change it to space-y-[10px] if they meant the gap between scenario blocks
content = content.replace('space-y-8 max-w-4xl mx-auto guide-section', 'space-y-[20px] max-w-4xl mx-auto guide-section')

# The scenario header has p-8. We can make it tighter at the bottom
content = content.replace('p-8 text-gray-900 dark:text-white', 'p-4 px-6 text-gray-900 dark:text-white')

with open(file_path, "w") as f:
    f.write(content)

print("Spacing updated to 10px!")
