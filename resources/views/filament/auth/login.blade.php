<div>
    {{-- Core Assets --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        kit1: {
                            bg1: '#0A2A1F',
                            bg2: '#0D3B2E',
                            darkbg: '#061A12',
                            neon: '#00E676',
                            teal: '#1DE9B6'
                        },
                        kit2: {
                            navy: '#0F1E2D',
                            navydark: '#010409',
                            bg: '#F4F6FA',
                            darkbg: '#0D1117',
                            card: '#FFFFFF',
                            darkcard: '#161B22',
                            accent: '#00C875',
                            text: '#4A5568',
                            darktext: '#8B949E'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Montserrat', 'sans-serif'],
                    },
                },
            },
        }
    </script>

{{-- ============================================================ --}}
{{-- THEME SWITCHER TICKET (Dev Mode / Global Toggle)             --}}
{{-- ============================================================ --}}
<div class="fixed top-6 right-6 z-50 flex items-center space-x-3 bg-white/10 dark:bg-black/40 backdrop-blur-md px-4 py-2 rounded-full shadow-lg border border-white/20 transition-all duration-300">
    <div class="flex items-center space-x-1 border-r border-white/20 pr-3">
        <button wire:click="selectTheme('glass')" 
                class="px-3 py-1.5 rounded-full text-xs font-bold transition-all duration-200 {{ $theme === 'glass' ? 'bg-[#00E676] text-black' : 'text-gray-300 hover:text-white' }}">
            Kit 1 (Glass)
        </button>
        <button wire:click="selectTheme('minimal')" 
                class="px-3 py-1.5 rounded-full text-xs font-bold transition-all duration-200 {{ $theme === 'minimal' ? 'bg-[#00C875] text-white' : 'text-gray-300 hover:text-white' }}">
            Kit 2 (Clean)
        </button>
    </div>
    
    <button wire:click="toggleDarkMode" class="p-2 rounded-full text-gray-300 hover:text-white transition-all duration-200">
        @if($darkMode)
            <svg class="w-4 h-4 text-yellow-300" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.46 5.05l-.707-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 100 2h1z" clip-rule="evenodd" fill-rule="evenodd"></path></svg>
        @else
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
        @endif
    </button>
</div>


