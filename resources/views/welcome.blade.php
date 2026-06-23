<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DLS Corporation — PME Gestion | Système POS & Gestion Commerciale</title>
    <meta name="description" content="Solution ERP/POS complète pour PME africaines. Caisse dégradée hors-ligne, multi-dépôts, crédits clients et journal d'audit.">

    {{-- CDN Assets --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { outfit: ['Outfit', 'sans-serif'] },
                    colors: {
                        navy:    { DEFAULT: '#0F4A86', light: '#1565B8', dark: '#0A3460' },
                        emerald: { DEFAULT: '#00A651', light: '#00C85E', dark: '#008A44' },
                    }
                }
            }
        }
    </script>

    <style>
        *, *::before, *::after { font-family: 'Outfit', sans-serif; }

        /* ── Prevent FOUC ── */
        [x-cloak] { display: none !important; }

        /* ── CORPORATE THEME ── */
        .theme-corporate { background: #FFFFFF; color: #1e293b; }

        .theme-corporate .hero-gradient {
            background: linear-gradient(135deg, #f0f7ff 0%, #e8f5e9 100%);
        }

        .theme-corporate .feature-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            transition: all 0.3s ease;
        }
        .theme-corporate .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(15, 74, 134, 0.10);
            border-color: #0F4A86;
        }

        .theme-corporate .stat-card {
            background: linear-gradient(135deg, #0F4A86, #1565B8);
            color: white;
        }

        /* ── GLASSMORPHISM THEME ── */
        .theme-glass {
            background: linear-gradient(135deg, #060d1f 0%, #0A2540 30%, #0F4A86 60%, #005F35 100%);
            color: #e2e8f0;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        .theme-glass .glass-card {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.10);
            border-radius: 1.25rem;
            transition: all 0.35s ease;
        }
        .theme-glass .glass-card:hover {
            background: rgba(255, 255, 255, 0.10);
            border-color: rgba(0, 166, 81, 0.35);
            transform: translateY(-4px);
            box-shadow: 0 8px 32px rgba(0, 166, 81, 0.15);
        }

        .theme-glass .glow-text {
            text-shadow: 0 0 40px rgba(0, 166, 81, 0.30), 0 0 80px rgba(15, 74, 134, 0.20);
        }

        .theme-glass .btn-glow {
            box-shadow: 0 4px 25px rgba(0, 166, 81, 0.35);
        }
        .theme-glass .btn-glow:hover {
            box-shadow: 0 6px 35px rgba(0, 166, 81, 0.50);
            transform: translateY(-2px);
        }

        /* ── Floating bubbles ── */
        .bubble {
            position: absolute;
            border-radius: 50%;
            opacity: 0.08;
            pointer-events: none;
            animation: floatBubble linear infinite;
        }
        @keyframes floatBubble {
            0%   { transform: translateY(0) scale(1);   opacity: 0.08; }
            50%  { transform: translateY(-120px) scale(1.1); opacity: 0.12; }
            100% { transform: translateY(0) scale(1);   opacity: 0.08; }
        }

        /* ── Shared animations ── */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.7s ease-out both;
        }
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }
        .delay-500 { animation-delay: 0.5s; }

        /* ── Smooth theme toggle transition ── */
        .theme-transition {
            transition: background 0.5s ease, color 0.3s ease;
        }
    </style>
</head>

