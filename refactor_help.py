import re

file_path = "resources/views/filament/pages/help-page.blade.php"
with open(file_path, "r") as f:
    content = f.read()

parts_split = re.split(r'<!-- Visite Guidée : Partie \d+ -->', content)
preamble = parts_split[0]
blocks_content = content[len(preamble):]

block_matches = list(re.finditer(r'<!-- Visite Guidée : Partie (\d+) -->', content))

parsed_blocks = []
for i in range(len(block_matches)):
    start_idx = block_matches[i].end()
    part_num = int(block_matches[i].group(1))
    
    if i + 1 < len(block_matches):
        end_idx = block_matches[i+1].start()
    else:
        end_match = re.search(r'<!-- Démarrage Rapide -->', content[start_idx:])
        if end_match:
            end_idx = start_idx + end_match.start()
        else:
            end_idx = len(content)
            
    block_html = content[start_idx:end_idx].strip()
    
    block_html = re.sub(r'<span class="text-3xl">.*?</span>', '', block_html)
    
    block_html = re.sub(r'bg-[a-z]+-[56]00', 'bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700', block_html)
    block_html = re.sub(r'p-6 text-white', 'p-6 text-gray-900 dark:text-white', block_html)
    block_html = re.sub(r'bg-[a-z]+-100 dark:bg-[a-z]+-900/50', 'bg-primary-100 dark:bg-primary-900/50', block_html)
    block_html = re.sub(r'text-[a-z]+-600 dark:text-[a-z]+-400', 'text-primary-600 dark:text-primary-400', block_html)
    block_html = re.sub(r'text-[a-z]+-800 dark:text-[a-z]+-400', 'text-gray-800 dark:text-gray-200', block_html)
    
    parsed_blocks.append({'num': part_num, 'html': block_html})

tabs_html = {
    'demarrage': [],
    'catalogue': [],
    'ventes': [],
    'caisse': []
}

for b in parsed_blocks:
    num = b['num']
    if num in [1, 2, 3, 4, 30, 31, 32]:
        tabs_html['demarrage'].append(b['html'])
    elif num in [5, 6, 7, 8, 9, 10, 11, 12, 19, 20, 21]:
        tabs_html['catalogue'].append(b['html'])
    elif num in [13, 14, 15, 16, 17, 18, 22, 23, 24, 25, 26, 27]:
        tabs_html['ventes'].append(b['html'])
    elif num in [28, 29]:
        tabs_html['caisse'].append(b['html'])
    else:
        tabs_html['demarrage'].append(b['html'])

tabs_ui = """        <div x-data="{ activeTab: 'demarrage' }" class="space-y-6">
            <div class="flex flex-wrap gap-2 rounded-xl bg-gray-100 dark:bg-gray-800 p-2">
                <button @click="activeTab = 'demarrage'" :class="{'bg-white dark:bg-gray-700 shadow text-primary-600 dark:text-primary-400 font-bold': activeTab === 'demarrage', 'text-gray-600 hover:text-gray-800 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 font-medium': activeTab !== 'demarrage'}" class="flex-1 min-w-[150px] rounded-lg py-2.5 text-sm leading-5 transition-all duration-200">
                    Démarrage & Paramètres
                </button>
                <button @click="activeTab = 'catalogue'" :class="{'bg-white dark:bg-gray-700 shadow text-primary-600 dark:text-primary-400 font-bold': activeTab === 'catalogue', 'text-gray-600 hover:text-gray-800 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 font-medium': activeTab !== 'catalogue'}" class="flex-1 min-w-[150px] rounded-lg py-2.5 text-sm leading-5 transition-all duration-200">
                    Catalogue & Stocks
                </button>
                <button @click="activeTab = 'ventes'" :class="{'bg-white dark:bg-gray-700 shadow text-primary-600 dark:text-primary-400 font-bold': activeTab === 'ventes', 'text-gray-600 hover:text-gray-800 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 font-medium': activeTab !== 'ventes'}" class="flex-1 min-w-[150px] rounded-lg py-2.5 text-sm leading-5 transition-all duration-200">
                    Tiers & Ventes
                </button>
                <button @click="activeTab = 'caisse'" :class="{'bg-white dark:bg-gray-700 shadow text-primary-600 dark:text-primary-400 font-bold': activeTab === 'caisse', 'text-gray-600 hover:text-gray-800 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 font-medium': activeTab !== 'caisse'}" class="flex-1 min-w-[150px] rounded-lg py-2.5 text-sm leading-5 transition-all duration-200">
                    Caisse & Sessions
                </button>
                <button @click="activeTab = 'scenarios'" :class="{'bg-primary-600 text-white shadow font-bold': activeTab === 'scenarios', 'text-gray-600 hover:text-gray-800 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 font-medium': activeTab !== 'scenarios'}" class="flex-1 min-w-[150px] rounded-lg py-2.5 text-sm leading-5 transition-all duration-200">
                    Scénarios Pratiques
                </button>
            </div>

            <div class="mt-4">
                <div x-show="activeTab === 'demarrage'" x-transition class="space-y-8">
"""
for html in tabs_html['demarrage']:
    tabs_ui += f"                    <div>{html}</div>\n"

