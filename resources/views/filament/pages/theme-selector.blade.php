<x-filament-panels::page>
    <div class="space-y-8">
        {{-- Dark Mode Toggle --}}
        <div class="flex items-center justify-between p-4 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
            <div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Mode Sombre</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">Activer ou désactiver le mode sombre pour le thème sélectionné.</p>
            </div>
            <button
                wire:click="toggleDarkMode"
                class="relative inline-flex h-8 w-14 items-center rounded-full transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 {{ $darkMode ? 'bg-green-500' : 'bg-gray-300' }}"
            >
                <span class="inline-block h-6 w-6 transform rounded-full bg-white shadow-lg transition-transform duration-300 {{ $darkMode ? 'translate-x-7' : 'translate-x-1' }}"></span>
            </button>
        </div>

        {{-- Theme Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Corporate Theme Card --}}
            <div
                wire:click="selectTheme('minimal')"
                class="cursor-pointer group relative overflow-hidden rounded-2xl border-2 transition-all duration-300 hover:shadow-xl {{ $selectedTheme === 'minimal' ? 'border-blue-600 ring-4 ring-blue-100 dark:ring-blue-900 shadow-lg' : 'border-gray-200 dark:border-gray-700 hover:border-blue-300' }}"
            >
                @if($selectedTheme === 'minimal')
                    <div class="absolute top-3 right-3 z-10 bg-blue-600 text-white px-3 py-1 rounded-full text-xs font-bold shadow-lg">
                        ✓ Actif
                    </div>
                @endif

                {{-- Preview Mock --}}
                <div class="h-48 relative overflow-hidden">
                    {{-- Simulated Corporate Interface --}}
                    <div class="flex h-full">
                        {{-- Simulated Sidebar --}}
                        <div class="w-1/4 h-full" style="background-color: #0F4A86;">
                            <div class="p-3">
                                <div class="w-8 h-8 bg-white/20 rounded-lg mb-4"></div>
                                <div class="space-y-2">
                                    <div class="h-2 bg-white/40 rounded w-3/4"></div>
                                    <div class="h-2 bg-white/25 rounded w-2/3"></div>
                                    <div class="h-2 bg-white/25 rounded w-4/5"></div>
                                    <div class="h-2 bg-white/25 rounded w-1/2"></div>
                                    <div class="h-2 bg-white/25 rounded w-3/5"></div>
                                </div>
                            </div>
                        </div>
                        {{-- Simulated Content --}}
                        <div class="w-3/4 bg-gray-50 p-3">
                            <div class="h-3 bg-gray-200 rounded w-1/3 mb-3"></div>
                            <div class="grid grid-cols-3 gap-2 mb-3">
                                <div class="bg-white rounded-lg p-2 border border-gray-200">
                                    <div class="h-2 bg-gray-200 rounded w-1/2 mb-1"></div>
                                    <div class="h-4 rounded w-2/3" style="background-color: #0F4A86;"></div>
                                </div>
                                <div class="bg-white rounded-lg p-2 border border-gray-200">
                                    <div class="h-2 bg-gray-200 rounded w-1/2 mb-1"></div>
                                    <div class="h-4 rounded w-2/3" style="background-color: #00A651;"></div>
                                </div>
                                <div class="bg-white rounded-lg p-2 border border-gray-200">
                                    <div class="h-2 bg-gray-200 rounded w-1/2 mb-1"></div>
                                    <div class="h-4 bg-gray-300 rounded w-2/3"></div>
                                </div>
                            </div>
                            <div class="bg-white rounded-lg p-2 border border-gray-200">
                                <div class="space-y-1">
                                    <div class="h-2 bg-gray-100 rounded"></div>
                                    <div class="h-2 bg-gray-50 rounded"></div>
                                    <div class="h-2 bg-gray-100 rounded"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card Info --}}
                <div class="p-5 bg-white dark:bg-gray-800">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-1">Classique & Institutionnel</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Design épuré avec fond blanc, sidebar Bleu Marine et accents Vert Émeraude. Professionnel et rassurant.</p>
                    <div class="flex items-center gap-2 mt-3">
                        <span class="w-6 h-6 rounded-full border-2 border-white shadow" style="background-color: #0F4A86;"></span>
                        <span class="w-6 h-6 rounded-full border-2 border-white shadow" style="background-color: #00A651;"></span>
                        <span class="w-6 h-6 rounded-full border-2 border-white shadow bg-white"></span>
                        <span class="text-xs text-gray-400 ml-1">Bleu Marine · Vert · Blanc</span>
                    </div>
                </div>
            </div>

            {{-- Glassmorphism Theme Card --}}
            <div
                wire:click="selectTheme('glass')"
                class="cursor-pointer group relative overflow-hidden rounded-2xl border-2 transition-all duration-300 hover:shadow-xl {{ $selectedTheme === 'glass' ? 'border-blue-600 ring-4 ring-blue-100 dark:ring-blue-900 shadow-lg' : 'border-gray-200 dark:border-gray-700 hover:border-blue-300' }}"
            >
                @if($selectedTheme === 'glass')
                    <div class="absolute top-3 right-3 z-10 bg-blue-600 text-white px-3 py-1 rounded-full text-xs font-bold shadow-lg">
                        ✓ Actif
                    </div>
                @endif

                {{-- Preview Mock --}}
                <div class="h-48 relative overflow-hidden" style="background: linear-gradient(135deg, #e8f0fe 0%, #d4f5e2 50%, #f0e6ff 100%);">
                    <div class="flex h-full">
                        {{-- Simulated Glass Sidebar --}}
                        <div class="w-1/4 h-full" style="background: rgba(15, 74, 134, 0.85); backdrop-filter: blur(10px);">
                            <div class="p-3">
                                <div class="w-8 h-8 bg-white/20 rounded-lg mb-4" style="backdrop-filter: blur(5px);"></div>
                                <div class="space-y-2">
                                    <div class="h-2 bg-white/40 rounded w-3/4"></div>
                                    <div class="h-2 bg-white/25 rounded w-2/3"></div>
                                    <div class="h-2 bg-white/25 rounded w-4/5"></div>
                                    <div class="h-2 bg-white/25 rounded w-1/2"></div>
                                </div>
                            </div>
                        </div>
                        {{-- Simulated Glass Content --}}
                        <div class="w-3/4 p-3">
                            <div class="h-3 bg-white/40 rounded w-1/3 mb-3"></div>
                            <div class="grid grid-cols-3 gap-2 mb-3">
                                <div class="rounded-xl p-2" style="background: rgba(255,255,255,0.55); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.4);">
                                    <div class="h-2 bg-white/50 rounded w-1/2 mb-1"></div>
                                    <div class="h-4 rounded w-2/3" style="background: linear-gradient(135deg, #0F4A86, #1565c0);"></div>
                                </div>
                                <div class="rounded-xl p-2" style="background: rgba(255,255,255,0.55); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.4);">
                                    <div class="h-2 bg-white/50 rounded w-1/2 mb-1"></div>
                                    <div class="h-4 rounded w-2/3" style="background: linear-gradient(135deg, #00A651, #2ecc71);"></div>
                                </div>
                                <div class="rounded-xl p-2" style="background: rgba(255,255,255,0.55); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.4);">
                                    <div class="h-2 bg-white/50 rounded w-1/2 mb-1"></div>
                                    <div class="h-4 bg-white/40 rounded w-2/3"></div>
                                </div>
                            </div>
                            <div class="rounded-xl p-2" style="background: rgba(255,255,255,0.55); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.4);">
                                <div class="space-y-1">
                                    <div class="h-2 bg-white/30 rounded"></div>
                                    <div class="h-2 bg-white/20 rounded"></div>
                                    <div class="h-2 bg-white/30 rounded"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card Info --}}
                <div class="p-5 bg-white dark:bg-gray-800">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-1">Verre Dépoli (Glassmorphism)</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Design tendance avec dégradés subtils, cartes semi-transparentes et effets de verre givré. Futuriste et élégant.</p>
                    <div class="flex items-center gap-2 mt-3">
                        <span class="w-6 h-6 rounded-full border-2 border-white shadow" style="background: linear-gradient(135deg, #0F4A86, #1565c0);"></span>
                        <span class="w-6 h-6 rounded-full border-2 border-white shadow" style="background: linear-gradient(135deg, #00A651, #2ecc71);"></span>
                        <span class="w-6 h-6 rounded-full border-2 border-white shadow" style="background: linear-gradient(135deg, #e8f0fe, #f0e6ff);"></span>
                        <span class="text-xs text-gray-400 ml-1">Bleu · Vert · Dégradés</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Info Section --}}
        <div class="p-4 bg-blue-50 dark:bg-blue-900/20 rounded-xl border border-blue-200 dark:border-blue-800">
            <div class="flex items-start gap-3">
                <x-heroicon-o-information-circle class="w-5 h-5 text-blue-500 mt-0.5 flex-shrink-0" />
                <div>
                    <p class="text-sm text-blue-700 dark:text-blue-300 font-medium">Comment ça marche ?</p>
                    <p class="text-sm text-blue-600 dark:text-blue-400 mt-1">Cliquez sur le thème de votre choix, puis activez ou désactivez le mode sombre. Après avoir fait votre sélection, <strong>rechargez la page</strong> pour que les changements prennent effet. Votre préférence est sauvegardée automatiquement.</p>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
