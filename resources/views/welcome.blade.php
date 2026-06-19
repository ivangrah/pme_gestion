<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DLS Corporation - Système POS & Gestion Commerciale</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background: radial-gradient(circle at 10% 20%, rgb(15, 23, 42) 0%, rgb(9, 13, 26) 90%);
        }
        .glow {
            box-shadow: 0 0 40px rgba(16, 185, 129, 0.15);
        }
        .pulse-hover:hover {
            transform: scale(1.03);
            box-shadow: 0 0 25px rgba(16, 185, 129, 0.25);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
</head>
<body class="text-slate-200 min-h-screen flex flex-col justify-between overflow-x-hidden">

    <!-- Header / Navbar -->
    <header class="container mx-auto px-6 py-6 flex justify-between items-center relative z-10">
        <div class="flex items-center space-x-3">
            <img src="{{ asset('images/logo.png') }}" class="h-10 w-auto object-contain rounded bg-white p-1" alt="DLS Corporation Logo">
            <span class="font-bold text-xl tracking-tight bg-gradient-to-r from-emerald-400 to-teal-200 bg-clip-text text-transparent">DLS CORPORATION</span>
        </div>
        <div class="flex items-center space-x-3">
            <a href="/register" class="bg-slate-900/80 hover:bg-slate-800 text-slate-200 font-bold px-5 py-2.5 rounded-full transition duration-300 border border-slate-800 text-sm tracking-wide">
                <i class="fa-solid fa-user-plus mr-2"></i>S'inscrire
            </a>
            <a href="/admin/login" class="bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold px-6 py-2.5 rounded-full transition duration-300 shadow-lg glow pulse-hover text-sm tracking-wide">
                <i class="fa-solid fa-right-to-bracket mr-2"></i>Se Connecter
            </a>
        </div>
    </header>

    <!-- Main Hero -->
    <main class="container mx-auto px-6 py-12 flex-grow flex flex-col lg:flex-row items-center justify-center gap-12 relative">
        <!-- Background light elements -->
        <div class="absolute top-1/4 left-1/3 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-teal-500/5 rounded-full blur-3xl pointer-events-none"></div>

        <div class="lg:w-1/2 flex flex-col space-y-8 text-center lg:text-left z-10">
            <span class="bg-emerald-500/10 text-emerald-400 font-semibold px-4 py-1.5 rounded-full text-xs self-center lg:self-start border border-emerald-500/20">
                <i class="fa-solid fa-sparkles mr-1.5"></i>Version 1.0 - Prêt pour Production
            </span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight text-white">
                Gérez vos ventes et stocks <br class="hidden lg:block">
                <span class="bg-gradient-to-r from-emerald-400 via-teal-300 to-sky-400 bg-clip-text text-transparent">sans interruption</span>
            </h1>
            <p class="text-slate-400 text-lg max-w-xl mx-auto lg:mx-0">
                Une solution de point de vente et de gestion commerciale universelle, autonome et résiliente, conçue pour les tablettes, ordinateurs et mobiles. Intègre un mode caisse dégradé hors-ligne, la gestion du carnet de crédit et les paiements mobiles locaux.
            </p>
            
            <!-- Quick Features -->
            <div class="grid grid-cols-2 gap-4 max-w-md mx-auto lg:mx-0">
                <div class="flex items-center space-x-3 bg-slate-900/50 p-3.5 rounded-xl border border-slate-800/80">
                    <span class="text-emerald-400 text-lg"><i class="fa-solid fa-wifi-slash"></i></span>
                    <span class="text-sm font-medium text-slate-300">Offline-First Caisse</span>
                </div>
                <div class="flex items-center space-x-3 bg-slate-900/50 p-3.5 rounded-xl border border-slate-800/80">
                    <span class="text-emerald-400 text-lg"><i class="fa-solid fa-book"></i></span>
                    <span class="text-sm font-medium text-slate-300">Carnet de Crédits</span>
                </div>
                <div class="flex items-center space-x-3 bg-slate-900/50 p-3.5 rounded-xl border border-slate-800/80">
                    <span class="text-emerald-400 text-lg"><i class="fa-solid fa-warehouse"></i></span>
                    <span class="text-sm font-medium text-slate-300">Multi-dépôts & Unités</span>
                </div>
                <div class="flex items-center space-x-3 bg-slate-900/50 p-3.5 rounded-xl border border-slate-800/80">
                    <span class="text-emerald-400 text-lg"><i class="fa-solid fa-shield-halved"></i></span>
                    <span class="text-sm font-medium text-slate-300">Journal d'Audit</span>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                <a href="/register" class="bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold px-8 py-3.5 rounded-full transition duration-300 shadow-xl glow text-center pulse-hover">
                    <i class="fa-solid fa-user-plus mr-2"></i>Créer un Compte Gratuit
                </a>
                <a href="/admin/login" class="bg-slate-900/80 hover:bg-slate-800 text-slate-200 font-bold px-8 py-3.5 rounded-full transition duration-300 border border-slate-800 text-center">
                    <i class="fa-solid fa-right-to-bracket mr-2"></i>Se Connecter
                </a>
            </div>
        </div>

        <!-- Visual Mockup (Interactive Interactive Cards) -->
        <div class="lg:w-1/2 flex items-center justify-center relative w-full z-10" x-data="{ activeTab: 0 }">
            <div class="bg-slate-900/40 p-6 rounded-3xl border border-slate-800 shadow-2xl backdrop-blur-md w-full max-w-lg relative">
                <!-- Top dots -->
                <div class="flex space-x-2 mb-6">
                    <div class="h-3.5 w-3.5 bg-red-500/80 rounded-full"></div>
                    <div class="h-3.5 w-3.5 bg-yellow-500/80 rounded-full"></div>
                    <div class="h-3.5 w-3.5 bg-green-500/80 rounded-full"></div>
                </div>

                <!-- Simulation content -->
                <div class="space-y-4">
                    <div class="flex justify-between items-center border-b border-slate-800/60 pb-3">
                        <span class="text-sm font-semibold text-slate-400"><i class="fa-solid fa-terminal mr-2"></i>Console d'activité</span>
                        <span class="text-xs bg-emerald-500/20 text-emerald-400 px-2 py-0.5 rounded border border-emerald-500/30">Connecté</span>
                    </div>

                    <div class="space-y-2.5 font-mono text-xs text-slate-400">
                        <p class="text-slate-500">[2026-06-17 20:29:01] System boot successful.</p>
                        <p class="text-slate-300"><span class="text-emerald-400">&gt;</span> app/Models loaded. 18 schema matches found.</p>
                        <p class="text-slate-300"><span class="text-emerald-400">&gt;</span> phpMyAdmin schema file built successfully.</p>
                        <p class="text-slate-300"><span class="text-emerald-400">&gt;</span> Database connection state: <span class="text-yellow-400">MySQL Ready</span>.</p>
                        <p class="text-slate-300"><span class="text-emerald-400">&gt;</span> Filament v4 providers loaded successfully.</p>
                    </div>

                    <!-- Interactive Mock Widgets -->
                    <div class="grid grid-cols-2 gap-4 mt-6">
                        <div class="bg-emerald-950/20 p-4 rounded-xl border border-emerald-500/20 glow">
                            <span class="text-xs text-emerald-400 font-semibold block mb-1">Chiffre d'Affaires</span>
                            <span class="text-xl font-bold text-white tracking-wide">15 000 FCFA</span>
                            <span class="text-[10px] text-emerald-400 block mt-1"><i class="fa-solid fa-arrow-trend-up"></i> +12% Aujourd'hui</span>
                        </div>
                        <div class="bg-amber-950/20 p-4 rounded-xl border border-amber-500/20">
                            <span class="text-xs text-amber-400 font-semibold block mb-1">Crédits en Cours</span>
                            <span class="text-xl font-bold text-white tracking-wide">475 000 FCFA</span>
                            <span class="text-[10px] text-amber-400 block mt-1"><i class="fa-solid fa-users"></i> 3 Clients actifs</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-900 bg-slate-950/30 py-6 relative z-10">
        <div class="container mx-auto px-6 flex flex-col md:flex-row justify-between items-center text-xs text-slate-500 gap-4">
            <p>&copy; 2026 DLS Corporation. Tous droits réservés. Développé sous PHP 8.4 & Laravel 13.</p>
            <div class="flex space-x-6">
                <a href="/register" class="hover:text-slate-300">Inscription</a>
                <a href="/admin/login" class="hover:text-slate-300">Connexion</a>
                <a href="/admin/login" class="hover:text-slate-300">Tableau de bord</a>
            </div>
        </div>
    </footer>

</body>
</html>
