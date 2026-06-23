@php
    $tenantId = filament()->getTenant()?->id;
    $latestLogs = collect();
    if ($tenantId) {
        $latestLogs = \App\Models\AuditLog::with('user')
            ->where('entreprise_id', $tenantId)
            ->latest()
            ->limit(5)
            ->get()
            ->map(function($log) {
                return "[{$log->created_at->format('H:i')}] {$log->user->name} : {$log->action}";
            });
    }
@endphp

<div style="display: flex; align-items: center; justify-content: center; flex: 1; gap: 15px; padding: 0 10px; margin: 0 auto;" x-data="{ currentTheme: localStorage.getItem('pme_theme') || 'minimal' }" @theme-changed.window="currentTheme = localStorage.getItem('pme_theme')">
    
    <!-- Horloge Temps Réel -->
    <div x-data="{ time: new Date().toLocaleTimeString('fr-FR', {hour: '2-digit', minute:'2-digit'}) }" 
         x-init="setInterval(() => time = new Date().toLocaleTimeString('fr-FR', {hour: '2-digit', minute:'2-digit'}), 60000)" 
         :style="currentTheme === 'glass' 
             ? 'font-size: 0.8rem; font-weight: bold; padding: 4px 12px; border-radius: 8px; background: rgba(255,255,255,0.1); color: #ffffff; border: 1px solid rgba(255,255,255,0.2); white-space: nowrap;'
             : 'font-size: 0.8rem; font-weight: bold; padding: 4px 12px; border-radius: 8px; background: rgba(255, 255, 255, 0.2); color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.3); white-space: nowrap;'">
        🕒 <span x-text="time"></span>
    </div>

    <!-- Ticker Activités (Un par un) -->
    @if($latestLogs->count() > 0)
    <div :style="currentTheme === 'glass'
            ? 'display: flex; align-items: center; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.15); border-radius: 8px; padding: 2px 10px; width: 300px; height: 32px; position: relative; cursor: pointer;'
            : 'display: flex; align-items: center; background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; padding: 2px 10px; width: 300px; height: 32px; position: relative; cursor: pointer;'"
         x-data="{ 
            logs: {{ json_encode($latestLogs->toArray()) }},
            currentIndex: 0,
            showPopup: false
         }"
         x-init="if(logs.length > 1) { setInterval(() => { if(!showPopup) currentIndex = (currentIndex + 1) % logs.length }, 4000) }"
         @click="showPopup = !showPopup"
         @click.outside="showPopup = false">
         
        <span style="font-size: 10px; font-weight: bold; color: #fecaca; margin-right: 8px; text-transform: uppercase; flex-shrink: 0;">Live</span>
        
        <!-- Conteneur texte masqué -->
        <div style="position: relative; width: 100%; height: 100%; display: flex; align-items: center; overflow: hidden;">
            <template x-for="(log, index) in logs" :key="index">
                <span x-show="currentIndex === index"
                      x-transition.opacity.duration.500ms
                      :style="currentTheme === 'glass'
                          ? 'position: absolute; width: 100%; font-size: 0.75rem; color: #a7f3d0; font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;'
                          : 'position: absolute; width: 100%; font-size: 0.75rem; color: #ffffff; font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;'"
                      x-text="log">
                </span>
            </template>
        </div>

        <!-- Popup Détaillée -->
        <div x-show="showPopup" 
             x-transition
             style="display: none; position: absolute; top: 100%; left: 0; margin-top: 8px; width: 350px; background: white; border: 1px solid rgba(0,0,0,0.1); border-radius: 8px; padding: 12px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05); z-index: 9999; cursor: default;"
             @click.stop>
            <div style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6b7280; margin-bottom: 6px; font-weight: bold;">
                Détail de l'activité
            </div>
            <div style="font-size: 0.85rem; color: #374151; white-space: normal; line-height: 1.5; word-wrap: break-word;" x-text="logs[currentIndex]">
            </div>
        </div>
    </div>
    @endif

    <!-- Thème Switcher (Client-side) -->
    <div :style="currentTheme === 'glass'
            ? 'display: flex; align-items: center; gap: 4px; background: rgba(255,255,255,0.1); padding: 4px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.2); flex-shrink: 0;'
            : 'display: flex; align-items: center; gap: 4px; background: rgba(0,0,0,0.05); padding: 4px; border-radius: 12px; border: 1px solid rgba(0,0,0,0.1); flex-shrink: 0;'">
        <button 
            type="button"
            onclick="window.toggleTheme('glass')" 
            :style="currentTheme === 'glass' 
                ? 'padding: 4px 12px; font-size: 0.8rem; font-weight: bold; border-radius: 8px; cursor: pointer; border: none; transition: all 0.2s; background: rgba(255,255,255,0.85); color: #000000; box-shadow: 0 1px 2px rgba(0,0,0,0.1);' 
                : 'padding: 4px 12px; font-size: 0.8rem; font-weight: 500; border-radius: 8px; cursor: pointer; border: none; transition: all 0.2s; background: transparent; color: #ffffff;'"
        >
            Glass
        </button>
        <button 
            type="button"
            onclick="window.toggleTheme('minimal')"
            :style="currentTheme === 'minimal' 
                ? 'padding: 4px 12px; font-size: 0.8rem; font-weight: bold; border-radius: 8px; cursor: pointer; border: none; transition: all 0.2s; background: #0F4A86; color: white; box-shadow: 0 1px 2px rgba(0,0,0,0.1);' 
                : (currentTheme === 'glass' ? 'padding: 4px 12px; font-size: 0.8rem; font-weight: 500; border-radius: 8px; cursor: pointer; border: none; transition: all 0.2s; background: transparent; color: rgba(255,255,255,0.8);' : 'padding: 4px 12px; font-size: 0.8rem; font-weight: 500; border-radius: 8px; cursor: pointer; border: none; transition: all 0.2s; background: transparent; color: #6b7280;')"
        >
            Minimal
        </button>
    </div>

    <script>
        window.addEventListener('themeChanged', function() {
            window.dispatchEvent(new CustomEvent('theme-changed'));
        });
    </script>
</div>
