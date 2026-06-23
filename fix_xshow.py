import re

with open("resources/views/filament/pages/help-page.blade.php", "r") as f:
    html = f.read()

# Replace all occurrences of `<div x-show="activeTab === 'something'" x-transition style="display: none;"` with `<div`
html = re.sub(r'<div x-show="activeTab === \'[^\']+\'" x-transition style="display: none;"', '<div', html)
html = re.sub(r'<div x-show="activeTab === \'demarrage\'"', '<div', html)

with open("resources/views/filament/pages/help-page.blade.php", "w") as f:
    f.write(html)
