<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — DLS Corporation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background: radial-gradient(circle at 10% 20%, rgb(15, 23, 42) 0%, rgb(9, 13, 26) 90%);
        }
        .glow { box-shadow: 0 0 40px rgba(16, 185, 129, 0.15); }
        .glow-input:focus {
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25);
            border-color: #10b981;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up { animation: fadeInUp 0.6s ease-out forwards; }
        .animate-delay-1 { animation-delay: 0.1s; }
        .animate-delay-2 { animation-delay: 0.2s; }
        .animate-delay-3 { animation-delay: 0.3s; }
        .animate-delay-4 { animation-delay: 0.4s; }
    </style>
</head>
<body class="text-slate-200 min-h-screen flex flex-col">

    <!-- Header -->
    <header class="container mx-auto px-6 py-6 flex justify-between items-center">
        <a href="/" class="flex items-center space-x-3">
            <img src="{{ asset('images/logo.png') }}" class="h-10 w-auto object-contain rounded bg-white p-1" alt="Logo">
            <span class="font-bold text-xl tracking-tight bg-gradient-to-r from-emerald-400 to-teal-200 bg-clip-text text-transparent">DLS CORPORATION</span>
        </a>
        <a href="/admin/login" class="text-sm text-slate-400 hover:text-emerald-400 transition">
            <i class="fa-solid fa-right-to-bracket mr-1"></i>Déjà inscrit ? Se connecter
        </a>
    </header>

    <!-- Main -->
    <main class="flex-grow flex items-center justify-center px-6 py-12 relative">
        <!-- Background glow -->
        <div class="absolute top-1/4 left-1/3 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-1/4 right-1/4 w-72 h-72 bg-teal-500/5 rounded-full blur-3xl pointer-events-none"></div>

        <div class="w-full max-w-md relative z-10">
            <!-- Title -->
            <div class="text-center mb-8 opacity-0 animate-fade-in-up">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-emerald-500/10 rounded-2xl mb-4 border border-emerald-500/20">
                    <i class="fa-solid fa-user-plus text-2xl text-emerald-400"></i>
                </div>
                <h1 class="text-3xl font-bold text-white mb-2">Créer un compte</h1>
                <p class="text-slate-400 text-sm">Inscrivez-vous pour accéder au système de gestion</p>
            </div>

            <!-- Flash messages -->
            @if(session('success'))
                <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 px-4 py-3 rounded-xl mb-6 text-sm flex items-center">
                    <i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-500/10 border border-red-500/30 text-red-400 px-4 py-3 rounded-xl mb-6 text-sm">
                    <div class="flex items-center mb-1"><i class="fa-solid fa-circle-exclamation mr-2"></i><strong>Erreurs :</strong></div>
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Card -->
            <div class="bg-slate-900/60 backdrop-blur-xl border border-slate-800 rounded-2xl p-8 glow opacity-0 animate-fade-in-up animate-delay-1">
                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <!-- Nom de l'entreprise -->
                    <div class="opacity-0 animate-fade-in-up">
                        <label for="entreprise_nom" class="block text-sm font-semibold text-slate-300 mb-2">
                            <i class="fa-solid fa-building text-emerald-400 mr-1.5"></i>Nom de votre Boutique / Entreprise
                        </label>
                        <input type="text" id="entreprise_nom" name="entreprise_nom" value="{{ old('entreprise_nom') }}" required autofocus
                            class="w-full px-4 py-3 bg-slate-800/80 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none glow-input transition"
                            placeholder="Ex: Ma Boutique Super">
                    </div>

                    <!-- Nom Complet -->
                    <div class="opacity-0 animate-fade-in-up animate-delay-1">
                        <label for="name" class="block text-sm font-semibold text-slate-300 mb-2">
                            <i class="fa-solid fa-user text-emerald-400 mr-1.5"></i>Nom Complet
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                            class="w-full px-4 py-3 bg-slate-800/80 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none glow-input transition"
                            placeholder="Ex: Jean-Marc Konan">
                    </div>

                    <!-- Email -->
                    <div class="opacity-0 animate-fade-in-up animate-delay-2">
                        <label for="email" class="block text-sm font-semibold text-slate-300 mb-2">
                            <i class="fa-solid fa-envelope text-emerald-400 mr-1.5"></i>Adresse Email
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                            class="w-full px-4 py-3 bg-slate-800/80 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none glow-input transition"
                            placeholder="exemple@email.com">
                    </div>

                    <!-- Mot de passe -->
                    <div class="opacity-0 animate-fade-in-up animate-delay-3">
                        <label for="password" class="block text-sm font-semibold text-slate-300 mb-2">
                            <i class="fa-solid fa-lock text-emerald-400 mr-1.5"></i>Mot de Passe
                        </label>
                        <input type="password" id="password" name="password" required
                            class="w-full px-4 py-3 bg-slate-800/80 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none glow-input transition"
                            placeholder="Minimum 8 caractères">
                    </div>

                    <!-- Confirmation -->
                    <div class="opacity-0 animate-fade-in-up animate-delay-4">
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-300 mb-2">
                            <i class="fa-solid fa-shield-check text-emerald-400 mr-1.5"></i>Confirmer le Mot de Passe
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                            class="w-full px-4 py-3 bg-slate-800/80 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none glow-input transition"
                            placeholder="Retapez votre mot de passe">
                    </div>

                    <!-- Submit -->
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-slate-950 font-bold py-3.5 rounded-xl transition duration-300 shadow-lg glow text-sm tracking-wide">
                        <i class="fa-solid fa-rocket mr-2"></i>Créer mon compte
                    </button>
                </form>
            </div>

            <!-- Footer link -->
            <p class="text-center text-slate-500 text-sm mt-6">
                Déjà un compte ?
                <a href="/admin/login" class="text-emerald-400 hover:text-emerald-300 font-semibold transition">Se connecter</a>
            </p>
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-900 bg-slate-950/30 py-4">
        <p class="text-center text-xs text-slate-600">&copy; 2026 DLS Corporation. Tous droits réservés.</p>
    </footer>

</body>
</html>
