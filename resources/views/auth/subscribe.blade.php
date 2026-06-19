<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abonnement — DLS Corporation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background: radial-gradient(circle at 10% 20%, rgb(15, 23, 42) 0%, rgb(9, 13, 26) 90%);
        }
        .glow { box-shadow: 0 0 40px rgba(16, 185, 129, 0.15); }
        .glow-gold { box-shadow: 0 0 40px rgba(234, 179, 8, 0.15); }
        .glow-purple { box-shadow: 0 0 40px rgba(147, 51, 234, 0.15); }
        .glow-input:focus {
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25);
            border-color: #10b981;
        }
        .plan-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .plan-card:hover { transform: translateY(-4px); }
        .plan-card.selected { transform: translateY(-4px) scale(1.02); }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulse-ring {
            0% { transform: scale(0.8); opacity: 1; }
            100% { transform: scale(2); opacity: 0; }
        }
        @keyframes progress-fill {
            from { width: 0%; }
            to { width: 100%; }
        }
        .animate-fade-in-up { animation: fadeInUp 0.6s ease-out forwards; }
        .animate-delay-1 { animation-delay: 0.15s; }
        .animate-delay-2 { animation-delay: 0.3s; }
        .animate-delay-3 { animation-delay: 0.45s; }
        .progress-bar { animation: progress-fill 3s ease-in-out forwards; }
    </style>
