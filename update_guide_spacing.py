import re
import sys

file_path = "resources/views/filament/pages/help-page.blade.php"

with open(file_path, "r") as f:
    content = f.read()

# Increase padding of the header blocks
content = content.replace('p-6 text-gray-900', 'p-8 text-gray-900')

# Increase padding and space of the description boxes
content = content.replace('space-y-4 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-6', 'space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10')

# Increase space between list items
content = content.replace('ul class="space-y-4 mt-4"', 'ul class="space-y-8 mt-6"')
content = content.replace('ul class="space-y-4 mt-6"', 'ul class="space-y-8 mt-6"')

# Add more margin to the images
content = re.sub(r'class="(w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700[^"]*)"', r'class="\1 mb-8"', content)

# Make the numbers/letters blocks bigger and spaced
content = content.replace('p-1.5 rounded-lg', 'p-3 rounded-xl shadow-sm text-lg')
content = content.replace('flex items-start gap-3', 'flex items-start gap-5')

with open(file_path, "w") as f:
    f.write(content)

print("Formatting updated!")