tabs_ui += """                </div>
                
                <div x-show="activeTab === 'catalogue'" x-transition style="display: none;" class="space-y-8">
"""
for html in tabs_html['catalogue']:
    tabs_ui += f"                    <div>{html}</div>\n"

tabs_ui += """                </div>

                <div x-show="activeTab === 'ventes'" x-transition style="display: none;" class="space-y-8">
"""
for html in tabs_html['ventes']:
    tabs_ui += f"                    <div>{html}</div>\n"

tabs_ui += """                </div>

                <div x-show="activeTab === 'caisse'" x-transition style="display: none;" class="space-y-8">
"""
for html in tabs_html['caisse']:
    tabs_ui += f"                    <div>{html}</div>\n"

tabs_ui += """                </div>

                <div x-show="activeTab === 'scenarios'" x-transition style="display: none;" class="space-y-8">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                        <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-6 text-gray-900 dark:text-white">
                            <h2 class="text-2xl font-bold flex items-center gap-3">
                                Scénarios & Cas Pratiques
                            </h2>
                            <p class="opacity-90 mt-2">Solutions rapides aux situations courantes rencontrées par les employés.</p>
                        </div>
                        <div class="p-8 space-y-6">
                            
                            <div class="space-y-6">
                                <div class="bg-gray-50 dark:bg-gray-900/50 p-6 rounded-xl border border-gray-200 dark:border-gray-700">
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">1. Un client souhaite régler une ancienne dette</h3>
                                    <p class="text-gray-700 dark:text-gray-300 mb-4"><strong>Situation :</strong> Un client régulier qui avait acheté à crédit revient pour payer tout ou une partie de ce qu'il doit.</p>
                                    <div class="bg-white dark:bg-gray-800 p-4 rounded-lg border border-gray-100 dark:border-gray-700">
                                        <p class="font-medium mb-2 text-primary-600 dark:text-primary-400">Solution :</p>
                                        <ol class="list-decimal pl-5 space-y-2 text-gray-600 dark:text-gray-400">
                                            <li>Allez dans le menu <strong>Tiers & Crédits > Clients</strong>.</li>
                                            <li>Recherchez le client concerné et cliquez sur le bouton <strong>"Voir"</strong> sur sa ligne.</li>
                                            <li>Dans sa fiche, repérez la section <strong>"Effectuer un paiement"</strong>.</li>
                                            <li>Saisissez le montant exact qu'il vous remet et validez. Sa dette totale sera automatiquement réduite !</li>
                                        </ol>
                                    </div>
                                </div>

                                <div class="bg-gray-50 dark:bg-gray-900/50 p-6 rounded-xl border border-gray-200 dark:border-gray-700">
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">2. Écart dans la caisse à la fermeture</h3>
                                    <p class="text-gray-700 dark:text-gray-300 mb-4"><strong>Situation :</strong> En fin de journée, l'argent compté dans le tiroir ne correspond pas au "Solde Attendu" indiqué par le système.</p>
                                    <div class="bg-white dark:bg-gray-800 p-4 rounded-lg border border-gray-100 dark:border-gray-700">
                                        <p class="font-medium mb-2 text-primary-600 dark:text-primary-400">Solution :</p>
                                        <ol class="list-decimal pl-5 space-y-2 text-gray-600 dark:text-gray-400">
                                            <li>Ne paniquez pas. Allez dans <strong>Ventes > Historique des Ventes</strong>.</li>
                                            <li>Vérifiez les dernières transactions. Avez-vous oublié de valider une vente ? Avez-vous sélectionné "Espèces" alors que le client a payé par "Mobile Money" ?</li>
                                            <li>Si l'erreur vient d'un retour client non enregistré, générez un <strong>Avoir</strong> sur la facture concernée.</li>
                                            <li>Si l'écart est réel (erreur de rendu de monnaie), lors de la clôture de session, saisissez l'argent réellement compté dans <strong>"Solde Déclaré"</strong>. Le système notera l'écart.</li>
                                        </ol>
                                    </div>
                                </div>

                                <div class="bg-gray-50 dark:bg-gray-900/50 p-6 rounded-xl border border-gray-200 dark:border-gray-700">
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">3. Retour de marchandise par un client</h3>
                                    <p class="text-gray-700 dark:text-gray-300 mb-4"><strong>Situation :</strong> Un client ramène un article défectueux ou se rétracte et demande un remboursement.</p>
                                    <div class="bg-white dark:bg-gray-800 p-4 rounded-lg border border-gray-100 dark:border-gray-700">
                                        <p class="font-medium mb-2 text-primary-600 dark:text-primary-400">Solution :</p>
                                        <ol class="list-decimal pl-5 space-y-2 text-gray-600 dark:text-gray-400">
                                            <li>Demandez le reçu ou le nom du client.</li>
                                            <li>Allez dans <strong>Ventes > Historique des Ventes</strong> et retrouvez la facture.</li>
                                            <li>Cliquez sur le bouton <strong>"Générer Avoir"</strong> à droite de la ligne.</li>
                                            <li>Sélectionnez les articles retournés. Le stock sera automatiquement recrédité et le chiffre d'affaires ajusté !</li>
                                        </ol>
                                    </div>
                                </div>

                                <div class="bg-gray-50 dark:bg-gray-900/50 p-6 rounded-xl border border-gray-200 dark:border-gray-700">
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">4. Réception d'une nouvelle livraison fournisseur</h3>
                                    <p class="text-gray-700 dark:text-gray-300 mb-4"><strong>Situation :</strong> Le camion de livraison vient d'arriver avec de nouveaux cartons de marchandises.</p>
                                    <div class="bg-white dark:bg-gray-800 p-4 rounded-lg border border-gray-100 dark:border-gray-700">
                                        <p class="font-medium mb-2 text-primary-600 dark:text-primary-400">Solution :</p>
                                        <ol class="list-decimal pl-5 space-y-2 text-gray-600 dark:text-gray-400">
                                            <li>Ne modifiez pas les stocks manuellement produit par produit !</li>
                                            <li>Allez dans <strong>Approvisionnements</strong> et créez un nouvel enregistrement.</li>
                                            <li>Sélectionnez le Fournisseur, choisissez le Dépôt de destination, puis ajoutez tous les articles reçus avec leurs quantités.</li>
                                            <li>Enregistrez. Le système va mettre à jour vos stocks instantanément et calculer ce que vous devez au fournisseur.</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
"""

end_match = re.search(r'<!-- Démarrage Rapide -->', content)
tail = content[end_match.start():]

new_content = preamble + tabs_ui + '\n\n        ' + tail

with open("resources/views/filament/pages/help-page.blade.php", "w") as f:
    f.write(new_content)
