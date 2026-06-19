<x-filament-widgets::widget class="fi-account-widget">
    <x-filament::section>
        <div class="flex items-center gap-x-3">
            <x-filament-panels::avatar.user size="lg" :user="auth()->user()" />

            <div class="flex-1">
                <h2 class="grid flex-1 text-base font-semibold leading-6 text-gray-950 dark:text-white">
                    Bonjour {{ ucfirst(auth()->user()->role) }} {{ auth()->user()->name }}
                </h2>

                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Bienvenue sur votre espace de gestion
                </p>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
