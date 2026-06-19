@php
    $lowStockCount = \App\Models\Product::withSum('stocks', 'quantite')
        ->get()
        ->filter(fn ($p) => $p->stocks_sum_quantite <= $p->stock_alerte_min)
        ->count();

    $todaySalesTotal = \App\Models\Sale::whereDate('created_at', today())->sum('total_net');
    $todaySalesCount = \App\Models\Sale::whereDate('created_at', today())->count();
    $lastSale = \App\Models\Sale::latest()->first();
@endphp

<div class="topbar-ticker-container">
    <!-- Pulse indicator status -->
    <div class="ticker-live-status">
        <span class="relative flex h-2 w-2">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
        </span>
        <span class="text-[9px] font-black text-gray-500 dark:text-gray-400 uppercase tracking-wider">LIVE</span>
    </div>

    <!-- Ticker slides wrapper -->
    <div class="ticker-slides-wrapper">
        <div class="ticker-slide active">
            <span class="text-emerald-500">📈</span>
            <span>Ventes du jour: <strong class="text-emerald-600 dark:text-emerald-400">{{ number_format($todaySalesTotal, 0, ',', ' ') }} FCFA</strong> ({{ $todaySalesCount }})</span>
        </div>
        <div class="ticker-slide">
            @if($lowStockCount > 0)
                <span class="text-amber-500 animate-pulse">⚠️</span>
                <span>Alerte Stock: <strong class="text-amber-600 dark:text-amber-400">{{ $lowStockCount }} produit(s)</strong> critique(s)</span>
            @else
                <span class="text-emerald-500">✅</span>
                <span>Stock OK: Aucun produit en rupture</span>
            @endif
        </div>
        <div class="ticker-slide">
            <span class="text-blue-500">🛒</span>
            <span>Dernière Vente: 
                @if($lastSale)
                    <strong class="text-blue-600 dark:text-blue-400">{{ $lastSale->numero_facture }}</strong> ({{ number_format($lastSale->total_net, 0, ',', ' ') }} FCFA)
                @else
                    Aucune vente
                @endif
            </span>
        </div>
    </div>

    <!-- Live clock -->
    <div class="ticker-clock">
        <span id="topbar-live-clock">--:--:--</span>
    </div>

    <!-- Button to trigger personal report modal -->
    <button onclick="openUserReportModal()" class="ticker-report-btn" title="Générer mon rapport d'activité d'aujourd'hui">
        <span>📝 Mon Rapport</span>
    </button>
</div>

<!-- Envoi Rapport Modal Layer -->
<div id="user-report-modal" class="fixed inset-0 z-[9999] hidden flex items-center justify-center bg-gray-900/60 backdrop-blur-sm transition-all" style="display: none;">
    <div class="glass-card bg-white dark:bg-gray-900 rounded-3xl p-6 shadow-2xl border border-gray-200 dark:border-gray-800 w-full max-w-md mx-4 animate-fade-in-up" style="transform: translateY(0); transition: all 0.3s ease;">
        <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-800 pb-3 mb-4">
            <h3 class="text-sm font-bold text-gray-800 dark:text-gray-200 flex items-center gap-1.5">
                <span>📝</span> Faire Mon Rapport Journalier
            </h3>
            <button onclick="closeUserReportModal()" class="text-gray-400 hover:text-gray-650 dark:hover:text-gray-300 font-bold text-lg leading-none">&times;</button>
        </div>
        
        <p class="text-[11px] text-gray-500 dark:text-gray-400 mb-4 leading-relaxed">
            Ce rapport compilera toutes les actions (ajouts, modifications, suppressions) que vous avez effectuées aujourd'hui et les enverra à la destination de votre choix.
        </p>
        
        <form id="user-report-form" onsubmit="submitUserReport(event)" class="space-y-4">
            <div>
                <label class="block text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Canal de réception</label>
                <select id="user-report-canal" name="canal" onchange="onUserReportCanalChange()" class="w-full rounded-xl bg-gray-50 dark:bg-gray-800 border border-gray-250 dark:border-gray-700 px-3 py-2 text-xs text-gray-850 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="EMAIL">E-mail</option>
                    <option value="WHATSAPP">WhatsApp</option>
                </select>
            </div>
            
            <div>
                <label id="user-report-dest-label" class="block text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Adresse E-mail de destination</label>
                <input id="user-report-destination" type="text" name="destination" required class="w-full rounded-xl bg-gray-50 dark:bg-gray-800 border border-gray-250 dark:border-gray-700 px-3 py-2 text-xs text-gray-850 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-emerald-500" />
            </div>
            
            <!-- Messages -->
            <div id="user-report-error" class="hidden text-rose-500 text-[11px] font-semibold bg-rose-500/10 p-2.5 rounded-xl border border-rose-500/20"></div>
            <div id="user-report-success" class="hidden text-emerald-500 text-[11px] font-semibold bg-emerald-500/10 p-2.5 rounded-xl border border-emerald-500/20"></div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="closeUserReportModal()" class="px-4 py-2 rounded-xl bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-xs font-bold text-gray-600 dark:text-gray-300 transition-all">
                    Annuler
                </button>
                <button type="submit" id="user-report-submit-btn" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-md transition-all flex items-center justify-center">
                    <span>Envoyer le rapport</span>
                </button>
            </div>
        </form>
    </div>
