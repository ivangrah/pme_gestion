<x-filament-panels::page>
    <!-- Custom Header: "Hello, Alexander!" with Theme Switcher -->
    <div class="mb-4 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-3xl font-bold tracking-tight" style="color: var(--text-primary);">
                Hello, {{ auth()->user()->name ?? 'User' }}!
            </h1>
            <p class="text-sm font-medium mt-1" style="color: var(--text-secondary);">
                {{ now()->translatedFormat('l, M d, Y') }}
            </p>
        </div>

        <!-- Thème Switcher (Dashboard level) -->
        <div class="flex items-center gap-2 bg-gray-100/50 dark:bg-gray-800/50 p-1.5 rounded-xl border border-gray-200 dark:border-gray-700 backdrop-blur-sm shadow-sm" x-data="{ currentTheme: localStorage.getItem('pme_theme') || 'minimal' }" @theme-changed.window="currentTheme = localStorage.getItem('pme_theme')">
            <button 
                type="button"
                onclick="window.toggleTheme('minimal')"
                class="px-4 py-2 text-sm font-semibold rounded-lg transition-all duration-200 focus:outline-none flex items-center gap-2"
                :class="currentTheme === 'minimal' ? 'bg-white shadow-sm text-indigo-600' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-200/50'"
            >
                <x-heroicon-o-building-office class="w-4 h-4"/>
                Corporate
            </button>
            <button 
                type="button"
                onclick="window.toggleTheme('glass')" 
                class="px-4 py-2 text-sm font-semibold rounded-lg transition-all duration-200 focus:outline-none flex items-center gap-2"
                :class="currentTheme === 'glass' ? 'bg-[#2ECC71] shadow-sm text-white' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-200/50'"
            >
                <x-heroicon-o-sparkles class="w-4 h-4"/>
                Glassmorphism
            </button>
        </div>
    </div>

    <!-- Render widgets using the custom 3-column grid -->
    <x-filament-widgets::widgets
        :columns="$this->getColumns()"
        :data="$this->getWidgetData()"
        :widgets="$this->getVisibleWidgets()"
    />
</x-filament-panels::page>
