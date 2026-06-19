<x-filament-widgets::widget>
    <x-filament::section>
        <div class="flex items-center gap-x-4">
            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-primary-500/10 dark:bg-primary-500/20">
                <svg class="h-6 w-6 text-primary-600 dark:text-primary-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                </svg>
            </div>
            
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-gray-950 dark:text-white sm:text-3xl">
                    Bonjour Mr {{ auth()->user()->name }} ! 👋
                </h2>
                
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Bienvenue sur votre tableau de bord. Voici le résumé de vos activités.
                </p>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