</div>

<style>
.topbar-ticker-container {
    display: none;
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.animate-fade-in-up {
    animation: slideInUp 0.35s cubic-bezier(0.16, 1, 0.3, 1) both;
}

.glass-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    transition: all 0.3s ease;
}
.dark .glass-card {
    background: rgba(17, 24, 39, 0.95);
    border-color: rgba(255, 255, 255, 0.05);
}

.ticker-report-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.25rem;
    background-color: #10b981;
    color: #ffffff;
    font-size: 0.7rem;
    font-weight: 700;
    padding: 0.3rem 0.75rem;
    border-radius: 9999px;
    border: none;
    cursor: pointer;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    margin-left: 0.75rem;
    flex-shrink: 0;
    box-shadow: 0 2px 4px rgba(16, 185, 129, 0.1);
}

.ticker-report-btn:hover {
    background-color: #059669;
    transform: translateY(-1px);
    box-shadow: 0 4px 6px rgba(16, 185, 129, 0.2);
}

.ticker-report-btn:active {
    transform: translateY(0);
}

@media (min-width: 768px) {
    .topbar-ticker-container {
        display: flex !important;
        align-items: center;
        justify-content: space-between;
        position: absolute;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
        z-index: 30;
        width: 620px; /* Increased from 500px to accommodate Mon Rapport button */
        height: 38px;
        background-color: rgb(255, 255, 255);
        border: 1px solid rgb(229, 231, 235);
        border-radius: 9999px;
        padding-left: 1.25rem;
        padding-right: 0.625rem; /* Slightly reduced padding right to balance button spacing */
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px -1px rgba(0, 0, 0, 0.05);
        backdrop-filter: blur(8px);
        transition: all 0.3s ease;
    }

    .dark .topbar-ticker-container {
        background-color: rgba(17, 24, 39, 0.85);
        border-color: rgb(31, 41, 55);
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.2);
    }

    .ticker-live-status {
        display: flex;
        align-items: center;
        gap: 0.375rem;
        border-right: 1px solid rgb(229, 231, 235);
        padding-right: 1rem;
        flex-shrink: 0;
    }

    .dark .ticker-live-status {
        border-color: rgb(55, 65, 81);
    }

    .ticker-slides-wrapper {
        position: relative;
        overflow: hidden;
        height: 1.25rem;
        flex: 1 1 0%;
        min-width: 0px;
        font-size: 0.75rem;
        font-weight: 600;
        color: rgb(75, 85, 99);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .dark .ticker-slides-wrapper {
        color: rgb(209, 213, 219);
    }

    .ticker-clock {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        border-left: 1px solid rgb(229, 231, 235);
        padding-left: 1rem;
        flex-shrink: 0;
        font-size: 0.75rem;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-weight: 700;
        color: rgb(107, 114, 128);
    }

    .dark .ticker-clock {
        border-color: rgb(55, 65, 81);
        color: rgb(156, 163, 175);
    }
}

.ticker-slide {
    position: absolute;
    width: 100%;
    height: 100%;
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.5s ease, transform 0.5s ease;
    display: none;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    white-space: nowrap;
}

.ticker-slide.active {
    display: flex;
    opacity: 1;
    transform: translateY(0);
}

