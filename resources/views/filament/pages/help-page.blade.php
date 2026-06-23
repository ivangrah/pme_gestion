<x-filament-panels::page>
    <style>
        .guide-section { animation: fadeIn 0.5s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>

    <div class="space-y-[20px] max-w-4xl mx-auto guide-section">
        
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

                

<!-- Scénarios Pratiques -->
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     1. Découverte de l'écran principal (Le Tableau de Bord)
                </h2>
                <p class="opacity-90 mt-2">Voici ce que vous voyez lorsque vous vous connectez pour la première fois.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/1_dashboard.png') }}" alt="Aperçu du Tableau de bord" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Cet écran centralise toutes les informations clés de votre boutique. Voici comment il s'organise :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">1</span>
                            <div>
                                <strong class="dark:text-white block">Le Menu principal (barre sombre à gauche) :</strong> 
                                C'est votre outil de navigation. Il regroupe toutes les rubriques : configuration, gestion des utilisateurs, ventes, stocks, etc.
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">2</span>
                            <div>
                                <strong class="dark:text-white block">La barre supérieure (en vert ou gris selon le thème) :</strong> 
                                Elle affiche l'heure, le statut de votre session de caisse en cours (en vert si une caisse est ouverte), un sélecteur de thème (Glass/Minimal) pour changer l'apparence, et votre profil d'utilisateur.
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">3</span>
                            <div>
                                <strong class="dark:text-white block">La zone centrale :</strong> 
                                Elle vous souhaite la bienvenue et vous donne un résumé visuel et chiffré de votre activité (comme l'aperçu de vos revenus et l'évolution de vos ventes).
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     2. Personnalisez votre affichage (Les Thèmes)
                </h2>
                <p class="opacity-90 mt-2">Le logiciel s'adapte à vos préférences visuelles, de jour comme de nuit.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/2_theme_glass.png') }}" alt="Aperçu du Thème Glassmorphism Sombre" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Pour le confort de vos yeux, vous avez le contrôle total sur l'apparence :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Mode Jour / Mode Nuit :</strong> 
                                En haut à droite, utilisez l'icône "Lune" pour activer le mode sombre (comme sur l'image ci-dessus). C'est parfait pour la fin de journée !
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Style Minimal ou Glass :</strong> 
                                Dans la barre en haut, choisissez votre style. Le style <em>Minimal</em> est sobre et classique. Le style <em>Glassmorphism</em> (visible ici) est élégant avec des transparences "effet verre" et des lumières de fond.
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     3. Configuration de base (Les Paramètres)
                </h2>
                <p class="opacity-90 mt-2">Mettez la boutique à votre image avant de commencer à vendre.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/7_settings_dark.png') }}" alt="Aperçu de la page des Paramètres" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">La page des Paramètres (accessible depuis le menu de gauche sous "Configuration") est vitale :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Logo de l'entreprise :</strong> 
                                Cliquez ou déposez votre image ici. C'est ce logo qui s'imprimera automatiquement sur tous les tickets de caisse et reçus de vos clients !
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Coordonnées :</strong> 
                                Nom de l'entreprise, téléphone et adresse. Indispensables pour des factures professionnelles et pour le support de vos clients.
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">C</span>
                            <div>
                                <strong class="dark:text-white block">Plus bas sur la page :</strong> 
                                N'oubliez pas de défiler vers le bas pour choisir votre monnaie (FCFA, Euros, etc.), ou configurer l'envoi de vos bilans du soir sur WhatsApp et par E-mail.
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     4. Paramètres de Vente et Finance
                </h2>
                <p class="opacity-90 mt-2">Définissez vos règles de facturation en faisant défiler la page des paramètres vers le bas.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/4_settings_sales.png') }}" alt="Aperçu des paramètres de vente" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Cette section contrôle le comportement de la caisse et l'affichage des factures :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Comportement Caisse & Ventes (POS) :</strong> 
                                Vous pouvez définir un <em>"Client de passage"</em> par défaut pour gagner du temps à la caisse si vous ne demandez pas le nom des clients. Renseignez aussi ici la <em>"Note / Pied de page"</em> qui apparaîtra en bas de vos tickets de caisse (ex: "Les marchandises ne sont ni reprises ni échangées").
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Finance & Devises :</strong> 
                                Réglez ici le symbole de votre monnaie locale (FCFA, €, $, etc.) ainsi que le taux de TVA (%) qui s'applique à vos ventes.
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     30. Profil Utilisateur et Déconnexion
                </h2>
                <p class="opacity-90 mt-2">Gérez vos préférences et fermez votre session en toute sécurité.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/39_user_menu.png') }}" alt="Menu du profil utilisateur" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">En haut à droite de votre écran se trouve votre menu personnel :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Menu Déroulant :</strong> 
                                Cliquez sur l'icône de profil (votre initiale, par exemple "A") pour ouvrir ce menu. Il affiche votre nom ou rôle.
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Préférences et Déconnexion :</strong> 
                                Vous pouvez ajuster l'affichage (mode clair, sombre ou système) avec les petites icônes au centre. N'oubliez pas d'utiliser le bouton "Déconnexion" à la fin de votre journée pour protéger l'accès à l'application.
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     31. Rôles et Permissions
                </h2>
                <p class="opacity-90 mt-2">Chaque utilisateur ne voit que ce qui concerne son travail.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <p class="font-bold text-sm text-primary-600 dark:text-primary-400 text-center uppercase tracking-wider">Vue "Magasinier"</p>
                        <img src="{{ asset('images/guide/40_role_magasinier.png') }}" alt="Aperçu de l'interface pour un magasinier" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                    </div>
                    <div class="space-y-2">
                        <p class="font-bold text-sm text-primary-600 dark:text-primary-400 text-center uppercase tracking-wider">Vue "Caissier"</p>
                        <img src="{{ asset('images/guide/41_role_caissier.png') }}" alt="Aperçu de l'interface pour un caissier" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                    </div>
                    <div class="space-y-2">
                        <p class="font-bold text-sm text-primary-600 dark:text-primary-400 text-center uppercase tracking-wider">Vue "Gérant"</p>
                        <img src="{{ asset('images/guide/42_role_gerant.png') }}" alt="Aperçu de l'interface pour un gérant" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                    </div>
                </div>
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">La sécurité de vos données est assurée par un système de rôles :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Un menu adapté au profil :</strong> 
                                Comme illustré ci-dessus, chaque rôle limite strictement les accès. Le "Magasinier" gère les Stocks, le "Caissier" gère les Ventes, tandis que le "Gérant" a une vue plus globale incluant la Configuration et la Sécurité (Journal d'Audits). Chacun reste concentré sur sa tâche sans interférer avec les données sensibles des autres.
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Se connecter en tant que (Impersonate) :</strong> 
                                En tant qu'Administrateur, vous disposez d'un bouton "Connecter en tant que" dans la liste des utilisateurs pour tester les accès de vos employés et vérifier que tout est bien configuré, sans avoir besoin de leur mot de passe.
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     32. Tableau de Bord et Statistiques
                </h2>
                <p class="opacity-90 mt-2">Votre page d'accueil pour suivre vos performances en un coup d'œil.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <img src="{{ asset('images/guide/43_dashboard_charts.png') }}" alt="Graphiques du tableau de bord" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700 object-cover h-full">
                    <img src="{{ asset('images/guide/44_dashboard_activities.png') }}" alt="Activités récentes du tableau de bord" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700 object-cover h-full">
                </div>
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Le tableau de bord centralise l'essentiel de votre activité quotidienne :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Graphiques (Revenue Overview & Stats) :</strong> 
                                Des graphiques interactifs vous permettent de suivre l'évolution de vos ventes et de votre chiffre d'affaires. C'est l'outil d'analyse idéal pour le gérant.
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Activités Récentes :</strong> 
                                Juste en dessous, un journal liste en temps réel les actions importantes réalisées par les utilisateurs (ex: Ouverture de caisse). Cela vous permet de garder un oeil sur ce qui se passe dans le magasin à l'instant T.
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                </div>
                
                <div class="space-y-8">
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     5. Automatisation des Rapports (Le bilan du soir)
                </h2>
                <p class="opacity-90 mt-2">Gagnez du temps : laissez l'ordinateur faire les comptes à votre place !</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/6_settings_reports_active.png') }}" alt="Aperçu des rapports automatiques" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Tout en bas de la page des paramètres, vous trouverez la section des Rapports d'Activité :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Activer le rapport quotidien :</strong> 
                                En cochant ce bouton (qui deviendra bleu), l'application vous enverra un bilan automatique tous les soirs (par mail ou WhatsApp selon vos réglages). Plus besoin de calculatrice le soir !
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">N'oubliez pas d'enregistrer :</strong> 
                                Une fois toutes vos modifications terminées, cliquez TOUJOURS sur le gros bouton bleu <strong>"Enregistrer les paramètres"</strong> pour valider.
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     6. Gestion de votre équipe (Les Utilisateurs)
                </h2>
                <p class="opacity-90 mt-2">Créez des comptes pour vos employés et définissez ce qu'ils ont le droit de faire.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/9_users_list_clean.png') }}" alt="Aperçu de la liste des utilisateurs" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Le menu "Utilisateurs" vous permet de gérer l'accès à votre boutique :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">La liste et les rôles :</strong> 
                                Ce tableau affiche vos employés avec leur rôle respectif (Caissier, Magasinier, Gérant...). Chaque rôle possède des permissions strictes. Par exemple, un Caissier ne peut pas supprimer une vente ou modifier les stocks.
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Connecter en tant que :</strong> 
                                Sur le bord droit de la liste, le bouton <strong>"Connecter en tant que"</strong> est votre super-pouvoir ! Il permet de basculer sur le compte d'un employé pour voir l'écran exactement comme lui le voit. <em>(Note : sur l'image ci-dessus, on voit bien que le bouton n'apparaît pas sur votre propre ligne "Gérant Magasin" pour des raisons logiques !)</em>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     6. Gestion de votre équipe (Les Utilisateurs)
                </h2>
                <p class="opacity-90 mt-2">Créez des comptes pour vos employés et définissez ce qu'ils ont le droit de faire.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/10_users_list_admin.png') }}" alt="Aperçu de la liste des utilisateurs" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Le menu "Utilisateurs" vous permet de gérer l'accès à votre boutique :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Sécurité et Rôles :</strong> 
                                Ce tableau affiche vos employés. L'interface <strong>s'adapte intelligemment à votre rôle</strong>. Sur cette image (prise par un Administrateur), vous remarquez l'apparition du bouton bleu "Créer" en haut à droite, ainsi que les boutons rouges "Supprimer" sur les autres employés, car l'Administrateur a tous les droits !
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Connecter en tant que :</strong> 
                                Le bouton <strong>"Connecter en tant que"</strong> est votre super-pouvoir. Il permet de basculer sur le compte d'un employé pour voir le logiciel avec ses yeux. <em>(Note : la sécurité vous empêche d'usurper le compte d'un patron de rang supérieur au vôtre).</em>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     7. Ajouter un nouvel employé
                </h2>
                <p class="opacity-90 mt-2">Le formulaire pour créer un accès sécurisé pour votre personnel.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/11_users_create.png') }}" alt="Aperçu de la création d'utilisateur" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Pour ajouter un collaborateur, cliquez sur le bouton "Créer" :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Informations de base :</strong> 
                                Renseignez son nom, son e-mail et choisissez-lui un mot de passe (qu'il pourra changer plus tard).
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Rôle / Permission :</strong> 
                                C'est la partie la plus importante ! Choisissez le rôle approprié dans la liste déroulante (ex: "Caissier" pour quelqu'un qui encaisse, ou "Magasinier" pour quelqu'un qui gère le stock). Cela déterminera automatiquement ce qu'il a le droit de faire ou de voir.
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-slate-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     8. Sécurité et Journal d'Audits
                </h2>
                <p class="opacity-90 mt-2">Gardez un œil sur tout ce qui se passe dans votre boutique, même en votre absence.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/12_audit_log.png') }}" alt="Aperçu du journal d'audits" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-slate-800 dark:text-slate-300">La rubrique "Journal D'Audits" sous "Sécurité" est la mémoire de votre logiciel :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Traçabilité totale :</strong> 
                                Vous pouvez voir ici l'historique complet des actions importantes. Sur l'image, on voit par exemple que le "Caissier Principal" a procédé à l'ouverture de sa caisse avec un fond initial de 50 000 FCFA.
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Lutte contre la fraude :</strong> 
                                Qu'il s'agisse de la suppression d'une facture, d'une modification de stock ou d'une annulation de vente, TOUT est enregistré avec la date, l'heure et l'adresse IP de l'auteur. Impossible de tricher !
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     9. Le Catalogue : Les Marques
                </h2>
                <p class="opacity-90 mt-2">Structurez vos produits en les associant à des marques reconnues.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/13_brands_list.png') }}" alt="Aperçu des marques" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Le menu "Catalogue" contient tous vos articles. Il est conseillé de commencer par y définir vos Marques :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Créer vos Marques :</strong> 
                                Avant d'ajouter des produits, ajoutez les marques (ex: Nestlé, Coca-Cola). Cela facilite la recherche plus tard. Si un produit n'a pas de marque précise, vous pouvez utiliser la marque "Générique" !
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Le nombre d'articles :</strong> 
                                La colonne "Nombre de Articles" calcule automatiquement combien de produits différents dans votre boutique appartiennent à chaque marque.
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     10. Créer une Marque en un clic
                </h2>
                <p class="opacity-90 mt-2">L'ajout de marque est simple et rapide, sans quitter la page.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/14_brands_create.png') }}" alt="Aperçu de la création de marque" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Lorsque vous cliquez sur le bouton "Créer" depuis la liste des marques :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Une fenêtre rapide (Modale) :</strong> 
                                Contrairement aux utilisateurs où il faut remplir beaucoup d'informations sur une nouvelle page, ici une petite fenêtre s'ouvre par-dessus la liste. Vous n'avez qu'à entrer le "Nom de la marque" et valider. C'est un gain de temps énorme !
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Créer & Ajouter un autre :</strong> 
                                Si vous devez enregistrer 10 marques à la suite, utilisez le bouton gris du milieu <strong>"Créer & Ajouter un autre"</strong>. La fenêtre se videra sans se fermer, vous permettant d'enchaîner vos saisies !
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     11. Le Catalogue : Les Catégories
                </h2>
                <p class="opacity-90 mt-2">Organisez vos rayons pour une navigation facile à la caisse.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/15_categories_list.png') }}" alt="Aperçu des catégories" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Tout comme les Marques, il faut définir vos Catégories (Rayons) en amont :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">La liste des Rayons :</strong> 
                                Vous voyez ici toutes vos catégories (Alimentation Générale, Boissons & Jus, Cosmétiques, etc.) et le nombre de produits qu'elles contiennent. C'est l'équivalent des rayons dans votre boutique physique.
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="border-t border-gray-200 dark:border-gray-700 my-6"></div>
                
                <img src="{{ asset('images/guide/16_categories_create.png') }}" alt="Création de catégorie" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">

                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700 mt-6">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Lors de la création d'une catégorie :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Image de catégorie (Affichage POS) :</strong> 
                                Contrairement aux marques, vous remarquerez qu'il y a ici un champ pour ajouter une image ! Cette image est <strong>très importante</strong> car elle sera affichée sur l'écran tactile de la Caisse (POS). Cela permet à vos caissiers de trouver visuellement le bon rayon très rapidement sans devoir lire de texte. N'hésitez pas à télécharger de belles images pour vos catégories !
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     12. Le Catalogue : Les Produits
                </h2>
                <p class="opacity-90 mt-2">Le cœur de votre boutique : vos articles, leurs prix et leur stock actuel.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/17_products_list.png') }}" alt="Aperçu des produits" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Une fois vos marques et catégories créées, voici la liste de vos produits :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Une vue d'ensemble complète :</strong> 
                                Ce tableau vous montre d'un seul coup d'œil les informations essentielles : le Code de l'article, son Code-barres (indispensable si vous utilisez une douchette), sa Désignation, ainsi que vos différents prix (Détail et Gros) et la TVA.
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Stock Total en temps réel :</strong> 
                                Remarquez la colonne "Stock Total" avec des badges verts. Ce chiffre représente votre quantité globale disponible et se met à jour automatiquement à chaque vente ou livraison. Plus besoin de recompter vos rayons !
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     19. Stocks : Vos Dépôts et Espaces
                </h2>
                <p class="opacity-90 mt-2">Gérez vos différents lieux de stockage physiques.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <img src="{{ asset('images/guide/26_depots_list.png') }}" alt="Aperçu des dépôts" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700 object-cover h-full">
                    <img src="{{ asset('images/guide/27_depots_create.png') }}" alt="Création d'un dépôt" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                </div>
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Pour bien suivre vos marchandises, vous devez dire au logiciel où elles se trouvent :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">La liste de vos espaces :</strong> 
                                Sur la première image, on voit que la boutique possède un "Magasin Principal" (la boutique en elle-même) et un "Dépôt Secondaire". Cela permet de séparer la marchandise exposée de celle gardée en réserve.
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Créer un nouveau dépôt :</strong> 
                                Si vous louez un nouvel entrepôt, il suffit de cliquer sur "Créer", de lui donner un nom et une adresse physique. Vous pourrez ensuite y transférer de la marchandise via les "Mouvements de Stocks".
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     20. Stocks : Les Mouvements de Stocks
                </h2>
                <p class="opacity-90 mt-2">Le journal de bord de toutes les entrées et sorties de marchandises.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/28_stock_movements_list.png') }}" alt="Aperçu des mouvements de stocks" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Ce tableau répertorie absolument tout ce qui touche à votre inventaire :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Traçabilité complète :</strong> 
                                Vous y verrez quel Produit a bougé, le Type de mouvement (Entrée, Sortie, Transfert), d'où il vient (Source), où il va (Destination), et en quelle Quantité. Les ventes à la caisse (Sorties) ou les livraisons de fournisseurs (Entrées) s'inscrivent ici automatiquement.
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Mouvement manuel :</strong> 
                                Vous pouvez aussi cliquer sur le bouton bleu "Créer" pour enregistrer manuellement un mouvement, par exemple si vous déplacez 50 cartons du Dépôt Secondaire vers la Boutique principale (Transfert), ou si vous devez enregistrer une perte / casse (Sortie).
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     21. Ajouter un mouvement manuel
                </h2>
                <p class="opacity-90 mt-2">Pour corriger un stock, acter une perte ou transférer de la marchandise.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/29_stock_movements_create.png') }}" alt="Création d'un mouvement de stock" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Pour ajouter manuellement un mouvement, remplissez ce formulaire simple :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Choix et Type :</strong> 
                                Sélectionnez le Produit concerné, puis choisissez le "Type de Mouvement" (Entrée, Sortie, Transfert). En fonction du type, des champs supplémentaires (Source/Destination) pourront apparaître pour préciser le trajet.
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Quantité et Justificatif :</strong> 
                                Indiquez la Quantité exacte. Le champ "Référence / Justificatif" est très utile pour laisser une trace écrite (ex: "Produit périmé", "Correction d'inventaire", "Retour au fournisseur").
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                </div>

                <div class="space-y-8">
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     13. Ajouter un nouveau Produit
                </h2>
                <p class="opacity-90 mt-2">La fiche complète pour bien référencer vos articles et optimiser vos marges.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/18_products_create.png') }}" alt="Formulaire de création de produit" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Pour ajouter un article, remplissez cette fiche détaillée :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Codes et Désignation :</strong> 
                                Donnez-lui un Code Article Unique (court) et entrez son Code-barres (EAN) si vous en avez un. Ce code-barres permettra de biper le produit directement à la caisse. Ajoutez ensuite son nom complet (Désignation), sa Marque et sa Catégorie.
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Tarification et Marges :</strong> 
                                À droite, entrez le <strong>Prix d'Achat</strong> (ce que vous a coûté le produit). Saisissez ensuite vos deux prix de vente : <strong>Détail</strong> (pour un client lambda) et <strong>Gros</strong> (pour un client VIP/Revendeur). Le système utilisera le Prix d'Achat pour calculer automatiquement vos marges et vos bénéfices nets dans vos rapports financiers !
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">C</span>
                            <div>
                                <strong class="dark:text-white block">Seuil d'Alerte Stock :</strong> 
                                Le "Seuil Stock Alerte" est la quantité limite. Si vous mettez 10, le logiciel vous préviendra visuellement dès qu'il ne restera plus que 10 exemplaires en rayon, pour que vous pensiez à vous réapprovisionner avant la rupture !
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     14. Tiers & Crédits : Vos Clients
                </h2>
                <p class="opacity-90 mt-2">Gérez facilement les informations de vos clients et suivez leurs dettes.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/19_clients_list.png') }}" alt="Aperçu de la liste des clients" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Le menu "Clients" sous "Tiers & Crédits" est votre carnet d'adresses intelligent :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Le Plafond de Crédit :</strong> 
                                Vous pouvez définir pour chaque client une limite de crédit autorisé (ex: 150 000 F CFA pour Koffi Kouakou). Cela permet de limiter les risques d'impayés en empêchant les caissiers d'accorder du crédit au-delà de cette somme.
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Suivi des Dettes (Solde Débiteur) :</strong> 
                                La colonne "Solde Débiteur (Dette)" affiche le montant exact que chaque client vous doit. Si le montant est dans un badge rouge, c'est que le client a une dette en cours. Vous savez d'un coup d'œil qui doit payer !
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">C</span>
                            <div>
                                <strong class="dark:text-white block">Client de passage :</strong> 
                                Il y a toujours un "Client de passage" par défaut. C'est celui que la caisse utilise automatiquement pour toutes les ventes rapides où vous ne demandez pas le nom de l'acheteur.
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     15. Le règlement d'une dette client
                </h2>
                <p class="opacity-90 mt-2">Encaisser l'argent qu'un client vous doit n'a jamais été aussi simple.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <img src="{{ asset('images/guide/20_clients_pay_credit.png') }}" alt="Bouton régler crédit" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700 object-cover h-full">
                    <img src="{{ asset('images/guide/22_clients_pay_modal.png') }}" alt="Fenêtre de règlement" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                </div>
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Lorsqu'un client passe à la boutique pour rembourser son crédit :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Le bouton magique :</strong> 
                                Sur la ligne du client (ici Koffi Kouakou Germain qui doit 25 000 F), un bouton vert <strong>"Régler Crédit"</strong> apparaît automatiquement. Cliquez dessus.
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Règlement partiel ou total :</strong> 
                                Une petite fenêtre s'ouvre. Saisissez le montant que le client vous donne (il peut très bien ne rembourser que 10 000 F aujourd'hui). Choisissez s'il vous paie en Espèces, Mobile Money, etc. et cliquez sur "Soumettre". Sa dette sera recalculée instantanément !
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     16. Ajouter un client avec ses conditions
                </h2>
                <p class="opacity-90 mt-2">Créez un profil personnalisé pour chaque habitué.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/21_clients_create.png') }}" alt="Formulaire de création de client" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Le formulaire de création de client est pensé pour aller vite :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Conditions par défaut :</strong> 
                                Vous pouvez définir son mode de paiement préféré (ex: Mobile Money) et son type de facturation. Ainsi, quand le caissier le sélectionnera lors d'une vente à la caisse, ces informations se pré-rempliront toutes seules, ce qui fera gagner un temps précieux !
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     17. Tiers & Crédits : Vos Fournisseurs
                </h2>
                <p class="opacity-90 mt-2">Suivez ce que vous devez à vos partenaires commerciaux.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <img src="{{ asset('images/guide/23_suppliers_list.png') }}" alt="Aperçu de la liste des fournisseurs" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700 object-cover h-full">
                    <img src="{{ asset('images/guide/25_suppliers_pay_modal.png') }}" alt="Fenêtre de paiement fournisseur" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                </div>
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Le menu "Fournisseurs" fonctionne exactement comme les Clients, mais dans l'autre sens :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Vos dettes envers eux :</strong> 
                                Ici, la colonne "Solde Fournisseur" avec son badge jaune indique l'argent que VOUS leur devez suite à des livraisons non réglées. Sur cette image, on voit par exemple que vous devez 350 000 F CFA à SOLIBRA.
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Régler votre dette :</strong> 
                                Tout comme pour les clients, un bouton vert <strong>"Payer Dette"</strong> ouvre une fenêtre vous permettant d'enregistrer le moment où vous remettez l'argent à votre fournisseur, mettant ainsi vos comptes financiers à jour !
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     18. Ajouter un Fournisseur
                </h2>
                <p class="opacity-90 mt-2">Centralisez les contacts de vos partenaires.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/24_suppliers_create.png') }}" alt="Formulaire de création de fournisseur" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Pour ajouter un fournisseur :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Informations de base et dette initiale :</strong> 
                                Vous renseignez simplement sa Raison Sociale, son Téléphone et vous pouvez même saisir une "Dette Envers Fournisseur" initiale s'il s'agit d'un partenaire avec qui vous aviez déjà des arriérés avant d'utiliser le logiciel !
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     22. Approvisionnements : Vos livraisons fournisseurs
                </h2>
                <p class="opacity-90 mt-2">Gérez les réceptions de marchandises et les factures d'achat.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/30_supplies_list.png') }}" alt="Aperçu de la liste des approvisionnements" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Le menu "Approvisionnements" est le dossier qui regroupe toutes vos commandes fournisseurs :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Tableau de bord de vos achats :</strong> 
                                Ce tableau récapitule vos commandes avec un N° unique. Vous y voyez le Fournisseur, le Total Achat de la facture, ce que vous avez déjà "Réglé", et le Statut de la commande (ex: Payée, Partiellement Payée, Non Payée). Enregistrer un approvisionnement met à jour automatiquement votre stock et vos dettes fournisseurs !
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     23. Enregistrer un Approvisionnement
                </h2>
                <p class="opacity-90 mt-2">Détaillez vos commandes pour mettre à jour vos stocks.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/31_supplies_create.png') }}" alt="Formulaire de création d'approvisionnement" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">À la réception d'une commande :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Informations de base :</strong> 
                                Choisissez le Fournisseur, le "Dépôt de Réception" (où la marchandise est déchargée) et le Statut du Règlement (ex: Non Payé si vous payez plus tard).
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Articles et Paiement :</strong> 
                                Ajoutez tous les produits reçus avec leur Quantité et le Prix d'Achat. Le système calcule le "Total Achat". Si vous payez une avance à la livraison, saisissez-la dans "Montant Immédiatement Réglé".
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     24. Ventes (POS) : Enregistrer une Vente
                </h2>
                <p class="opacity-90 mt-2">Le cœur de votre activité : facturez vos clients.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/32_sales_create.png') }}" alt="Formulaire d'enregistrement d'une vente" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">C'est ici que vos caissiers ou vendeurs passent la majeure partie de leur temps :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Session de Caisse obligatoire :</strong> 
                                Remarquez le message d'Alerte : <em>"Aucune session de caisse ouverte"</em>. Pour des raisons de sécurité, un vendeur ne peut pas facturer s'il n'a pas préalablement ouvert sa caisse (nous verrons cela à l'étape des sessions de caisse).
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Détails de la vente :</strong> 
                                Par défaut, la vente est assignée au "Client de passage". Vous pouvez spécifier le Règlement (ex: Payé Comptant, À Crédit), le Moyen de Paiement (Espèces, Mobile Money) et bien sûr la liste des Articles achetés.
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     25. Ventes (POS) : La Facture
                </h2>
                <p class="opacity-90 mt-2">Le reçu professionnel généré pour votre client.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/34_sales_invoice.png') }}" alt="Aperçu de la facture" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Voici à quoi ressemble la facture finale :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Un format clair et détaillé :</strong> 
                                Elle intègre le logo de votre entreprise, les informations du client, le détail des achats, la TVA si applicable, et surtout le statut du paiement (ici "RÉGLÉ") avec le montant exact encaissé.
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     26. Ventes (POS) : Articles et Encaissement
                </h2>
                <p class="opacity-90 mt-2">Gérez le panier du client et finalisez le paiement.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/33_sales_create_items.png') }}" alt="Formulaire d'enregistrement des articles et encaissement" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">La suite du formulaire de vente se concentre sur le panier et l'argent perçu :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Panier des Articles :</strong> 
                                Ajoutez chaque produit acheté. Le système vous demandera de préciser l'"Unité Vente" (ex: Pièce, Carton, Bouteille) selon la configuration du produit, ainsi que la Quantité. Le Prix Unitaire s'adaptera automatiquement.
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Totaux et Caisse :</strong> 
                                Le "Total Brut" est calculé automatiquement. Vous pouvez accorder une "Remise" en FCFA si besoin. Le point clé est le <strong>"Montant Encaissé"</strong> : indiquez ici l'argent physique que le client vous a remis (le billet ou le montant exact). La différence servira à gérer votre caisse et les potentiels crédits.
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     27. Historique Des Ventes
                </h2>
                <p class="opacity-90 mt-2">Retrouvez et gérez toutes vos transactions passées.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <img src="{{ asset('images/guide/35_sales_history_left.png') }}" alt="Historique des ventes - Partie gauche" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700 object-cover h-full">
                    <img src="{{ asset('images/guide/36_sales_history_right.png') }}" alt="Historique des ventes - Partie droite" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700 object-cover h-full">
                </div>
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Ce tableau liste chronologiquement toutes les factures émises :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Suivi des paiements :</strong> 
                                Vous y voyez immédiatement le N° de Facture, le Client, et si le montant a été totalement encaissé. Les badges de Règlement (ex: PAYÉ en vert) vous aident à repérer facilement le statut de la vente.
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Actions disponibles :</strong> 
                                À droite du tableau, vous avez la possibilité de "Voir" les détails de la transaction, de réimprimer la "Facture", ou de "Générer un Avoir" si jamais un client retourne de la marchandise.
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                </div>

                <div class="space-y-8">
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     28. Sessions de Caisse
                </h2>
                <p class="opacity-90 mt-2">Le contrôle quotidien de votre argent liquide et de vos ventes.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/37_cash_registers_list.png') }}" alt="Aperçu des sessions de caisse" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">Ce module est essentiel pour sécuriser vos recettes :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Principe de la session :</strong> 
                                Comme vu précédemment, aucun vendeur ne peut facturer sans session ouverte. Chaque matin, le caissier ouvre sa session en déclarant son <strong>Fond Initial</strong> (la monnaie en caisse pour démarrer, ici 50 000 F CFA).
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">B</span>
                            <div>
                                <strong class="dark:text-white block">Clôture et Contrôle :</strong> 
                                En fin de journée, le caissier clique sur "Clôturer la session". Il devra recompter son tiroir-caisse et saisir le <strong>Solde Déclaré</strong>. Le logiciel comparera ce montant avec les ventes de la journée pour détecter tout écart (manquant ou surplus) !
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                    <div><div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                     29. Ouverture d'une Session de Caisse
                </h2>
                <p class="opacity-90 mt-2">Déclarez la monnaie de départ avant de commencer à vendre.</p>
            </div>
            <div class="p-6 space-y-[10px]">
                <img src="{{ asset('images/guide/38_cash_registers_create.png') }}" alt="Formulaire de création d'une session de caisse" class="w-full rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                
                <div class="space-y-8 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/50 p-10 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="font-medium text-lg text-gray-800 dark:text-gray-200">L'ouverture d'une session est un jeu d'enfant :</p>
                    <ul class="space-y-8 mt-6">
                        <li class="flex items-start gap-5">
                            <span class="bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 p-3 rounded-xl shadow-sm text-lg font-bold">A</span>
                            <div>
                                <strong class="dark:text-white block">Saisie du Fond Initial :</strong> 
                                Sélectionnez le Caissier (généralement vous-même) et indiquez le montant exact de billets et de pièces présents dans votre tiroir-caisse au moment de l'ouverture. La date et le statut "OUVERT" s'inscrivent automatiquement. Une fois cette étape passée, vous pouvez commencer à encaisser vos ventes !
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div></div>
                </div>

                <div class="space-y-8">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                        <div class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 px-6 text-gray-900 dark:text-white">
                            <h2 class="text-2xl font-bold flex items-center gap-3">
                                Scénarios & Cas Pratiques
                            </h2>
                            <p class="opacity-90 mt-2">Solutions rapides aux situations courantes rencontrées par les employés.</p>
                        </div>
                        <div class="p-6 space-y-[10px]">
                            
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

<!-- Démarrage Rapide -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="bg-indigo-600 p-6 text-white">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                    <span class="text-3xl">🎬</span> Scénario de Démarrage Rapide : Vos 30 premières minutes
                </h2>
                <p class="opacity-90 mt-2">Vous venez d'ouvrir le logiciel pour la première fois ? Suivez ces 4 étapes simples.</p>
            </div>
            <div class="p-6 space-y-[10px]">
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
            <div class="p-6 space-y-[10px]">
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
