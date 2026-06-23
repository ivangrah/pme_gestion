<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — DLS Corporation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        navy: '#0F4A86',
                        'navy-dark': '#0a3460',
                        emerald: '#00A651',
                        'emerald-dark': '#008c44',
                    },
                    fontFamily: {
                        outfit: ['Outfit', 'sans-serif'],
                    },
                },
            },
        }
    </script>
    <style>
        body { font-family: 'Outfit', sans-serif; }

        /* ============================================
           ANIMATIONS
           ============================================ */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50%      { transform: translateY(-18px) scale(1.04); }
        }
        .animate-fade-in-up { animation: fadeInUp 0.6s ease-out forwards; }
        .animate-delay-1 { animation-delay: 0.1s; }
        .animate-delay-2 { animation-delay: 0.2s; }
        .animate-delay-3 { animation-delay: 0.3s; }
        .animate-delay-4 { animation-delay: 0.4s; }
        .animate-delay-5 { animation-delay: 0.5s; }
        .animate-float   { animation: float 6s ease-in-out infinite; }
        .animate-float-slow { animation: float 8s ease-in-out infinite 1s; }
        .animate-float-slower { animation: float 10s ease-in-out infinite 2s; }

        /* ============================================
           SHARED
           ============================================ */
        .glow-input-corporate:focus {
            box-shadow: 0 0 0 3px rgba(0,166,81,0.2);
            border-color: #00A651;
        }
        .glow-input-glass:focus {
            box-shadow: 0 0 0 3px rgba(0,166,81,0.3);
            border-color: rgba(0,166,81,0.6);
        }

        /* ============================================
           CORPORATE THEME
           ============================================ */
        body.theme-minimal {
            background: #f0f4f8;
        }
        body.theme-minimal.dark {
            background: #0f172a;
        }

        /* ============================================
           GLASSMORPHISM THEME
           ============================================ */
        body.theme-glass {
            background: linear-gradient(135deg, #e8f0fe 0%, #d4f5e2 50%, #f0e6ff 100%);
            background-attachment: fixed;
        }
        body.theme-glass.dark {
            background: linear-gradient(135deg, #060d1f 0%, #0A2540 30%, #0F4A86 60%, #005F35 100%);
            background-attachment: fixed;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.45);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 25px 50px rgba(15, 74, 134, 0.1);
        }
        .dark .glass-card {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
        }
        .glass-btn {
            background: linear-gradient(135deg, #00A651 0%, #00c964 100%);
            box-shadow: 0 4px 15px rgba(0, 166, 81, 0.35);
        }
        .glass-btn:hover {
            box-shadow: 0 6px 25px rgba(0, 166, 81, 0.5);
            transform: translateY(-1px);
        }

        /* Hide everything until JS applies the theme */
        body.loading * { visibility: hidden; }
        body.loading { visibility: visible; }
    </style>
</head>
<body class="font-outfit min-h-screen flex flex-col loading">

    {{-- FLOATING CONTROL PANEL --}}
    <div class="fixed top-6 right-6 z-50 flex items-center space-x-3 bg-white/95 dark:bg-gray-800/90 backdrop-blur-md px-4 py-2.5 rounded-2xl shadow-xl border border-gray-200/50 dark:border-gray-700/50 transition-all duration-300">
        <!-- Theme Selection -->
        <div class="flex items-center space-x-1.5 border-r border-gray-200 dark:border-gray-700 pr-3">
            <button onclick="switchRegisterTheme('minimal')" 
                    id="btn-theme-minimal"
                    class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all duration-205 flex items-center gap-1">
                <span class="w-2 h-2 rounded-full bg-[#00A651]"></span>
                Corporate
            </button>
            <button onclick="switchRegisterTheme('glass')" 
                    id="btn-theme-glass"
                    class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all duration-205 flex items-center gap-1">
                <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                Glassmorphism
            </button>
        </div>
        
        <!-- Dark Mode Toggle -->
        <button onclick="toggleRegisterDarkMode()" 
                class="p-2 rounded-xl text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-100 hover:bg-gray-100 dark:hover:bg-gray-700 transition-all duration-200"
                title="Basculer le mode sombre">
            <i id="dark-icon" class="fa-solid fa-moon"></i>
        </button>
    </div>

    <script>
        function getThemeCookie() {
            const match = document.cookie.match(/(^|;\s*)pme_theme=([^;]*)/);
            return match ? decodeURIComponent(match[2]) : 'minimal';
        }
        function getDarkModeCookie() {
            const match = document.cookie.match(/(^|;\s*)pme_dark_mode=([^;]*)/);
            return match ? decodeURIComponent(match[2]) === '1' : false;
        }
        function switchRegisterTheme(theme) {
            document.cookie = "pme_theme=" + encodeURIComponent(theme) + "; path=/; max-age=" + (365*24*60*60);
            window.location.reload();
        }
        function toggleRegisterDarkMode() {
            const nextMode = !getDarkModeCookie();
            document.cookie = "pme_dark_mode=" + (nextMode ? "1" : "0") + "; path=/; max-age=" + (365*24*60*60);
            window.location.reload();
        }

        const currentTheme = getThemeCookie();
        const isDarkMode = getDarkModeCookie();
        const body = document.body;
        body.classList.remove('loading');
        
        if (currentTheme === 'glass') {
            body.classList.add('theme-glass');
        } else {
            body.classList.add('theme-minimal');
        }

        if (isDarkMode) {
            body.classList.add('dark');
            document.documentElement.classList.add('dark');
        } else {
            body.classList.remove('dark');
            document.documentElement.classList.remove('dark');
        }

        document.addEventListener('DOMContentLoaded', () => {
            const btnCorp = document.getElementById('btn-theme-minimal');
            const btnGlass = document.getElementById('btn-theme-glass');
            const darkIcon = document.getElementById('dark-icon');
            
            if (currentTheme === 'minimal') {
                btnCorp.classList.add('bg-[#0F4A86]', 'text-white', 'shadow-md');
                btnGlass.classList.add('text-gray-600', 'dark:text-gray-300', 'hover:bg-gray-100', 'dark:hover:bg-gray-700');
            } else {
                btnGlass.classList.add('bg-white/80', 'backdrop-blur-sm', 'text-black', 'shadow-sm', 'border', 'border-white/50');
                btnCorp.classList.add('text-gray-600', 'dark:text-white', 'hover:bg-gray-100', 'dark:hover:bg-gray-700');
            }
            
            if (isDarkMode) {
                darkIcon.className = "fa-solid fa-sun text-amber-400";
            } else {
                darkIcon.className = "fa-solid fa-moon text-gray-500";
            }
        });
    </script>

    {{-- =========================================================
         CORPORATE THEME
         ========================================================= --}}
    <div id="theme-minimal" class="hidden flex-col min-h-screen bg-gray-50 dark:bg-gray-950 transition-colors duration-300">

        {{-- Header --}}
        <header class="bg-[#059669] shadow-sm transition-colors duration-300">
            <div class="container mx-auto px-6 py-4 flex justify-between items-center">
                <a href="/" class="flex items-center space-x-3">
                    <img src="{{ asset('images/logo.png') }}" class="h-10 w-auto object-contain bg-white rounded-lg p-1" alt="Logo DLS Corporation">
                    <span class="font-bold text-xl tracking-tight text-white">DLS CORPORATION</span>
                </a>
                <a href="/admin/login" class="text-sm text-white/90 hover:text-white transition font-medium">
                    <i class="fa-solid fa-right-to-bracket mr-1"></i>Déjà inscrit ? Se connecter
                </a>
            </div>
        </header>

        {{-- Main content: 2-column layout --}}
        <main class="flex-grow flex">
            {{-- Left Panel — Navy Blue --}}
            <div class="hidden lg:flex lg:w-5/12 bg-[#0F4A86] relative overflow-hidden flex-col justify-center items-center px-12 text-white">
                {{-- Decorative elements --}}
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                <div class="absolute bottom-0 left-0 w-80 h-80 bg-[#00A651]/10 rounded-full translate-y-1/3 -translate-x-1/3"></div>
                <div class="absolute top-1/2 right-0 w-40 h-40 border border-white/10 rounded-full translate-x-1/2"></div>

                <div class="relative z-10 text-center max-w-sm opacity-0 animate-fade-in-up">
                    <img src="{{ asset('images/logo.png') }}" class="h-20 w-auto object-contain mx-auto mb-8 bg-white/10 backdrop-blur-sm rounded-2xl p-3" alt="Logo">
                    <h2 class="text-3xl font-bold mb-4">Bienvenue !</h2>
                    <p class="text-blue-200 text-base leading-relaxed mb-8">
                        Rejoignez la plateforme de gestion intelligente pour les PME. Créez votre compte et commencez à simplifier votre activité dès aujourd'hui.
                    </p>
                    <div class="flex items-center justify-center space-x-6 text-sm text-blue-200/80">
                        <div class="flex items-center space-x-2">
                            <i class="fa-solid fa-shield-halved text-[#00A651]"></i>
                            <span>Sécurisé</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fa-solid fa-bolt text-[#00A651]"></i>
                            <span>Rapide</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fa-solid fa-chart-line text-[#00A651]"></i>
                            <span>Performant</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Panel — White Form --}}
            <div class="flex-1 flex items-center justify-center px-6 py-12 bg-white dark:bg-gray-900 transition-colors duration-300">
                <div class="w-full max-w-lg">
                    {{-- Title --}}
                    <div class="mb-8 opacity-0 animate-fade-in-up">
                        <div class="inline-flex items-center justify-center w-14 h-14 bg-[#00A651]/10 rounded-2xl mb-4">
                            <i class="fa-solid fa-user-plus text-xl text-[#00A651]"></i>
                        </div>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Créer un compte</h1>
                        <p class="text-gray-500 dark:text-gray-400 text-sm">Renseignez vos informations pour accéder au système de gestion</p>
                    </div>

                    {{-- Flash messages --}}
                    @if(session('success'))
                        <div class="bg-green-50 dark:bg-green-950/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 px-4 py-3 rounded-xl mb-6 text-sm flex items-center">
                            <i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="bg-red-50 dark:bg-red-950/20 border border-red-200 dark:border-red-800 text-red-600 dark:text-red-400 px-4 py-3 rounded-xl mb-6 text-sm">
                            <div class="flex items-center mb-1"><i class="fa-solid fa-circle-exclamation mr-2"></i><strong>Erreurs :</strong></div>
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Form --}}
                    <form method="POST" action="{{ route('register') }}" class="space-y-5">
                        @csrf

                        {{-- Entreprise --}}
                        <div class="opacity-0 animate-fade-in-up animate-delay-1">
                            <label for="c_entreprise_nom" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                <i class="fa-solid fa-building text-navy dark:text-blue-400 mr-1.5"></i>Nom de votre Boutique / Entreprise
                            </label>
                            <input type="text" id="c_entreprise_nom" name="entreprise_nom" value="{{ old('entreprise_nom') }}" required autofocus
                                class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none glow-input-corporate transition"
                                placeholder="Ex: Ma Boutique Super">
                        </div>

                        {{-- Nom --}}
                        <div class="opacity-0 animate-fade-in-up animate-delay-2">
                            <label for="c_name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                <i class="fa-solid fa-user text-navy dark:text-blue-400 mr-1.5"></i>Nom Complet
                            </label>
                            <input type="text" id="c_name" name="name" value="{{ old('name') }}" required
                                class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none glow-input-corporate transition"
                                placeholder="Ex: Jean-Marc Konan">
                        </div>

                        {{-- Email --}}
                        <div class="opacity-0 animate-fade-in-up animate-delay-3">
                            <label for="c_email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                <i class="fa-solid fa-envelope text-navy dark:text-blue-400 mr-1.5"></i>Adresse Email
                            </label>
                            <input type="email" id="c_email" name="email" value="{{ old('email') }}" required
                                class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none glow-input-corporate transition"
                                placeholder="exemple@email.com">
                        </div>

                        {{-- Mot de passe --}}
                        <div class="opacity-0 animate-fade-in-up animate-delay-4">
                            <label for="c_password" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                <i class="fa-solid fa-lock text-navy dark:text-blue-400 mr-1.5"></i>Mot de Passe
                            </label>
                            <input type="password" id="c_password" name="password" required
                                class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none glow-input-corporate transition"
                                placeholder="Minimum 8 caractères">
                        </div>

                        {{-- Confirmation --}}
                        <div class="opacity-0 animate-fade-in-up animate-delay-5">
                            <label for="c_password_confirmation" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                <i class="fa-solid fa-shield-halved text-navy dark:text-blue-400 mr-1.5"></i>Confirmer le Mot de Passe
                            </label>
                            <input type="password" id="c_password_confirmation" name="password_confirmation" required
                                class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none glow-input-corporate transition"
                                placeholder="Retapez votre mot de passe">
                        </div>

                        {{-- Submit --}}
                        <button type="submit"
                            class="w-full bg-[#00A651] hover:bg-[#008c44] text-white font-bold py-3.5 rounded-xl transition duration-300 shadow-lg hover:shadow-xl text-sm tracking-wide opacity-0 animate-fade-in-up animate-delay-5">
                            <i class="fa-solid fa-rocket mr-2"></i>Créer mon compte
                        </button>
                    </form>

                    {{-- Login link --}}
                    <p class="text-center text-gray-500 dark:text-gray-400 text-sm mt-6">
                        Déjà un compte ?
                        <a href="/admin/login" class="text-navy dark:text-blue-400 hover:text-[#00A651] dark:hover:text-[#00c964] font-semibold transition">Se connecter</a>
                    </p>
                </div>
            </div>
        </main>

        {{-- Footer --}}
        <footer class="bg-[#059669] py-4 transition-colors duration-300">
            <p class="text-center text-xs text-white/80">&copy; 2026 DLS Corporation. Tous droits réservés.</p>
        </footer>
    </div>

    {{-- =========================================================
         GLASSMORPHISM THEME
         ========================================================= --}}
    <div id="theme-glass" class="hidden flex-col min-h-screen text-gray-900 dark:text-white">

        {{-- Floating decorative circles --}}
        <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
            <div class="absolute top-[10%] left-[8%] w-72 h-72 bg-emerald/20 dark:bg-emerald/10 rounded-full blur-3xl animate-float"></div>
            <div class="absolute top-[50%] right-[5%] w-96 h-96 bg-navy/20 dark:bg-navy/30 rounded-full blur-3xl animate-float-slow"></div>
            <div class="absolute bottom-[10%] left-[30%] w-64 h-64 bg-emerald/10 dark:bg-emerald/15 rounded-full blur-3xl animate-float-slower"></div>
        </div>

        {{-- Header --}}
        <header class="relative z-20">
            <div class="container mx-auto px-6 py-6 flex justify-between items-center">
                <a href="/" class="flex items-center space-x-3">
                    <img src="{{ asset('images/logo.png') }}" class="h-10 w-auto object-contain rounded-lg bg-white/10 dark:bg-white/20 backdrop-blur-sm p-1" alt="Logo DLS Corporation">
                    <span class="font-bold text-xl tracking-tight bg-gradient-to-r from-emerald to-navy dark:to-green-300 bg-clip-text text-transparent">DLS CORPORATION</span>
                </a>
                <a href="/admin/login" class="text-sm text-slate-600 dark:text-white/60 hover:text-emerald dark:hover:text-emerald transition font-semibold">
                    <i class="fa-solid fa-right-to-bracket mr-1"></i>Déjà inscrit ? Se connecter
                </a>
            </div>
        </header>

        {{-- Main --}}
        <main class="flex-grow flex items-center justify-center px-6 py-12 relative z-10">
            <div class="w-full max-w-md">

                {{-- Title --}}
                <div class="text-center mb-8 opacity-0 animate-fade-in-up">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-emerald/10 rounded-2xl mb-4 border border-emerald/25 backdrop-blur-sm">
                        <i class="fa-solid fa-user-plus text-2xl text-emerald"></i>
                    </div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Créer un compte</h1>
                    <p class="text-slate-600 dark:text-white/50 text-sm">Inscrivez-vous pour accéder au système de gestion</p>
                </div>

                {{-- Flash messages --}}
                @if(session('success'))
                    <div class="glass-card text-emerald px-4 py-3 rounded-xl mb-6 text-sm flex items-center border-emerald/30">
                        <i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="glass-card text-red-600 dark:text-red-400 px-4 py-3 rounded-xl mb-6 text-sm" style="border-color: rgba(248,113,113,0.3);">
                        <div class="flex items-center mb-1"><i class="fa-solid fa-circle-exclamation mr-2"></i><strong>Erreurs :</strong></div>
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Glass Card --}}
                <div class="glass-card rounded-2xl p-8 opacity-0 animate-fade-in-up animate-delay-1">
                    <form method="POST" action="{{ route('register') }}" class="space-y-5">
                        @csrf

                        {{-- Entreprise --}}
                        <div class="opacity-0 animate-fade-in-up animate-delay-1">
                            <label for="g_entreprise_nom" class="block text-sm font-semibold text-gray-700 dark:text-white/80 mb-2">
                                <i class="fa-solid fa-building text-emerald mr-1.5"></i>Nom de votre Boutique / Entreprise
                            </label>
                            <input type="text" id="g_entreprise_nom" name="entreprise_nom" value="{{ old('entreprise_nom') }}" required autofocus
                                class="w-full px-4 py-3 bg-white/60 dark:bg-white/5 border border-gray-300 dark:border-white/10 rounded-xl text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-white/30 focus:outline-none glow-input-glass transition"
                                placeholder="Ex: Ma Boutique Super">
                        </div>

                        {{-- Nom --}}
                        <div class="opacity-0 animate-fade-in-up animate-delay-2">
                            <label for="g_name" class="block text-sm font-semibold text-gray-700 dark:text-white/80 mb-2">
                                <i class="fa-solid fa-user text-emerald mr-1.5"></i>Nom Complet
                            </label>
                            <input type="text" id="g_name" name="name" value="{{ old('name') }}" required
                                class="w-full px-4 py-3 bg-white/60 dark:bg-white/5 border border-gray-300 dark:border-white/10 rounded-xl text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-white/30 focus:outline-none glow-input-glass transition"
                                placeholder="Ex: Jean-Marc Konan">
                        </div>

                        {{-- Email --}}
                        <div class="opacity-0 animate-fade-in-up animate-delay-3">
                            <label for="g_email" class="block text-sm font-semibold text-gray-700 dark:text-white/80 mb-2">
                                <i class="fa-solid fa-envelope text-emerald mr-1.5"></i>Adresse Email
                            </label>
                            <input type="email" id="g_email" name="email" value="{{ old('email') }}" required
                                class="w-full px-4 py-3 bg-white/60 dark:bg-white/5 border border-gray-300 dark:border-white/10 rounded-xl text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-white/30 focus:outline-none glow-input-glass transition"
                                placeholder="exemple@email.com">
                        </div>

                        {{-- Mot de passe --}}
                        <div class="opacity-0 animate-fade-in-up animate-delay-4">
                            <label for="g_password" class="block text-sm font-semibold text-gray-700 dark:text-white/80 mb-2">
                                <i class="fa-solid fa-lock text-emerald mr-1.5"></i>Mot de Passe
                            </label>
                            <input type="password" id="g_password" name="password" required
                                class="w-full px-4 py-3 bg-white/60 dark:bg-white/5 border border-gray-300 dark:border-white/10 rounded-xl text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-white/30 focus:outline-none glow-input-glass transition"
                                placeholder="Minimum 8 caractères">
                        </div>

                        {{-- Confirmation --}}
                        <div class="opacity-0 animate-fade-in-up animate-delay-5">
                            <label for="g_password_confirmation" class="block text-sm font-semibold text-gray-700 dark:text-white/80 mb-2">
                                <i class="fa-solid fa-shield-halved text-emerald mr-1.5"></i>Confirmer le Mot de Passe
                            </label>
                            <input type="password" id="g_password_confirmation" name="password_confirmation" required
                                class="w-full px-4 py-3 bg-white/60 dark:bg-white/5 border border-gray-300 dark:border-white/10 rounded-xl text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-white/30 focus:outline-none glow-input-glass transition"
                                placeholder="Retapez votre mot de passe">
                        </div>

                        {{-- Submit --}}
                        <button type="submit"
                            class="w-full glass-btn text-white font-bold py-3.5 rounded-xl transition duration-300 text-sm tracking-wide opacity-0 animate-fade-in-up animate-delay-5">
                            <i class="fa-solid fa-rocket mr-2"></i>Créer mon compte
                        </button>
                    </form>
                </div>

                {{-- Login link --}}
                <p class="text-center text-slate-600 dark:text-white/40 text-sm mt-6">
                    Déjà un compte ?
                    <a href="/admin/login" class="text-emerald hover:text-[#0F4A86] dark:hover:text-green-300 font-semibold transition">Se connecter</a>
                </p>
            </div>
        </main>

        {{-- Footer --}}
        <footer class="relative z-10 border-t border-gray-200 dark:border-white/5 py-4">
            <p class="text-center text-xs text-slate-500 dark:text-white/30">&copy; 2026 DLS Corporation. Tous droits réservés.</p>
        </footer>
    </div>

    {{-- =========================================================
         THEME SWITCHER SCRIPT
         ========================================================= --}}
    <script>
        (function() {
            const theme = document.body.classList.contains('theme-glass') ? 'glass' : 'minimal';
            const showId   = 'theme-' + theme;
            const hideId   = theme === 'minimal' ? 'theme-glass' : 'theme-minimal';

            const showEl = document.getElementById(showId);
            const hideEl = document.getElementById(hideId);

            if (showEl) {
                showEl.classList.remove('hidden');
                showEl.classList.add('flex');
            }
            if (hideEl) {
                hideEl.classList.add('hidden');
                hideEl.classList.remove('flex');
            }
        })();
    </script>

</body>
</html>
