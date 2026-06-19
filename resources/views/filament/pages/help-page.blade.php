<x-filament-panels::page>
    <style>
        .guide-section { animation: fadeIn 0.5s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>

    <div class="space-y-8 max-w-4xl mx-auto guide-section">
        
        <!-- Intro -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-8 text-center">
            <h1 class="text-3xl font-extrabold text-primary-600 dark:text-primary-400 mb-4">📘 Mon Premier Guide : Le logiciel de la boutique</h1>
            <p class="text-lg text-gray-600 dark:text-gray-300">Ce manuel a été écrit spécialement pour vous. Il n'y a pas besoin d'être un génie de l'informatique pour s'en servir. Si vous savez lire ce texte et cliquer avec une souris, <strong>vous saurez utiliser ce logiciel parfaitement.</strong></p>
        </div>

        <!-- Dictionnaire -->
        <div class="bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-gray-800 dark:to-gray-800 rounded-2xl p-8 border border-indigo-100 dark:border-gray-700 shadow-sm">
            <h2 class="text-2xl font-bold text-indigo-900 dark:text-indigo-400 mb-6 flex items-center gap-3">
                <span class="bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400 p-2 rounded-lg">📖</span> 
                Petit Dictionnaire (Pour bien se comprendre)
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white dark:bg-gray-900 p-5 rounded-xl shadow-sm">
                    <h3 class="font-bold text-lg mb-2 dark:text-white">🖥️ L'Écran (ou l'Interface)</h3>
                    <p class="text-gray-600 dark:text-gray-400">C'est ce que vous voyez devant vous sur l'ordinateur.</p>
                </div>
                <div class="bg-white dark:bg-gray-900 p-5 rounded-xl shadow-sm">
                    <h3 class="font-bold text-lg mb-2 dark:text-white">📑 Le Menu (à gauche)</h3>
                    <p class="text-gray-600 dark:text-gray-400">C'est une liste de mots sur le côté gauche. C'est comme le sommaire d'un livre. On clique sur un mot pour changer de page.</p>
                </div>
                <div class="bg-white dark:bg-gray-900 p-5 rounded-xl shadow-sm">
                    <h3 class="font-bold text-lg mb-2 dark:text-white">🔘 Un Bouton</h3>
                    <p class="text-gray-600 dark:text-gray-400">C'est un petit bloc coloré (souvent bleu ou vert) avec un mot dessus comme "Créer". On clique dessus pour dire à l'ordinateur de faire l'action.</p>
                </div>
                <div class="bg-white dark:bg-gray-900 p-5 rounded-xl shadow-sm">
                    <h3 class="font-bold text-lg mb-2 dark:text-white">⌨️ Un Champ de texte</h3>
                    <p class="text-gray-600 dark:text-gray-400">C'est un petit rectangle blanc vide. Quand vous cliquez dedans, vous pouvez utiliser votre clavier pour y taper un mot ou un chiffre.</p>
                </div>
            </div>
        </div>

        <!-- Démarrage Rapide -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-indigo-600 p-6 text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                    <span class="text-3xl">🎬</span> Scénario de Démarrage Rapide : Vos 30 premières minutes
                </h2>
                <p class="opacity-90 mt-2">Vous venez d'ouvrir le logiciel pour la première fois ? Suivez ces 4 étapes simples.</p>
            </div>
            <div class="p-8 space-y-6">
                <div class="border-l-4 border-indigo-500 pl-4">
                    <h3 class="font-bold text-lg text-indigo-900 dark:text-indigo-400 mb-1">🚀 Étape 1 : Créer une catégorie de marchandises</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">Allez sur <strong>Catégories</strong> (sous <em>Catalogue</em>) à gauche. Cliquez sur <strong>Créer</strong>, écrivez par exemple <code>Boissons</code> et enregistrez.</p>
                </div>
                <div class="border-l-4 border-indigo-500 pl-4">
                    <h3 class="font-bold text-lg text-indigo-900 dark:text-indigo-400 mb-1">📦 Étape 2 : Enregistrer votre premier produit</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">Allez sur <strong>Produits</strong>. Cliquez sur <strong>Créer</strong>. Remplissez le Code Article (ex: <code>EAU001</code>), le nom (ex: <code>Bouteille d'eau 1.5L</code>), le Prix d'Achat (ex: <code>300</code>) et le Prix de Vente (ex: <code>500</code>). Enregistrez.</p>
                </div>
                <div class="border-l-4 border-indigo-500 pl-4">
                    <h3 class="font-bold text-lg text-indigo-900 dark:text-indigo-400 mb-1">🏭 Étape 3 : Remplir le stock</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">Allez sur <strong>Fournisseurs</strong>, créez votre premier livreur. Ensuite, allez sur <strong>Approvisionnements</strong>, cliquez sur <strong>Créer</strong>, choisissez le fournisseur, ajoutez le produit créé et écrivez la quantité reçue (ex: <code>120</code> bouteilles). Enregistrez.</p>
                </div>
                <div class="border-l-4 border-indigo-500 pl-4">
                    <h3 class="font-bold text-lg text-indigo-900 dark:text-indigo-400 mb-1">💵 Étape 4 : Ouvrir la caisse et vendre</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">Allez sur <strong>Sessions de Caisse</strong>, cliquez sur <strong>Créer</strong>, mettez votre monnaie de départ (ex: <code>2000</code>) et enregistrez. Allez ensuite sur <strong>Enregistrer une Vente</strong>, ajoutez 2 bouteilles d'eau, et encaissez le paiement !</p>
                </div>
            </div>
        </div>

        <!-- Qui fait quoi -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="p-8">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">👥 Qui fait quoi dans la boutique ?</h2>
                <p class="text-gray-600 dark:text-gray-300 mb-6">Le grand patron a donné une "clé" différente à chaque travailleur. L'ordinateur vous reconnaîtra quand vous mettrez votre mot de passe secret.</p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="p-4 bg-emerald-50 dark:bg-emerald-900/20 rounded-xl border border-emerald-100 dark:border-emerald-800">
                        <div class="text-3xl mb-2">💵</div>
                        <h3 class="font-bold text-emerald-800 dark:text-emerald-400 mb-2">Le Caissier</h3>
                        <p class="text-sm text-emerald-700 dark:text-emerald-300">Il s'occupe uniquement des clients, de vendre et de garder l'argent.</p>
                    </div>
                    <div class="p-4 bg-amber-50 dark:bg-amber-900/20 rounded-xl border border-amber-100 dark:border-amber-800">
                        <div class="text-3xl mb-2">📦</div>
                        <h3 class="font-bold text-amber-800 dark:text-amber-400 mb-2">Le Magasinier</h3>
                        <p class="text-sm text-amber-700 dark:text-amber-300">Il s'occupe de compter les boîtes, de ranger la marchandise et de signaler la casse.</p>
                    </div>
                    <div class="p-4 bg-blue-50 dark:bg-blue-900/20 rounded-xl border border-blue-100 dark:border-blue-800">
                        <div class="text-3xl mb-2">👔</div>
                        <h3 class="font-bold text-blue-800 dark:text-blue-400 mb-2">Le Gérant</h3>
                        <p class="text-sm text-blue-700 dark:text-blue-300">Il surveille, achète chez les fournisseurs et autorise les crédits aux bons clients.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Journée Type -->
        <div class="bg-gradient-to-r from-teal-50 to-emerald-50 dark:from-gray-800 dark:to-gray-800 rounded-2xl p-8 border border-teal-100 dark:border-gray-700 shadow-sm">
            <h2 class="text-2xl font-bold text-teal-900 dark:text-teal-400 mb-6 flex items-center gap-3">
                <span class="bg-teal-100 dark:bg-teal-900/50 text-teal-600 dark:text-teal-400 p-2 rounded-lg">📅</span> 
                Une Journée Type : Qui fait quoi du Matin au Soir ?
            </h2>
            <div class="space-y-6">
                <div class="bg-white dark:bg-gray-900 p-6 rounded-xl shadow-sm">
                    <h3 class="font-bold text-lg mb-2 text-teal-800 dark:text-teal-400">🌅 Le Matin : L'ouverture</h3>
                    <ul class="list-disc list-inside space-y-2 text-sm text-gray-600 dark:text-gray-400">
                        <li><strong>Le Propriétaire :</strong> Allume le logiciel et vérifie sur le tableau de bord s'il y a des alertes de rupture de stock (en rouge).</li>
                        <li><strong>Le Caissier :</strong> Ouvre sa session de caisse en indiquant son argent de départ physique.</li>
                        <li><strong>Le Magasinier :</strong> Fait un contrôle visuel des rayons.</li>
                    </ul>
                </div>
                <div class="bg-white dark:bg-gray-900 p-6 rounded-xl shadow-sm">
                    <h3 class="font-bold text-lg mb-2 text-teal-800 dark:text-teal-400">☀️ La Journée : L'activité</h3>
                    <ul class="list-disc list-inside space-y-2 text-sm text-gray-600 dark:text-gray-400">
                        <li><strong>Ventes :</strong> Le caissier enregistre les articles sur l'ordinateur à chaque achat de client.</li>
                        <li><strong>Livraison :</strong> Le magasinier compte la marchandise déchargée, et le gérant l'enregistre dans <em>Approvisionnements</em> pour mettre le stock à jour.</li>
                        <li><strong>Casse :</strong> Le magasinier signale tout produit endommagé dans <em>Mouvements de Stocks</em> sous le motif "Perte / Avarie".</li>
                    </ul>
                </div>
                <div class="bg-white dark:bg-gray-900 p-6 rounded-xl shadow-sm">
                    <h3 class="font-bold text-lg mb-2 text-teal-800 dark:text-teal-400">🌃 Le Soir : La fermeture</h3>
                    <ul class="list-disc list-inside space-y-2 text-sm text-gray-600 dark:text-gray-400">
                        <li><strong>Le Caissier :</strong> Compte toute la monnaie physique de son tiroir-caisse et ferme sa session de caisse en tapant cette somme.</li>
                        <li><strong>Le Propriétaire :</strong> Vérifie la session pour voir s'il y a des écarts, consulte le bénéfice net et reçoit le rapport résumé automatique.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Caissier -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-emerald-500 p-6 text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                    <span class="text-3xl">💵</span> PARTIE 1 : Le guide du Caissier
                </h2>
                <p class="opacity-90 mt-2">Votre travail est de vendre et d'encaisser l'argent.</p>
            </div>
            <div class="p-8 space-y-8">
                <div>
                    <h3 class="text-xl font-bold text-emerald-600 dark:text-emerald-400 mb-3 flex items-center gap-2"><span>🌅</span> Le Matin : Ouvrir la boutique</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-3">Vous ne pouvez pas vendre si l'ordinateur ne sait pas combien de monnaie vous avez pour commencer.</p>
                    <ol class="list-decimal list-outside space-y-3 text-gray-700 dark:text-gray-300 ml-5">
                        <li>Dans le Menu à gauche, cliquez sur <strong>Sessions de Caisse</strong>.</li>
                        <li>Cherchez le gros bouton <strong>Créer</strong> et cliquez dessus.</li>
                        <li>Comptez l'argent physique que vous avez dans votre tiroir-caisse pour la monnaie (ex: 5000 FCFA). Tapez <code>5000</code>.</li>
                        <li>Cliquez sur le bouton <strong>Enregistrer</strong>.</li>
                    </ol>
                </div>
                <hr class="border-gray-100 dark:border-gray-700">
                <div>
                    <h3 class="text-xl font-bold text-emerald-600 dark:text-emerald-400 mb-3 flex items-center gap-2"><span>🛍️</span> La Journée : Un client veut acheter</h3>
                    <ol class="list-decimal list-outside space-y-3 text-gray-700 dark:text-gray-300 ml-5">
                        <li>Cliquez sur <strong>Enregistrer une Vente</strong> (dans le menu à gauche).</li>
                        <li><strong>Pour qui ?</strong> Si c'est un passant, ne touchez à rien. Si c'est un habitué, tapez son nom dans la case "Client".</li>
                        <li><strong>Que veut-il ?</strong> Cliquez sur le bouton <strong>Ajouter un article</strong>. Choisissez la marchandise, et tapez la Quantité qu'il prend. L'ordinateur calcule le prix total tout seul. Ne calculez rien dans votre tête !</li>
                        <li><strong>Le paiement :</strong> Choisissez s'il paie en <em>Espèces</em>, <em>Mobile Money</em> ou <em>Carte</em>. Ensuite, tapez combien d'argent il vous a donné dans vos mains. L'ordinateur écrira en gros : <em>"Monnaie à rendre..."</em> pour vous aider.</li>
                        <li>Cliquez sur le bouton <strong>Créer</strong>. La vente est finie et enregistrée !</li>
                    </ol>
                </div>
                <hr class="border-gray-100 dark:border-gray-700">
                <div>
                    <h3 class="text-xl font-bold text-emerald-600 dark:text-emerald-400 mb-3 flex items-center gap-2"><span>🌃</span> Le Soir : Finir la journée</h3>
                    <ol class="list-decimal list-outside space-y-3 text-gray-700 dark:text-gray-300 ml-5">
                        <li>Retournez dans <strong>Sessions de Caisse</strong>.</li>
                        <li>Cliquez sur votre journée (elle est marquée comme "Ouverte").</li>
                        <li>Videz votre tiroir sur la table et comptez tous les billets et pièces. Tapez ce total exact dans la case <strong>Fond de caisse final</strong>.</li>
                        <li>Changez l'état pour mettre <strong>FERME</strong>.</li>
                        <li>Cliquez sur <strong>Enregistrer</strong>. L'ordinateur vérifiera tout seul si vous n'avez pas fait d'erreur de rendu de monnaie dans la journée !</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Magasinier -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-amber-500 p-6 text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                    <span class="text-3xl">📦</span> PARTIE 2 : Le guide du Magasinier
                </h2>
                <p class="opacity-90 mt-2">Votre travail est de ranger et compter les cartons. Vous ne touchez pas à l'argent.</p>
            </div>
            <div class="p-8">
                <p class="text-gray-700 dark:text-gray-300 mb-5">Allez dans le menu à gauche et cliquez sur <strong>Mouvement de Stocks</strong>, puis sur le bouton <strong>Créer</strong>. L'ordinateur vous demandera ce que vous voulez faire :</p>
                <div class="space-y-4">
                    <div class="flex gap-4 items-start p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                        <span class="text-3xl text-amber-500">📥</span>
                        <div>
                            <strong class="dark:text-white block mb-1">Ranger un nouvel arrivage (Ajustement Inventaire) :</strong>
                            <span class="text-gray-600 dark:text-gray-400">Vous ajoutez les nouveaux cartons sur l'ordinateur pour qu'on sache qu'ils sont bien arrivés dans la réserve.</span>
                        </div>
                    </div>
                    <div class="flex gap-4 items-start p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                        <span class="text-3xl text-red-500">💥</span>
                        <div>
                            <strong class="dark:text-white block mb-1">Signaler un accident (Perte / Avarie) :</strong>
                            <span class="text-gray-600 dark:text-gray-400">Une bouteille de jus s'est cassée ? Vous dites à l'ordinateur d'enlever cette bouteille car on ne pourra plus la vendre.</span>
                        </div>
                    </div>
                    <div class="flex gap-4 items-start p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                        <span class="text-3xl text-blue-500">🚚</span>
                        <div>
                            <strong class="dark:text-white block mb-1">Déplacer des choses (Transfert) :</strong>
                            <span class="text-gray-600 dark:text-gray-400">Vous prenez 10 paquets de sucre du Grand Entrepôt pour les mettre sur les étagères de la Boutique.</span>
                        </div>
                    </div>
                </div>
                <div class="mt-8 bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 p-5 rounded-r-lg">
                    <p class="text-red-700 dark:text-red-400 font-bold flex items-center gap-2 mb-2">
                        <span class="text-xl">⚠️</span> Un détail très important !
                    </p>
                    <p class="text-red-600 dark:text-red-300">Quand vous cliquez sur "Enregistrer", l'ordinateur retient votre action pour toujours. Si vous vous trompez (vous avez écrit 50 au lieu de 5), <strong>vous ne pouvez pas effacer avec un bouton "Supprimer"</strong>. Vous devrez refaire une nouvelle action pour enlever les 45 en trop. C'est fait exprès pour empêcher les fraudes dans les magasins !</p>
                </div>
            </div>
        </div>

        <!-- Gérant -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-blue-600 p-6 text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                    <span class="text-3xl">👔</span> PARTIE 3 : Le guide du Gérant
                </h2>
                <p class="opacity-90 mt-2">Vous êtes le chef de la boutique. Voici vos super-pouvoirs de gestionnaire.</p>
            </div>
            <div class="p-8 space-y-8">
                <div>
                    <h3 class="text-xl font-bold text-blue-600 dark:text-blue-400 mb-3 flex items-center gap-2"><span>🤝</span> Autoriser un crédit à un client fidèle</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-3">Le caissier n'a pas le droit de faire crédit de lui-même. C'est vous qui décidez.</p>
                    <ol class="list-decimal list-outside space-y-3 text-gray-700 dark:text-gray-300 ml-5">
                        <li>Allez dans le menu <strong>Clients</strong> (à gauche) et ouvrez la page du client.</li>
                        <li>Dans la case "Type de client", choisissez <strong>Achat en crédit</strong>.</li>
                        <li>L'ordinateur va afficher une case "Plafond". Tapez la limite d'argent que le client ne doit pas dépasser (ex: <code>50000</code>).</li>
                        <li>Cliquez sur <strong>Enregistrer</strong>. Désormais, ce client pourra payer plus tard à la caisse en toute sécurité.</li>
                    </ol>
                </div>
                <hr class="border-gray-100 dark:border-gray-700">
                <div>
                    <h3 class="text-xl font-bold text-blue-600 dark:text-blue-400 mb-3 flex items-center gap-2"><span>💰</span> Quand un client revient payer sa dette</h3>
                    <ol class="list-decimal list-outside space-y-3 text-gray-700 dark:text-gray-300 ml-5">
                        <li>Allez dans le menu <strong>Clients</strong>. Vous verrez le nom du client avec le montant de sa dette écrit en rouge.</li>
                        <li>Cliquez sur le bouton vert <strong>Régler Crédit</strong> situé sur la même ligne que son nom.</li>
                        <li>S'il vous donne un billet de 10 000 FCFA, tapez <code>10000</code> et validez. L'ordinateur effacera cette somme de sa dette tout seul.</li>
                    </ol>
                </div>
                <hr class="border-gray-100 dark:border-gray-700">
                <div>
                    <h3 class="text-xl font-bold text-blue-600 dark:text-blue-400 mb-3 flex items-center gap-2"><span>🛒</span> Enregistrer un gros achat chez le fournisseur</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-3">Le camion de marchandise est là. Il faut l'enregistrer.</p>
                    <ol class="list-decimal list-outside space-y-3 text-gray-700 dark:text-gray-300 ml-5">
                        <li>Allez dans le menu <strong>Approvisionnements</strong> et cliquez sur <strong>Créer</strong>.</li>
                        <li>Choisissez le nom de l'usine ou du vendeur (Le fournisseur). Entrez la liste de ce que vous avez acheté.</li>
                        <li><strong>Avez-vous déjà payé le fournisseur ?</strong> 
                            <ul class="list-disc list-inside mt-2 text-gray-600 dark:text-gray-400">
                                <li>Si OUI, tapez l'argent exact que vous lui avez donné.</li>
                                <li>Si NON (il vous fait crédit), tapez <code>0</code>. L'ordinateur se souviendra que vous lui devez de l'argent.</li>
                            </ul>
                        </li>
                        <li>Cliquez sur <strong>Enregistrer</strong>. Magie : Toute la marchandise va aller se ranger toute seule dans l'ordinateur du magasinier !</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Personnaliser l'Application -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-blue-700 p-6 text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                    <span class="text-3xl">⚙️</span> PARTIE 4 : Personnaliser l'Application (Logo, Adresse et Rapports)
                </h2>
                <p class="opacity-90 mt-2">Configurez la boutique à votre image depuis le menu Paramètres.</p>
            </div>
            <div class="p-8 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-slate-50 dark:bg-gray-750 p-5 rounded-xl">
                        <span class="text-3xl block mb-3">🖼️</span>
                        <h3 class="font-bold text-lg mb-2 dark:text-white">Votre Logo</h3>
                        <p class="text-xs text-gray-600 dark:text-gray-400">Téléversez le logo de votre commerce dans la zone dédiée. Il s'affichera directement en haut de toutes vos factures.</p>
                    </div>
                    <div class="bg-slate-50 dark:bg-gray-750 p-5 rounded-xl">
                        <span class="text-3xl block mb-3">💵</span>
                        <h3 class="font-bold text-lg mb-2 dark:text-white">Monnaie & Taxes</h3>
                        <p class="text-xs text-gray-600 dark:text-gray-400">Configurez votre devise ($, €, FCFA) et votre taux de TVA par défaut (ex: 18%) selon votre réglementation locale.</p>
                    </div>
                    <div class="bg-slate-50 dark:bg-gray-750 p-5 rounded-xl">
                        <span class="text-3xl block mb-3">📧</span>
                        <h3 class="font-bold text-lg mb-2 dark:text-white">Rapports Journaliers</h3>
                        <p class="text-xs text-gray-600 dark:text-gray-400">Activez les bilans automatiques tous les soirs par E-mail, WhatsApp ou les deux, vers le destinataire de votre choix.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ -->
        <div class="bg-slate-800 dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-700 overflow-hidden text-white">
            <div class="p-8">
                <h2 class="text-2xl font-bold mb-8 flex items-center gap-3 text-slate-100">
                    <span class="text-3xl">❓</span> Les questions qui font peur (Foire Aux Questions)
                </h2>
                
                <div class="space-y-4">
                    <div x-data="{ expanded: false }" class="border border-slate-600/50 rounded-xl overflow-hidden transition-all duration-200">
                        <button @click="expanded = !expanded" class="w-full text-left p-5 bg-slate-700/30 hover:bg-slate-700/60 flex justify-between items-center font-bold text-lg">
                            "Que se passe-t-il si je clique sur le mauvais bouton ?"
                            <span x-show="!expanded" class="text-2xl text-slate-400">+</span>
                            <span x-show="expanded" class="text-2xl text-slate-400">-</span>
                        </button>
                        <div x-show="expanded" class="p-5 bg-slate-800/80 text-slate-300 text-lg leading-relaxed" x-collapse>
                            <strong>Rassurez-vous, l'ordinateur ne va pas exploser !</strong> Si vous faites une erreur, il vous affichera un message en rouge pour vous dire par exemple "Attention, vous avez oublié de remplir cette case". Prenez juste le temps de lire le message tranquillement et corrigez.
                        </div>
                    </div>

                    <div x-data="{ expanded: false }" class="border border-slate-600/50 rounded-xl overflow-hidden transition-all duration-200">
                        <button @click="expanded = !expanded" class="w-full text-left p-5 bg-slate-700/30 hover:bg-slate-700/60 flex justify-between items-center font-bold text-lg">
                            "Est-ce que quelqu'un peut fouiller dans mon compte ?"
                            <span x-show="!expanded" class="text-2xl text-slate-400">+</span>
                            <span x-show="expanded" class="text-2xl text-slate-400">-</span>
                        </button>
                        <div x-show="expanded" class="p-5 bg-slate-800/80 text-slate-300 text-lg leading-relaxed" x-collapse>
                            <strong>Absolument pas.</strong> À chaque fois que vous partez et que vous fermez la page Internet, le logiciel se verrouille comme un coffre-fort. Quand vous reviendrez, il vous obligera à remettre votre mot de passe secret. Personne d'autre ne peut vendre à votre place avec votre nom.
                        </div>
                    </div>

                    <div x-data="{ expanded: false }" class="border border-slate-600/50 rounded-xl overflow-hidden transition-all duration-200">
                        <button @click="expanded = !expanded" class="w-full text-left p-5 bg-slate-700/30 hover:bg-slate-700/60 flex justify-between items-center font-bold text-lg">
                            "J'ai oublié mon mot de passe secret, c'est grave ?"
                            <span x-show="!expanded" class="text-2xl text-slate-400">+</span>
                            <span x-show="expanded" class="text-2xl text-slate-400">-</span>
                        </button>
                        <div x-show="expanded" class="p-5 bg-slate-800/80 text-slate-300 text-lg leading-relaxed" x-collapse>
                            <strong>Pas du tout.</strong> C'est très courant. Sur la toute première page de l'ordinateur, il y a écrit "Mot de passe oublié ?". Cliquez dessus, mettez votre adresse email, et l'ordinateur vous enverra un courrier avec un lien bleu pour vous aider à choisir un nouveau mot de passe facilement.
                        </div>
                    </div>

                    <div x-data="{ expanded: false }" class="border border-slate-600/50 rounded-xl overflow-hidden transition-all duration-200">
                        <button @click="expanded = !expanded" class="w-full text-left p-5 bg-slate-700/30 hover:bg-slate-700/60 flex justify-between items-center font-bold text-lg">
                            "Un client a changé d'avis. Comment je supprime sa facture ?"
                            <span x-show="!expanded" class="text-2xl text-slate-400">+</span>
                            <span x-show="expanded" class="text-2xl text-slate-400">-</span>
                        </button>
                        <div x-show="expanded" class="p-5 bg-slate-800/80 text-slate-300 text-lg leading-relaxed" x-collapse>
                            <strong>Le Caissier n'a pas le droit de déchirer une facture.</strong> Il faut appeler le Gérant. Le Gérant ira sur l'ordinateur et cliquera sur un bouton appelé "Générer Avoir". L'ordinateur s'occupera tout seul d'annuler la vente, de rembourser la somme et de remettre virtuellement les produits en rayon. C'est fait pour que l'argent soit toujours protégé.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center pb-12 pt-8">
            <p class="text-gray-500 dark:text-gray-400 text-xl font-medium">✨ Lisez ce guide calmement, essayez de cliquer sans avoir peur, et vous verrez : dans deux jours, vous serez un vrai professionnel !</p>
        </div>

    </div>
</x-filament-panels::page>