</head>
<body class="text-slate-200 min-h-screen flex flex-col"
      x-data="{
          step: 1,
          selectedPlan: '',
          planName: '',
          planPrice: '',
          cardNumber: '',
          cardExpiry: '',
          cardCvv: '',
          processing: false,
          get formattedCard() {
              let v = this.cardNumber.replace(/\D/g, '').substring(0, 16);
              let parts = [];
              for (let i = 0; i < v.length; i += 4) parts.push(v.substring(i, i + 4));
              return parts.join(' ');
          },
          get formattedExpiry() {
              let v = this.cardExpiry.replace(/\D/g, '').substring(0, 4);
              if (v.length > 2) return v.substring(0, 2) + '/' + v.substring(2);
              return v;
          },
          formatCardInput() { this.cardNumber = this.formattedCard; },
          formatExpiryInput() { this.cardExpiry = this.formattedExpiry; },
          selectPlan(plan, name, price) {
              this.selectedPlan = plan;
              this.planName = name;
              this.planPrice = price;
              this.step = 2;
              window.scrollTo({ top: 0, behavior: 'smooth' });
          },
          submitPayment() {
              this.processing = true;
              setTimeout(() => {
                  document.getElementById('payment-form').submit();
              }, 3000);
          }
      }">

    <!-- Header -->
    <header class="container mx-auto px-6 py-6 flex justify-between items-center relative z-10">
        <a href="/" class="flex items-center space-x-3">
            <img src="{{ asset('images/logo.png') }}" class="h-10 w-auto object-contain rounded bg-white p-1" alt="Logo">
            <span class="font-bold text-xl tracking-tight bg-gradient-to-r from-emerald-400 to-teal-200 bg-clip-text text-transparent">DLS CORPORATION</span>
        </a>
        <div class="flex items-center space-x-3">
            <span class="text-sm text-slate-500">
                <i class="fa-solid fa-user mr-1"></i>{{ $user->name }}
            </span>
        </div>
    </header>

    <!-- Flash messages -->
    <div class="container mx-auto px-6">
        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 px-4 py-3 rounded-xl mb-4 text-sm flex items-center max-w-3xl mx-auto">
                <i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}
            </div>
        @endif
        @if(session('warning'))
            <div class="bg-amber-500/10 border border-amber-500/30 text-amber-400 px-4 py-3 rounded-xl mb-4 text-sm flex items-center max-w-3xl mx-auto">
                <i class="fa-solid fa-triangle-exclamation mr-2"></i>{{ session('warning') }}
            </div>
        @endif
        @if($errors->any())
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 px-4 py-3 rounded-xl mb-4 text-sm max-w-3xl mx-auto">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <main class="flex-grow container mx-auto px-6 py-8 relative">
        <!-- Background glow -->
        <div class="absolute top-1/4 left-1/3 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-1/4 right-1/4 w-72 h-72 bg-purple-500/5 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Progress Steps -->
        <div class="max-w-md mx-auto mb-10 relative z-10">
            <div class="flex items-center justify-center space-x-4">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-full bg-emerald-500 flex items-center justify-center text-sm font-bold text-slate-950">
                        <i class="fa-solid fa-check text-xs"></i>
                    </div>
                    <span class="text-sm font-medium text-emerald-400">Inscription</span>
                </div>
                <div class="w-12 h-0.5" :class="step >= 2 ? 'bg-emerald-500' : 'bg-slate-700'"></div>
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold"
                         :class="step >= 1 ? 'bg-emerald-500 text-slate-950' : 'bg-slate-800 text-slate-500 border border-slate-700'">
                        <span x-text="step >= 2 ? '' : '2'"></span>
                        <i x-show="step >= 2" class="fa-solid fa-check text-xs"></i>
                    </div>
                    <span class="text-sm font-medium" :class="step >= 1 ? 'text-emerald-400' : 'text-slate-500'">Abonnement</span>
                </div>
                <div class="w-12 h-0.5" :class="step >= 2 ? 'bg-emerald-500' : 'bg-slate-700'"></div>
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold"
                         :class="step >= 2 ? 'bg-emerald-500 text-slate-950' : 'bg-slate-800 text-slate-500 border border-slate-700'">
                        3
                    </div>
                    <span class="text-sm font-medium" :class="step >= 2 ? 'text-emerald-400' : 'text-slate-500'">Paiement</span>
                </div>
            </div>
        </div>

        <!-- ==================== STEP 1: Choose Plan ==================== -->
        <div x-show="step === 1" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0" class="relative z-10">
            <div class="text-center mb-10">
                <h1 class="text-3xl md:text-4xl font-bold text-white mb-3">Choisissez votre plan</h1>
                <p class="text-slate-400 max-w-lg mx-auto">Sélectionnez l'abonnement qui correspond aux besoins de votre entreprise. Tous les plans incluent les mises à jour et le support.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-6 max-w-5xl mx-auto">

                <!-- STARTER -->
                <div class="plan-card bg-slate-900/60 backdrop-blur-xl border border-slate-800 rounded-2xl p-6 relative cursor-pointer glow opacity-0 animate-fade-in-up"
                     :class="selectedPlan === 'STARTER' ? 'selected border-emerald-500/50' : ''"
                     @click="selectPlan('STARTER', 'Starter', '5 000')">
                    <div class="mb-6">
                        <div class="inline-flex items-center justify-center w-12 h-12 bg-emerald-500/10 rounded-xl mb-4">
                            <i class="fa-solid fa-seedling text-xl text-emerald-400"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white">Starter</h3>
                        <p class="text-slate-500 text-sm mt-1">Idéal pour démarrer</p>
                    </div>
                    <div class="mb-6">
                        <span class="text-4xl font-extrabold text-white">5 000</span>
                        <span class="text-slate-400 text-sm ml-1">FCFA/mois</span>
                    </div>
                    <ul class="space-y-3 mb-8 text-sm">
                        <li class="flex items-center text-slate-300"><i class="fa-solid fa-check text-emerald-400 mr-2.5 text-xs"></i>1 Poste de caisse</li>
                        <li class="flex items-center text-slate-300"><i class="fa-solid fa-check text-emerald-400 mr-2.5 text-xs"></i>1 Dépôt</li>
                        <li class="flex items-center text-slate-300"><i class="fa-solid fa-check text-emerald-400 mr-2.5 text-xs"></i>100 Produits max</li>
                        <li class="flex items-center text-slate-300"><i class="fa-solid fa-check text-emerald-400 mr-2.5 text-xs"></i>Support par email</li>
                        <li class="flex items-center text-slate-600"><i class="fa-solid fa-xmark text-slate-700 mr-2.5 text-xs"></i>Multi-utilisateurs</li>
                        <li class="flex items-center text-slate-600"><i class="fa-solid fa-xmark text-slate-700 mr-2.5 text-xs"></i>Rapports avancés</li>
                    </ul>
                    <button class="w-full py-3 rounded-xl border border-emerald-500/30 text-emerald-400 font-semibold text-sm hover:bg-emerald-500/10 transition">
                        Choisir Starter
                    </button>
                </div>

                <!-- PRO (Featured) -->
                <div class="plan-card bg-slate-900/60 backdrop-blur-xl border-2 border-amber-500/40 rounded-2xl p-6 relative cursor-pointer glow-gold opacity-0 animate-fade-in-up animate-delay-1"
                     :class="selectedPlan === 'PRO' ? 'selected border-amber-500' : ''"
                     @click="selectPlan('PRO', 'Pro', '15 000')">
                    <!-- Popular badge -->
                    <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                        <span class="bg-gradient-to-r from-amber-500 to-yellow-500 text-slate-950 text-xs font-bold px-4 py-1 rounded-full shadow-lg">
                            <i class="fa-solid fa-crown mr-1"></i>POPULAIRE
                        </span>
                    </div>
                    <div class="mb-6 mt-2">
                        <div class="inline-flex items-center justify-center w-12 h-12 bg-amber-500/10 rounded-xl mb-4">
                            <i class="fa-solid fa-bolt text-xl text-amber-400"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white">Pro</h3>
                        <p class="text-slate-500 text-sm mt-1">Pour les PME en croissance</p>
                    </div>
                    <div class="mb-6">
                        <span class="text-4xl font-extrabold text-white">15 000</span>
                        <span class="text-slate-400 text-sm ml-1">FCFA/mois</span>
                    </div>
                    <ul class="space-y-3 mb-8 text-sm">
                        <li class="flex items-center text-slate-300"><i class="fa-solid fa-check text-amber-400 mr-2.5 text-xs"></i>3 Postes de caisse</li>
                        <li class="flex items-center text-slate-300"><i class="fa-solid fa-check text-amber-400 mr-2.5 text-xs"></i>Multi-dépôts illimités</li>
                        <li class="flex items-center text-slate-300"><i class="fa-solid fa-check text-amber-400 mr-2.5 text-xs"></i>Produits illimités</li>
                        <li class="flex items-center text-slate-300"><i class="fa-solid fa-check text-amber-400 mr-2.5 text-xs"></i>5 Utilisateurs</li>
                        <li class="flex items-center text-slate-300"><i class="fa-solid fa-check text-amber-400 mr-2.5 text-xs"></i>Rapports détaillés</li>
                        <li class="flex items-center text-slate-300"><i class="fa-solid fa-check text-amber-400 mr-2.5 text-xs"></i>Support prioritaire</li>
                    </ul>
                    <button class="w-full py-3 rounded-xl bg-gradient-to-r from-amber-500 to-yellow-500 text-slate-950 font-bold text-sm hover:from-amber-400 hover:to-yellow-400 transition shadow-lg">
                        Choisir Pro
                    </button>
                </div>

                <!-- ENTERPRISE -->
                <div class="plan-card bg-slate-900/60 backdrop-blur-xl border border-purple-500/30 rounded-2xl p-6 relative cursor-pointer glow-purple opacity-0 animate-fade-in-up animate-delay-2"
                     :class="selectedPlan === 'ENTERPRISE' ? 'selected border-purple-500' : ''"
                     @click="selectPlan('ENTERPRISE', 'Enterprise', '35 000')">
                    <div class="mb-6">
                        <div class="inline-flex items-center justify-center w-12 h-12 bg-purple-500/10 rounded-xl mb-4">
                            <i class="fa-solid fa-building text-xl text-purple-400"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white">Enterprise</h3>
                        <p class="text-slate-500 text-sm mt-1">Solution complète illimitée</p>
                    </div>
                    <div class="mb-6">
                        <span class="text-4xl font-extrabold text-white">35 000</span>
                        <span class="text-slate-400 text-sm ml-1">FCFA/mois</span>
                    </div>
                    <ul class="space-y-3 mb-8 text-sm">
                        <li class="flex items-center text-slate-300"><i class="fa-solid fa-check text-purple-400 mr-2.5 text-xs"></i>Caisses illimitées</li>
                        <li class="flex items-center text-slate-300"><i class="fa-solid fa-check text-purple-400 mr-2.5 text-xs"></i>Dépôts illimités</li>
                        <li class="flex items-center text-slate-300"><i class="fa-solid fa-check text-purple-400 mr-2.5 text-xs"></i>Produits illimités</li>
                        <li class="flex items-center text-slate-300"><i class="fa-solid fa-check text-purple-400 mr-2.5 text-xs"></i>Utilisateurs illimités</li>
                        <li class="flex items-center text-slate-300"><i class="fa-solid fa-check text-purple-400 mr-2.5 text-xs"></i>API + Intégrations</li>
                        <li class="flex items-center text-slate-300"><i class="fa-solid fa-check text-purple-400 mr-2.5 text-xs"></i>Support dédié 24/7</li>
                    </ul>
                    <button class="w-full py-3 rounded-xl border border-purple-500/30 text-purple-400 font-semibold text-sm hover:bg-purple-500/10 transition">
                        Choisir Enterprise
                    </button>
                </div>
            </div>
        </div>

        <!-- ==================== STEP 2: Payment Form ==================== -->
        <div x-show="step === 2" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0" class="max-w-lg mx-auto relative z-10">

            <!-- Processing overlay -->
            <div x-show="processing" class="fixed inset-0 bg-slate-950/90 backdrop-blur-sm z-50 flex items-center justify-center">
                <div class="text-center">
                    <div class="relative inline-block mb-6">
                        <div class="w-20 h-20 rounded-full border-4 border-emerald-500/30 flex items-center justify-center">
                            <i class="fa-solid fa-lock text-3xl text-emerald-400 animate-pulse"></i>
                        </div>
                        <div class="absolute inset-0 w-20 h-20 rounded-full border-4 border-transparent border-t-emerald-500 animate-spin"></div>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Traitement du paiement...</h3>
                    <p class="text-slate-400 text-sm mb-6">Veuillez patienter, sécurisation de la transaction en cours</p>
                    <div class="w-64 h-2 bg-slate-800 rounded-full mx-auto overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-emerald-500 to-teal-400 rounded-full progress-bar"></div>
                    </div>
                </div>
            </div>

            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-white mb-2">Finaliser votre paiement</h2>
                <p class="text-slate-400 text-sm">Simulation sécurisée — Aucun prélèvement réel</p>
            </div>

            <!-- Selected Plan Summary -->
            <div class="bg-slate-900/60 backdrop-blur-xl border border-slate-800 rounded-2xl p-5 mb-6 flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                         :class="{
                            'bg-emerald-500/10': selectedPlan === 'STARTER',
                            'bg-amber-500/10': selectedPlan === 'PRO',
                            'bg-purple-500/10': selectedPlan === 'ENTERPRISE'
                         }">
                        <i class="text-xl"
                           :class="{
                              'fa-solid fa-seedling text-emerald-400': selectedPlan === 'STARTER',
                              'fa-solid fa-bolt text-amber-400': selectedPlan === 'PRO',
                              'fa-solid fa-building text-purple-400': selectedPlan === 'ENTERPRISE'
                           }"></i>
                    </div>
                    <div>
                        <p class="font-bold text-white" x-text="'Plan ' + planName"></p>
                        <p class="text-xs text-slate-500">Abonnement mensuel</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-xl font-bold text-white"><span x-text="planPrice"></span> <span class="text-sm text-slate-400">FCFA</span></p>
                    <button @click="step = 1" class="text-xs text-emerald-400 hover:text-emerald-300 transition mt-1">
                        <i class="fa-solid fa-arrow-left mr-1"></i>Changer de plan
                    </button>
                </div>
            </div>

            <!-- Payment Form -->
            <div class="bg-slate-900/60 backdrop-blur-xl border border-slate-800 rounded-2xl p-8 glow">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-semibold text-white"><i class="fa-solid fa-credit-card text-emerald-400 mr-2"></i>Informations de Paiement</h3>
                    <div class="flex space-x-2">
                        <i class="fa-brands fa-cc-visa text-2xl text-slate-500"></i>
                        <i class="fa-brands fa-cc-mastercard text-2xl text-slate-500"></i>
                    </div>
                </div>

                <form method="POST" action="{{ route('subscribe.process', ['user' => $user->id]) }}" id="payment-form" @submit.prevent="submitPayment" class="space-y-5">
                    @csrf
                    <input type="hidden" name="plan" :value="selectedPlan">

                    <!-- Card Number -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-2">Numéro de Carte</label>
                        <div class="relative">
                            <input type="text" name="card_number" x-model="cardNumber" @input="formatCardInput()" maxlength="19"
                                class="w-full px-4 py-3 pl-12 bg-slate-800/80 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none glow-input transition font-mono tracking-wider"
                                placeholder="4242 4242 4242 4242" required>
                            <i class="fa-solid fa-credit-card absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-500"></i>
                        </div>
                    </div>

                    <!-- Expiry + CVV -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-300 mb-2">Expiration</label>
                            <input type="text" name="card_expiry" x-model="cardExpiry" @input="formatExpiryInput()" maxlength="5"
                                class="w-full px-4 py-3 bg-slate-800/80 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none glow-input transition font-mono"
                                placeholder="12/28" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-300 mb-2">CVV</label>
                            <div class="relative">
                                <input type="password" name="card_cvv" x-model="cardCvv" maxlength="3"
                                    class="w-full px-4 py-3 pr-10 bg-slate-800/80 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none glow-input transition font-mono"
                                    placeholder="•••" required>
                                <i class="fa-solid fa-lock absolute right-4 top-1/2 transform -translate-y-1/2 text-slate-500 text-xs"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Security notice -->
                    <div class="bg-emerald-500/5 border border-emerald-500/20 rounded-xl p-3 flex items-start space-x-3">
                        <i class="fa-solid fa-shield-halved text-emerald-400 mt-0.5"></i>
                        <div class="text-xs text-slate-400">
                            <p class="font-semibold text-emerald-400 mb-0.5">Simulation Sécurisée</p>
                            <p>Ceci est une simulation de paiement. Aucune donnée bancaire n'est réellement traitée. Utilisez n'importe quel numéro de carte fictif.</p>
                        </div>
                    </div>

                    <!-- Submit -->
                    <button type="submit" :disabled="processing || cardNumber.length < 19 || cardExpiry.length < 5 || cardCvv.length < 3"
                        class="w-full bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 disabled:from-slate-700 disabled:to-slate-700 disabled:text-slate-500 text-slate-950 font-bold py-4 rounded-xl transition duration-300 shadow-lg text-sm tracking-wide"
                        :class="{ 'cursor-not-allowed': processing || cardNumber.length < 19 || cardExpiry.length < 5 || cardCvv.length < 3 }">
                        <span x-show="!processing">
                            <i class="fa-solid fa-lock mr-2"></i>Payer <span x-text="planPrice"></span> FCFA — Activer l'Abonnement
                        </span>
                        <span x-show="processing">
                            <i class="fa-solid fa-spinner animate-spin mr-2"></i>Traitement en cours...
                        </span>
                    </button>
                </form>
            </div>

            <!-- Trust badges -->
            <div class="flex items-center justify-center space-x-6 mt-6 text-xs text-slate-600">
                <span><i class="fa-solid fa-lock mr-1"></i>SSL 256-bit</span>
                <span><i class="fa-solid fa-shield-check mr-1"></i>PCI Compliant</span>
                <span><i class="fa-solid fa-rotate-left mr-1"></i>Remboursement 30j</span>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-900 bg-slate-950/30 py-4 mt-8">
        <p class="text-center text-xs text-slate-600">&copy; 2026 DLS Corporation. Tous droits réservés.</p>
    </footer>

</body>
</html>
