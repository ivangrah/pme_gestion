import re

file_path = "resources/views/filament/pages/help-page.blade.php"
with open(file_path, "r") as f:
    content = f.read()

# Preamble is before x-data
preamble_match = re.search(r'<div x-data="\{ activeTab: \'demarrage\' \}"', content)
preamble = content[:preamble_match.start()]

# Extract all blocks
block_matches = list(re.finditer(r'<!-- Visite Guidée : Partie \d+ -->', content))
blocks_html = []

for i in range(len(block_matches)):
    start_idx = block_matches[i].start()
    if i + 1 < len(block_matches):
        end_idx = block_matches[i+1].start()
    else:
        # Find the Scenarios part to mark the end of the last Visite Guidée block
        scenarios_match = re.search(r'Scénarios & Cas Pratiques', content[start_idx:])
        if scenarios_match:
            end_idx = start_idx + scenarios_match.start()
            # backtrack to the nearest </div> to not include scenario stuff in the last block
            end_idx = content.rfind('</div>', start_idx, end_idx)
        else:
            end_idx = len(content)
            
    block = content[start_idx:end_idx].strip()
    # remove the wrapping <div> added by my previous script
    if block.startswith('<div>') and block.endswith('</div>'):
        block = block[5:-6].strip()
    blocks_html.append(block)

# Extract Scenarios
scenarios_start = re.search(r'<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">[^<]*<div class="bg-gray-100', content)
scenarios_end = re.search(r'<!-- Démarrage Rapide -->', content)
scenarios_html = content[scenarios_start.start():scenarios_end.start()].strip()
# remove trailing divs that were closing the tabs
scenarios_html = re.sub(r'</div>\s*</div>\s*</div>\s*</div>\s*$', '', scenarios_html).strip()

# Tail
tail = content[scenarios_end.start():]

new_content = preamble + '\n'.join(blocks_html) + '\n\n<!-- Scénarios Pratiques -->\n' + scenarios_html + '\n\n' + tail

with open("resources/views/filament/pages/help-page.blade.php", "w") as f:
    f.write(new_content)