<body x-cloak
      x-data="themeManager()"
      :class="theme === 'glassmorphism' ? 'theme-glass' : 'theme-corporate'"
      class="font-outfit min-h-screen theme-transition">

    {{-- ═══════════════════════════════════════════════════════
         FLOATING BUBBLES (Glassmorphism only)
    ═══════════════════════════════════════════════════════ --}}
    <template x-if="theme === 'glassmorphism'">
        <div class="fixed inset-0 overflow-hidden pointer-events-none z-0" aria-hidden="true">
            <div class="bubble bg-emerald-400" style="width:320px;height:320px;top:10%;left:5%;animation-duration:18s;"></div>
            <div class="bubble bg-blue-400"    style="width:240px;height:240px;top:60%;right:10%;animation-duration:22s;animation-delay:3s;"></div>
            <div class="bubble bg-teal-300"    style="width:180px;height:180px;top:30%;right:30%;animation-duration:15s;animation-delay:6s;"></div>
            <div class="bubble bg-emerald-500" style="width:140px;height:140px;bottom:15%;left:25%;animation-duration:20s;animation-delay:2s;"></div>
            <div class="bubble bg-sky-400"     style="width:100px;height:100px;top:50%;left:60%;animation-duration:25s;animation-delay:8s;"></div>
            <div class="bubble bg-green-300"   style="width:200px;height:200px;bottom:30%;right:5%;animation-duration:17s;animation-delay:5s;"></div>
        </div>
    </template>


    {{-- ═══════════════════════════════════════════════════════
         HEADER / NAVIGATION
    ═══════════════════════════════════════════════════════ --}}
    <header class="relative z-20"
            :class="theme === 'glassmorphism'
                ? 'bg-white/5 backdrop-blur-md border-b border-white/10'
                : 'bg-[#0F4A86] shadow-lg'">
        <div class="container mx-auto px-6 py-4 flex items-center justify-between">
            {{-- Logo & Brand --}}
            <a href="/" class="flex items-center space-x-3 group">
                <img src="{{ asset('images/logo.png') }}"
                     class="h-10 w-auto rounded-lg bg-white p-1 shadow-sm"
                     alt="DLS Corporation Logo">
                <div class="flex flex-col">
                    <span class="font-bold text-lg tracking-tight leading-tight"
                          :class="theme === 'glassmorphism'
                              ? 'bg-gradient-to-r from-emerald-400 to-teal-200 bg-clip-text text-transparent'
                              : 'text-white'">
                        DLS Corporation
                    </span>
                    <span class="text-[10px] font-medium tracking-widest uppercase"
                          :class="theme === 'glassmorphism' ? 'text-slate-400' : 'text-blue-200'">
                        PME Gestion
                    </span>
                </div>
            </a>

            {{-- Desktop Nav --}}
            <nav class="hidden md:flex items-center space-x-2">
                {{-- Theme Toggle --}}
                <button @click="toggleTheme()"
                        class="mr-3 p-2 rounded-full transition-colors duration-300"
                        :class="theme === 'glassmorphism'
                            ? 'text-slate-300 hover:text-white hover:bg-white/10'
                            : 'text-blue-200 hover:text-white hover:bg-white/20'"
                        :title="theme === 'glassmorphism' ? 'Thème Corporate' : 'Thème Glassmorphism'">
                    <i class="fa-solid" :class="theme === 'glassmorphism' ? 'fa-sun' : 'fa-moon'"></i>
                </button>

                <a href="/register"
                   class="font-semibold px-5 py-2.5 rounded-full text-sm transition-all duration-300"
                   :class="theme === 'glassmorphism'
                       ? 'border border-white/20 text-slate-200 hover:bg-white/10'
                       : 'border-2 border-white text-white hover:bg-white hover:text-[#0F4A86]'">
                    <i class="fa-solid fa-user-plus mr-1.5"></i>S'inscrire
                </a>
                <a href="/admin/login"
                   class="font-semibold px-5 py-2.5 rounded-full text-sm transition-all duration-300"
                   :class="theme === 'glassmorphism'
                       ? 'bg-gradient-to-r from-emerald-500 to-teal-400 text-slate-950 btn-glow'
                       : 'bg-[#00A651] text-white hover:bg-[#00C85E] shadow-md'">
                    <i class="fa-solid fa-right-to-bracket mr-1.5"></i>Se Connecter
                </a>
            </nav>

            {{-- Mobile Hamburger --}}
            <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-lg"
                    :class="theme === 'glassmorphism' ? 'text-white hover:bg-white/10' : 'text-white hover:bg-white/20'">
                <i class="fa-solid fa-bars text-xl"></i>
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileOpen" x-transition class="md:hidden px-6 pb-4 space-y-3"
             :class="theme === 'glassmorphism' ? 'bg-white/5 backdrop-blur-md' : 'bg-[#0A3460]'">
            <a href="/register" class="block text-center font-semibold px-5 py-2.5 rounded-full text-sm transition-all"
               :class="theme === 'glassmorphism'
                   ? 'border border-white/20 text-slate-200 hover:bg-white/10'
                   : 'border-2 border-white text-white hover:bg-white hover:text-[#0F4A86]'">
                <i class="fa-solid fa-user-plus mr-1.5"></i>S'inscrire
            </a>
            <a href="/admin/login" class="block text-center font-semibold px-5 py-2.5 rounded-full text-sm transition-all"
               :class="theme === 'glassmorphism'
                   ? 'bg-gradient-to-r from-emerald-500 to-teal-400 text-slate-950'
                   : 'bg-[#00A651] text-white'">
                <i class="fa-solid fa-right-to-bracket mr-1.5"></i>Se Connecter
            </a>
            <button @click="toggleTheme()" class="w-full text-center text-sm py-2 rounded-full transition-all"
                    :class="theme === 'glassmorphism' ? 'text-slate-300 hover:bg-white/10' : 'text-blue-200 hover:bg-white/20'">
                <i class="fa-solid mr-1" :class="theme === 'glassmorphism' ? 'fa-sun' : 'fa-moon'"></i>
                <span x-text="theme === 'glassmorphism' ? 'Mode Corporate' : 'Mode Glassmorphism'"></span>
            </button>
        </div>
    </header>


    {{-- ═══════════════════════════════════════════════════════
         HERO SECTION
    ═══════════════════════════════════════════════════════ --}}
    <section class="relative z-10 overflow-hidden"
             :class="theme === 'glassmorphism' ? '' : 'hero-gradient'">
        <div class="container mx-auto px-6 py-20 lg:py-28">
            <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-16">

                {{-- Left: Copy --}}
                <div class="lg:w-1/2 text-center lg:text-left space-y-7 animate-fade-in-up">
                    {{-- Badge --}}
                    <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-semibold tracking-wide"
                          :class="theme === 'glassmorphism'
                              ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/25'
                              : 'bg-[#00A651]/10 text-[#00A651] border border-[#00A651]/25'">
                        <i class="fa-solid fa-rocket mr-1.5"></i>Solution ERP/POS tout-en-un
                    </span>

                    {{-- Heading --}}
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.1]"
                        :class="theme === 'glassmorphism' ? 'text-white glow-text' : 'text-slate-900'">
                        Gérez votre activité
                        <br class="hidden md:block">
                        <span :class="theme === 'glassmorphism'
                                  ? 'bg-gradient-to-r from-emerald-400 via-teal-300 to-sky-400 bg-clip-text text-transparent'
                                  : 'text-[#0F4A86]'">
                            en toute simplicité
                        </span>
                    </h1>

                    {{-- Subtitle --}}
                    <p class="text-lg max-w-xl mx-auto lg:mx-0 leading-relaxed"
                       :class="theme === 'glassmorphism' ? 'text-slate-400' : 'text-slate-600'">
                        Point de vente, gestion de stocks multi-dépôts, suivi des crédits clients et journal d'audit complet.
                        Une plateforme conçue pour les PME africaines, fonctionnelle même <strong>hors connexion</strong>.
                    </p>

                    {{-- CTA Buttons --}}
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="/register"
                           class="inline-flex items-center justify-center font-bold px-8 py-3.5 rounded-full text-base transition-all duration-300"
                           :class="theme === 'glassmorphism'
                               ? 'bg-gradient-to-r from-emerald-500 to-teal-400 text-slate-950 btn-glow'
                               : 'bg-[#00A651] hover:bg-[#00C85E] text-white shadow-lg shadow-green-500/25'">
                            <i class="fa-solid fa-user-plus mr-2"></i>S'inscrire Gratuitement
                        </a>
                        <a href="/admin/login"
                           class="inline-flex items-center justify-center font-bold px-8 py-3.5 rounded-full text-base transition-all duration-300"
                           :class="theme === 'glassmorphism'
                               ? 'border border-white/20 text-slate-200 hover:bg-white/10'
                               : 'border-2 border-[#0F4A86] text-[#0F4A86] hover:bg-[#0F4A86] hover:text-white'">
                            <i class="fa-solid fa-right-to-bracket mr-2"></i>Se Connecter
                        </a>
                    </div>
                </div>

                {{-- Right: Interactive Dashboard Preview --}}
                <div class="lg:w-1/2 w-full max-w-lg mx-auto animate-fade-in-up delay-200"
                     x-data="{ activeTab: 0 }">
                    <div class="p-6 rounded-2xl shadow-2xl"
                         :class="theme === 'glassmorphism'
                             ? 'glass-card'
                             : 'bg-white border border-slate-200'">

                        {{-- Window dots --}}
                        <div class="flex space-x-2 mb-5">
                            <div class="h-3 w-3 rounded-full bg-red-400"></div>
                            <div class="h-3 w-3 rounded-full bg-yellow-400"></div>
                            <div class="h-3 w-3 rounded-full bg-green-400"></div>
                        </div>

                        {{-- Header bar --}}
                        <div class="flex items-center justify-between border-b pb-3 mb-4"
                             :class="theme === 'glassmorphism' ? 'border-white/10' : 'border-slate-200'">
                            <span class="text-sm font-semibold"
                                  :class="theme === 'glassmorphism' ? 'text-slate-400' : 'text-slate-500'">
                                <i class="fa-solid fa-chart-line mr-1.5"></i>Tableau de bord
                            </span>
                            <span class="text-[11px] px-2.5 py-0.5 rounded-full font-medium"
                                  :class="theme === 'glassmorphism'
                                      ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30'
                                      : 'bg-green-100 text-green-700'">
                                <i class="fa-solid fa-circle text-[6px] mr-1 animate-pulse"></i>En ligne
                            </span>
                        </div>

                        {{-- Dashboard Tabs --}}
                        <div class="flex space-x-1 mb-4">
                            <template x-for="(tab, i) in ['Ventes', 'Stock', 'Crédits']" :key="i">
                                <button @click="activeTab = i"
                                        class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors"
                                        :class="activeTab === i
                                            ? (theme === 'glassmorphism'
                                                ? 'bg-emerald-500/20 text-emerald-400'
                                                : 'bg-[#0F4A86] text-white')
                                            : (theme === 'glassmorphism'
                                                ? 'text-slate-400 hover:text-slate-200'
                                                : 'text-slate-500 hover:text-slate-700')"
                                        x-text="tab">
                                </button>
                            </template>
                        </div>

                        {{-- Widget Cards --}}
                        <div class="grid grid-cols-2 gap-3">
                            <div class="p-4 rounded-xl"
                                 :class="theme === 'glassmorphism'
                                     ? 'bg-emerald-500/10 border border-emerald-500/20'
                                     : 'bg-green-50 border border-green-200'">
                                <span class="text-[11px] font-semibold block mb-1"
                                      :class="theme === 'glassmorphism' ? 'text-emerald-400' : 'text-green-600'">
                                    Chiffre d'Affaires
                                </span>
                                <span class="text-xl font-bold block"
                                      :class="theme === 'glassmorphism' ? 'text-white' : 'text-slate-900'">
                                    2 450 000
                                </span>
                                <span class="text-[10px] mt-1 block"
                                      :class="theme === 'glassmorphism' ? 'text-emerald-400' : 'text-green-600'">
                                    <i class="fa-solid fa-arrow-trend-up"></i> +18% ce mois
                                </span>
                            </div>
                            <div class="p-4 rounded-xl"
                                 :class="theme === 'glassmorphism'
                                     ? 'bg-amber-500/10 border border-amber-500/20'
                                     : 'bg-amber-50 border border-amber-200'">
                                <span class="text-[11px] font-semibold block mb-1"
                                      :class="theme === 'glassmorphism' ? 'text-amber-400' : 'text-amber-600'">
                                    Crédits en Cours
                                </span>
                                <span class="text-xl font-bold block"
                                      :class="theme === 'glassmorphism' ? 'text-white' : 'text-slate-900'">
                                    475 000
                                </span>
                                <span class="text-[10px] mt-1 block"
                                      :class="theme === 'glassmorphism' ? 'text-amber-400' : 'text-amber-600'">
                                    <i class="fa-solid fa-users"></i> 3 clients actifs
                                </span>
                            </div>
                        </div>

                        {{-- Console line --}}
                        <div class="mt-4 p-3 rounded-lg font-mono text-[11px]"
                             :class="theme === 'glassmorphism'
                                 ? 'bg-slate-900/50 text-slate-400 border border-white/5'
                                 : 'bg-slate-100 text-slate-500 border border-slate-200'">
                            <span :class="theme === 'glassmorphism' ? 'text-emerald-400' : 'text-green-600'">&gt;</span>
                            Synchronisation complète — 247 produits · 12 dépôts
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- ═══════════════════════════════════════════════════════
         FEATURES GRID
    ═══════════════════════════════════════════════════════ --}}
    <section class="relative z-10 py-20 lg:py-24">
        <div class="container mx-auto px-6">
            {{-- Section header --}}
            <div class="text-center max-w-2xl mx-auto mb-14 animate-fade-in-up">
                <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight mb-4"
                    :class="theme === 'glassmorphism' ? 'text-white glow-text' : 'text-slate-900'">
                    Fonctionnalités Clés
                </h2>
                <p class="text-base"
                   :class="theme === 'glassmorphism' ? 'text-slate-400' : 'text-slate-500'">
                    Tout ce dont votre entreprise a besoin pour fonctionner efficacement, du point de vente à la comptabilité.
                </p>
            </div>

            {{-- Cards Grid --}}
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">

                {{-- Feature 1: Caisse POS --}}
                <div class="p-6 animate-fade-in-up delay-100"
                     :class="theme === 'glassmorphism' ? 'glass-card' : 'feature-card'">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-5"
                         :class="theme === 'glassmorphism'
                             ? 'bg-emerald-500/15 text-emerald-400'
                             : 'bg-[#00A651]/10 text-[#00A651]'">
                        <i class="fa-solid fa-cash-register text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2"
                        :class="theme === 'glassmorphism' ? 'text-white' : 'text-slate-900'">
                        Caisse POS
                    </h3>
                    <p class="text-sm leading-relaxed"
                       :class="theme === 'glassmorphism' ? 'text-slate-400' : 'text-slate-500'">
                        Interface de vente rapide avec mode hors-ligne intégré. Scannez, encaissez et imprimez les reçus même sans Internet.
                    </p>
                </div>

                {{-- Feature 2: Multi-Dépôts --}}
                <div class="p-6 animate-fade-in-up delay-200"
                     :class="theme === 'glassmorphism' ? 'glass-card' : 'feature-card'">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-5"
                         :class="theme === 'glassmorphism'
                             ? 'bg-sky-500/15 text-sky-400'
                             : 'bg-[#0F4A86]/10 text-[#0F4A86]'">
                        <i class="fa-solid fa-warehouse text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2"
                        :class="theme === 'glassmorphism' ? 'text-white' : 'text-slate-900'">
                        Multi-Dépôts
                    </h3>
                    <p class="text-sm leading-relaxed"
                       :class="theme === 'glassmorphism' ? 'text-slate-400' : 'text-slate-500'">
                        Gérez plusieurs entrepôts et points de stockage. Transferts inter-dépôts, unités de conversion et inventaire en temps réel.
                    </p>
                </div>

                {{-- Feature 3: Crédits Clients --}}
                <div class="p-6 animate-fade-in-up delay-300"
                     :class="theme === 'glassmorphism' ? 'glass-card' : 'feature-card'">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-5"
                         :class="theme === 'glassmorphism'
                             ? 'bg-amber-500/15 text-amber-400'
                             : 'bg-amber-500/10 text-amber-600'">
                        <i class="fa-solid fa-hand-holding-dollar text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2"
                        :class="theme === 'glassmorphism' ? 'text-white' : 'text-slate-900'">
                        Crédits Clients
                    </h3>
                    <p class="text-sm leading-relaxed"
                       :class="theme === 'glassmorphism' ? 'text-slate-400' : 'text-slate-500'">
                        Carnet de crédits complet. Accordez des délais de paiement, suivez les soldes et recevez des alertes d'échéance.
                    </p>
                </div>

                {{-- Feature 4: Journal d'Audit --}}
                <div class="p-6 animate-fade-in-up delay-400"
                     :class="theme === 'glassmorphism' ? 'glass-card' : 'feature-card'">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-5"
                         :class="theme === 'glassmorphism'
                             ? 'bg-purple-500/15 text-purple-400'
                             : 'bg-purple-500/10 text-purple-600'">
                        <i class="fa-solid fa-shield-halved text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2"
                        :class="theme === 'glassmorphism' ? 'text-white' : 'text-slate-900'">
                        Journal d'Audit
                    </h3>
                    <p class="text-sm leading-relaxed"
                       :class="theme === 'glassmorphism' ? 'text-slate-400' : 'text-slate-500'">
                        Traçabilité totale de chaque opération. Historique horodaté, identifiant utilisateur et conformité réglementaire.
                    </p>
                </div>
            </div>
        </div>
    </section>


    {{-- ═══════════════════════════════════════════════════════
         STATISTICS SECTION
    ═══════════════════════════════════════════════════════ --}}
    <section class="relative z-10 py-16">
        <div class="container mx-auto px-6">
            <div class="rounded-3xl p-10 md:p-14"
                 :class="theme === 'glassmorphism'
                     ? 'glass-card'
                     : 'stat-card'">
                <div class="text-center mb-10">
                    <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight mb-3"
                        :class="theme === 'glassmorphism' ? 'text-white glow-text' : 'text-white'">
                        La Confiance en Chiffres
                    </h2>
                    <p :class="theme === 'glassmorphism' ? 'text-slate-400' : 'text-blue-200'">
                        Des résultats concrets pour des entreprises qui grandissent.
                    </p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                    {{-- Stat 1 --}}
                    <div class="animate-fade-in-up delay-100">
                        <div class="text-4xl md:text-5xl font-extrabold mb-2"
                             :class="theme === 'glassmorphism'
                                 ? 'bg-gradient-to-r from-emerald-400 to-teal-300 bg-clip-text text-transparent'
                                 : 'text-white'">
                            250<span class="text-2xl">+</span>
                        </div>
                        <div class="text-sm font-medium"
                             :class="theme === 'glassmorphism' ? 'text-slate-400' : 'text-blue-200'">
                            Entreprises Actives
                        </div>
                    </div>
                    {{-- Stat 2 --}}
                    <div class="animate-fade-in-up delay-200">
                        <div class="text-4xl md:text-5xl font-extrabold mb-2"
                             :class="theme === 'glassmorphism'
                                 ? 'bg-gradient-to-r from-sky-400 to-blue-300 bg-clip-text text-transparent'
                                 : 'text-white'">
                            99.8<span class="text-2xl">%</span>
                        </div>
                        <div class="text-sm font-medium"
                             :class="theme === 'glassmorphism' ? 'text-slate-400' : 'text-blue-200'">
                            Disponibilité Serveur
                        </div>
                    </div>
                    {{-- Stat 3 --}}
                    <div class="animate-fade-in-up delay-300">
                        <div class="text-4xl md:text-5xl font-extrabold mb-2"
                             :class="theme === 'glassmorphism'
                                 ? 'bg-gradient-to-r from-amber-400 to-orange-300 bg-clip-text text-transparent'
                                 : 'text-white'">
                            1.2<span class="text-2xl">M</span>
                        </div>
                        <div class="text-sm font-medium"
                             :class="theme === 'glassmorphism' ? 'text-slate-400' : 'text-blue-200'">
                            Transactions Traitées
                        </div>
                    </div>
                    {{-- Stat 4 --}}
                    <div class="animate-fade-in-up delay-400">
                        <div class="text-4xl md:text-5xl font-extrabold mb-2"
                             :class="theme === 'glassmorphism'
                                 ? 'bg-gradient-to-r from-purple-400 to-pink-300 bg-clip-text text-transparent'
                                 : 'text-white'">
                            24<span class="text-2xl">/7</span>
                        </div>
                        <div class="text-sm font-medium"
                             :class="theme === 'glassmorphism' ? 'text-slate-400' : 'text-blue-200'">
                            Support Technique
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- ═══════════════════════════════════════════════════════
         CALL-TO-ACTION BANNER
    ═══════════════════════════════════════════════════════ --}}
    <section class="relative z-10 py-16">
        <div class="container mx-auto px-6 text-center">
            <div class="max-w-2xl mx-auto space-y-6 animate-fade-in-up">
                <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight"
                    :class="theme === 'glassmorphism' ? 'text-white glow-text' : 'text-slate-900'">
                    Prêt à transformer votre gestion ?
                </h2>
                <p class="text-lg"
                   :class="theme === 'glassmorphism' ? 'text-slate-400' : 'text-slate-500'">
                    Créez votre compte en moins de 2 minutes et commencez à vendre dès aujourd'hui. Aucune carte bancaire requise.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center pt-2">
                    <a href="/register"
                       class="inline-flex items-center justify-center font-bold px-10 py-4 rounded-full text-base transition-all duration-300"
                       :class="theme === 'glassmorphism'
                           ? 'bg-gradient-to-r from-emerald-500 to-teal-400 text-slate-950 btn-glow'
                           : 'bg-[#00A651] hover:bg-[#00C85E] text-white shadow-lg shadow-green-500/25'">
                        <i class="fa-solid fa-rocket mr-2"></i>Commencer Maintenant
                    </a>
                    <a href="/admin/login"
                       class="inline-flex items-center justify-center font-bold px-10 py-4 rounded-full text-base transition-all duration-300"
                       :class="theme === 'glassmorphism'
                           ? 'border border-white/20 text-slate-200 hover:bg-white/10'
                           : 'border-2 border-[#0F4A86] text-[#0F4A86] hover:bg-[#0F4A86] hover:text-white'">
                        <i class="fa-solid fa-arrow-right-to-bracket mr-2"></i>J'ai déjà un compte
                    </a>
                </div>
            </div>
        </div>
    </section>


    {{-- ═══════════════════════════════════════════════════════
         FOOTER
    ═══════════════════════════════════════════════════════ --}}
    <footer class="relative z-10 mt-8"
            :class="theme === 'glassmorphism'
                ? 'border-t border-white/10 bg-black/20 backdrop-blur-sm'
                : 'border-t border-slate-200 bg-slate-50'">
        <div class="container mx-auto px-6 py-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                {{-- Left: Brand --}}
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('images/logo.png') }}"
                         class="h-8 w-auto rounded bg-white p-0.5" alt="Logo">
                    <span class="font-semibold text-sm"
                          :class="theme === 'glassmorphism' ? 'text-slate-300' : 'text-slate-700'">
                        DLS Corporation
                    </span>
                </div>

                {{-- Center: Copyright --}}
                <p class="text-xs text-center"
                   :class="theme === 'glassmorphism' ? 'text-slate-500' : 'text-slate-400'">
                    &copy; {{ date('Y') }} DLS Corporation. Tous droits réservés.
                    <br class="sm:hidden">
                    <span class="hidden sm:inline"> · </span>Propulsé par Laravel & Filament.
                </p>

                {{-- Right: Links --}}
                <div class="flex items-center space-x-5 text-sm font-medium">
                    <a href="/register"
                       class="transition-colors"
                       :class="theme === 'glassmorphism'
                           ? 'text-slate-400 hover:text-emerald-400'
                           : 'text-slate-500 hover:text-[#0F4A86]'">
                        Inscription
                    </a>
                    <a href="/admin/login"
                       class="transition-colors"
                       :class="theme === 'glassmorphism'
                           ? 'text-slate-400 hover:text-emerald-400'
                           : 'text-slate-500 hover:text-[#0F4A86]'">
                        Connexion
                    </a>
                    <a href="/admin/login"
                       class="transition-colors"
                       :class="theme === 'glassmorphism'
                           ? 'text-slate-400 hover:text-emerald-400'
                           : 'text-slate-500 hover:text-[#0F4A86]'">
                        Dashboard
                    </a>
                </div>
            </div>
        </div>
    </footer>


    {{-- ═══════════════════════════════════════════════════════
         ALPINE.JS THEME MANAGER
    ═══════════════════════════════════════════════════════ --}}
    <script>
        function themeManager() {
            return {
                theme: 'corporate',
                mobileOpen: false,

                init() {
                    this.theme = this.getCookie('pme_theme') || 'corporate';
                    if (this.theme !== 'corporate' && this.theme !== 'glassmorphism') {
                        this.theme = 'corporate';
                    }
                },

                toggleTheme() {
                    this.theme = this.theme === 'corporate' ? 'glassmorphism' : 'corporate';
                    this.setCookie('pme_theme', this.theme, 365);
                },

                getCookie(name) {
                    const match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
                    return match ? decodeURIComponent(match[2]) : null;
                },

                setCookie(name, value, days) {
                    const d = new Date();
                    d.setTime(d.getTime() + (days * 24 * 60 * 60 * 1000));
                    document.cookie = name + '=' + encodeURIComponent(value) +
                        ';expires=' + d.toUTCString() +
                        ';path=/;SameSite=Lax';
                }
            };
        }
    </script>

</body>
</html>
