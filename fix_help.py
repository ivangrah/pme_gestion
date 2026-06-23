from bs4 import BeautifulSoup

with open("resources/views/filament/pages/help-page.blade.php", "r") as f:
    html = f.read()

# I will find all the block divs: class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden"
# But wait, BeautifulSoup might mess up Laravel Blade syntax (like {{ asset(...) }} or @click).
# It's better to use regex on the raw text.

import re
# Remove the <div x-show="activeTab === '...'" x-transition style="display: none;" class="space-y-8">
html = re.sub(r'<div x-show="activeTab === \'[^\']+\'" x-transition style="display: none;" class="space-y-8">', '', html)
html = re.sub(r'<div x-show="activeTab === \'demarrage\'" class="space-y-8">', '', html)

# We removed 5 opening divs. We need to remove 5 closing </div> tags.
# Those closing tags were right before the next x-show div or before <!-- Scénarios Pratiques -->
# This is tricky.