@if($theme === 'glass')
{{-- ============================================================ --}}
{{-- KIT 1: GLASSMORPHISM                                         --}}
{{-- ============================================================ --}}
<div class="min-h-screen flex items-center justify-center relative overflow-hidden font-sans"
     style="background: {{ $darkMode ? '#061A12' : 'linear-gradient(135deg, #0A2A1F 0%, #0D3B2E 100%)' }}; transition: background-color 0.3s ease;">

    {{-- Orbes / Bulles --}}
    <div class="absolute top-10 left-10 w-96 h-96 rounded-full blur-3xl opacity-30 animate-pulse pointer-events-none" style="background: radial-gradient(circle, #00E676 0%, transparent 70%);"></div>
    <div class="absolute bottom-10 right-10 w-[500px] h-[500px] rounded-full blur-3xl opacity-20 pointer-events-none" style="background: radial-gradient(circle, #1DE9B6 0%, transparent 70%);"></div>

    {{-- Carte Glass --}}
    <div class="relative z-10 w-full max-w-md mx-4"
         style="background: {{ $darkMode ? 'rgba(255, 255, 255, 0.04)' : 'rgba(255, 255, 255, 0.08)' }}; backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.15); border-radius: 24px; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3); transition: all 0.3s ease;">
        
        <div class="p-10">
            {{-- Header --}}
            <div class="text-center mb-8">
                <img src="{{ asset('images/logo.png') }}" alt="DLS Corporation" class="h-16 w-auto object-contain mx-auto mb-6 bg-white/10 backdrop-blur-sm rounded-2xl p-2 drop-shadow-lg">
                <h1 class="text-3xl font-heading font-bold text-white mb-2 tracking-wide">DLS CORPORATION</h1>
                <p class="text-sm" style="color: rgba(255,255,255,0.6);">Connectez-vous pour continuer</p>
            </div>

            {{-- Formulaire Filament --}}
            <div class="space-y-6 kit1-form">
                {{ $this->content }}
            </div>

            <div class="text-center mt-8">
                <a href="{{ route('filament.admin.auth.password-reset.request') }}"
                   class="text-sm transition-colors hover:text-[#00E676]" style="color: rgba(255,255,255,0.5);">
                    Mot de passe oublié ?
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    /* Kit 1 Overrides */
    .fi-simple-layout { background: transparent !important; }
    .fi-simple-main-ctn { max-width: none !important; padding: 0 !important; }
    .fi-simple-main { background: transparent !important; box-shadow: none !important; border: none !important; padding: 0 !important; }
    body { margin: 0; }

    .kit1-form .fi-fo-field-wrp label { color: rgba(255,255,255,0.9) !important; font-family: 'Inter', sans-serif !important; font-weight: 500 !important; }
    
    .kit1-form .fi-input { background: rgba(255,255,255,0.08) !important; border: 1px solid rgba(255,255,255,0.15) !important; color: #FFFFFF !important; border-radius: 12px !important; backdrop-filter: blur(10px) !important; transition: all 0.3s ease !important; }
    .kit1-form .fi-input:focus { border-color: #00E676 !important; box-shadow: 0 0 15px rgba(0, 230, 118, 0.2) !important; background: rgba(255,255,255,0.12) !important; }
    .kit1-form .fi-input::placeholder { color: rgba(255,255,255,0.4) !important; }

    .kit1-form .fi-btn-primary { background: #00E676 !important; color: #000 !important; border: none !important; border-radius: 12px !important; font-family: 'Montserrat', sans-serif !important; font-weight: 700 !important; box-shadow: 0 0 20px rgba(0, 230, 118, 0.4) !important; transition: all 0.3s ease !important; padding: 0.75rem !important;}
    .kit1-form .fi-btn-primary:hover { box-shadow: 0 0 30px rgba(0, 230, 118, 0.6) !important; transform: translateY(-2px); background: #1DE9B6 !important; }

    .kit1-form .fi-checkbox-input { background: rgba(255,255,255,0.08) !important; border: 1px solid rgba(255,255,255,0.15) !important; border-radius: 4px !important; }
    .kit1-form .fi-checkbox-input:checked { background-color: #00E676 !important; border-color: #00E676 !important; }
    .kit1-form .fi-fo-field-wrp .fi-checkbox label span { color: rgba(255,255,255,0.7) !important; }
</style>

@else
{{-- ============================================================ --}}
{{-- KIT 2: CLEAN PROFESSIONAL                                    --}}
{{-- ============================================================ --}}
<div class="min-h-screen flex font-sans transition-colors duration-300" style="background-color: {{ $darkMode ? '#0D1117' : '#F4F6FA' }};">
    
    {{-- Panneau Gauche Navy --}}
    <div class="hidden lg:flex lg:w-[40%] flex-col justify-center items-center p-12 relative" style="background-color: {{ $darkMode ? '#010409' : '#0F1E2D' }}; transition: background-color 0.3s ease;">
        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-white/20 via-transparent to-transparent"></div>
        
        <div class="relative z-10 text-center w-full max-w-md">
            <div class="bg-white/10 p-4 rounded-2xl border border-white/10 backdrop-blur-sm mb-8 inline-block">
                <img src="{{ asset('images/logo.png') }}" alt="DLS Corporation" class="h-16 w-auto object-contain">
            </div>
            <h2 class="text-3xl font-heading font-bold text-white mb-6">DLS CORPORATION</h2>
            <p class="text-lg font-light leading-relaxed text-blue-100/70">
                La plateforme professionnelle pour la gestion intégrale de votre activité. Simple, Rapide, Efficace.
            </p>
        </div>
    </div>

    {{-- Panneau Droit Formulaire --}}
    <div class="flex-1 flex flex-col justify-center px-6 py-12 lg:px-24">
        
        {{-- Mobile Header --}}
        <div class="lg:hidden text-center mb-8">
            <img src="{{ asset('images/logo.png') }}" alt="DLS Corporation" class="h-12 w-auto object-contain mx-auto mb-4">
            <h2 class="text-2xl font-heading font-bold" style="color: {{ $darkMode ? '#E6EDF3' : '#1A1A2E' }};">DLS CORPORATION</h2>
        </div>

        <div class="w-full max-w-md mx-auto">
            <div class="mb-10">
                <h1 class="text-3xl font-heading font-bold mb-3" style="color: {{ $darkMode ? '#E6EDF3' : '#1A1A2E' }};">Welcome Back</h1>
                <p class="text-base" style="color: {{ $darkMode ? '#8B949E' : '#4A5568' }};">Please sign in to your account.</p>
            </div>

            <div class="rounded-2xl p-8 sm:p-10 shadow-[0_1px_6px_rgba(0,0,0,0.08)] border"
                 style="background-color: {{ $darkMode ? '#161B22' : '#FFFFFF' }}; border-color: {{ $darkMode ? '#30363D' : '#E2E8F0' }}; transition: all 0.3s ease;">
                
                <div class="kit2-form">
                    {{ $this->content }}
                </div>
                
                <div class="flex items-center justify-between mt-8">
                    <a href="{{ route('filament.admin.auth.password-reset.request') }}" 
                       class="text-sm font-medium hover:underline" style="color: #00C875;">
                        Forgot Password?
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Kit 2 Overrides */
    .fi-simple-layout { background: transparent !important; }
    .fi-simple-main-ctn { max-width: none !important; padding: 0 !important; }
    .fi-simple-main { background: transparent !important; box-shadow: none !important; border: none !important; padding: 0 !important; }
    body { margin: 0; }

    .kit2-form .fi-fo-field-wrp label { color: {{ $darkMode ? '#E6EDF3' : '#1A1A2E' }} !important; font-weight: 600 !important; font-family: 'Inter', sans-serif !important; font-size: 0.875rem !important;}
    
    .kit2-form .fi-input { background: {{ $darkMode ? '#0D1117' : '#FFFFFF' }} !important; border: 1px solid {{ $darkMode ? '#30363D' : '#E2E8F0' }} !important; color: {{ $darkMode ? '#E6EDF3' : '#1A1A2E' }} !important; border-radius: 8px !important; transition: all 0.2s ease !important; box-shadow: none !important; padding: 0.75rem !important;}
    .kit2-form .fi-input:focus { border-color: #00C875 !important; box-shadow: 0 0 0 1px #00C875 !important; }
    
    .kit2-form .fi-btn-primary { background: #00C875 !important; color: #FFFFFF !important; border: none !important; border-radius: 8px !important; font-weight: 600 !important; padding: 0.75rem !important; transition: background-color 0.2s ease !important; box-shadow: none !important;}
    .kit2-form .fi-btn-primary:hover { background: #00A86B !important; }

    .kit2-form .fi-checkbox-input { background: {{ $darkMode ? '#0D1117' : '#FFFFFF' }} !important; border: 1px solid {{ $darkMode ? '#30363D' : '#E2E8F0' }} !important; border-radius: 4px !important; }
    .kit2-form .fi-checkbox-input:checked { background-color: #00C875 !important; border-color: #00C875 !important; }
    .kit2-form .fi-fo-field-wrp .fi-checkbox label span { color: {{ $darkMode ? '#8B949E' : '#4A5568' }} !important; }
</style>
@endif
</div>