.ticker-slide.exit {
    display: flex;
    opacity: 0;
    transform: translateY(-20px);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Clock initialization
    const clockEl = document.getElementById('topbar-live-clock');
    if (clockEl) {
        const updateClock = () => {
            const now = new Date();
            const hrs = String(now.getHours()).padStart(2, '0');
            const mins = String(now.getMinutes()).padStart(2, '0');
            const secs = String(now.getSeconds()).padStart(2, '0');
            clockEl.textContent = `${hrs}:${mins}:${secs}`;
        };
        updateClock();
        setInterval(updateClock, 1000);
    }

    // Ticker slides carousel
    const slides = document.querySelectorAll('.ticker-slide');
    let currentIndex = 0;

    // Set initial display styles
    slides.forEach((slide, idx) => {
        if (idx === 0) {
            slide.style.display = 'flex';
            slide.classList.add('active');
        } else {
            slide.style.display = 'none';
        }
    });

    if (slides.length > 1) {
        setInterval(() => {
            const activeSlide = slides[currentIndex];
            currentIndex = (currentIndex + 1) % slides.length;
            const nextSlide = slides[currentIndex];

            activeSlide.classList.add('exit');
            activeSlide.classList.remove('active');

            setTimeout(() => {
                activeSlide.classList.remove('exit');
                activeSlide.style.display = 'none';
                
                nextSlide.style.display = 'flex';
                // Force reflow
                nextSlide.offsetHeight;
                nextSlide.classList.add('active');
            }, 500);
        }, 4000);
    }

    // Modal Control Functions (Globally bound)
    window.openUserReportModal = function() {
        const modal = document.getElementById('user-report-modal');
        modal.style.display = 'flex';
        modal.classList.remove('hidden');
        
        // Reset state
        onUserReportCanalChange();
        document.getElementById('user-report-error').classList.add('hidden');
        document.getElementById('user-report-success').classList.add('hidden');
    };

    window.closeUserReportModal = function() {
        const modal = document.getElementById('user-report-modal');
        modal.style.display = 'none';
        modal.classList.add('hidden');
    };

    window.onUserReportCanalChange = function() {
        const canal = document.getElementById('user-report-canal').value;
        const label = document.getElementById('user-report-dest-label');
        const input = document.getElementById('user-report-destination');
        
        if (canal === 'EMAIL') {
            label.textContent = "Adresse E-mail de destination";
            input.type = "email";
            input.placeholder = "{{ auth()->user()?->email ?? 'destinataire@dls-corp.com' }}";
            input.value = "{{ auth()->user()?->email ?? '' }}";
        } else {
            label.textContent = "Numéro WhatsApp de destination (Format international)";
            input.type = "tel";
            input.placeholder = "+2250708091011";
            input.value = "";
        }
    };

    window.submitUserReport = function(e) {
        e.preventDefault();
        
        const canal = document.getElementById('user-report-canal').value;
        const dest = document.getElementById('user-report-destination').value;
        const errorDiv = document.getElementById('user-report-error');
        const successDiv = document.getElementById('user-report-success');
        const submitBtn = document.getElementById('user-report-submit-btn');
        
        errorDiv.classList.add('hidden');
        successDiv.classList.add('hidden');
        submitBtn.disabled = true;
        submitBtn.querySelector('span').textContent = "Envoi en cours...";
        
        fetch('/admin/send-user-report', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                canal: canal,
                destination: dest
            })
        })
        .then(response => response.json().then(data => ({ status: response.status, body: data })))
        .then(res => {
            submitBtn.disabled = false;
            submitBtn.querySelector('span').textContent = "Envoyer le rapport";
            
            if (res.status === 200) {
                successDiv.textContent = res.body.success;
                successDiv.classList.remove('hidden');
                setTimeout(() => {
                    closeUserReportModal();
                }, 1800);
            } else {
                errorDiv.textContent = res.body.error || "Une erreur est survenue.";
                errorDiv.classList.remove('hidden');
            }
        })
        .catch(err => {
            submitBtn.disabled = false;
            submitBtn.querySelector('span').textContent = "Envoyer le rapport";
            errorDiv.textContent = "Erreur réseau ou serveur.";
            errorDiv.classList.remove('hidden');
            console.error(err);
        });
    };
});
</script>
