<div class="flex items-center gap-3 logo-container">
    <div class="relative flex items-center justify-center logo-icon-wrapper">
        <!-- Pulse effect back ring -->
        <div class="absolute inset-0 rounded-xl bg-emerald-500/20 blur-sm pulse-glow"></div>
        <!-- SVG Icon with rotation and shifting gradient -->
        <svg class="relative w-9 h-9 logo-svg" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="logo-grad-1" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#10B981" /> <!-- Emerald 500 -->
                    <stop offset="100%" stop-color="#3B82F6" /> <!-- Blue 500 -->
                </linearGradient>
                <linearGradient id="logo-grad-2" x1="100%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" stop-color="#F59E0B" /> <!-- Amber 500 -->
                    <stop offset="100%" stop-color="#EF4444" /> <!-- Red 500 -->
                </linearGradient>
            </defs>
            <!-- Outer rotating ring -->
            <circle cx="50" cy="50" r="40" stroke="url(#logo-grad-1)" stroke-width="8" stroke-dasharray="180 50" class="ring-outer" />
            <!-- Inner counter-rotating ring -->
            <circle cx="50" cy="50" r="25" stroke="url(#logo-grad-2)" stroke-width="6" stroke-dasharray="80 40" class="ring-inner" />
            <!-- Center core -->
            <circle cx="50" cy="50" r="10" fill="url(#logo-grad-1)" class="core-dot" />
        </svg>
    </div>
    <div class="flex flex-col logo-text-wrapper">
        <span class="text-lg font-black tracking-wider text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 via-teal-400 to-blue-500 logo-text">
            DLS CORP
        </span>
        <span class="text-[9px] font-bold tracking-widest text-emerald-500/80 uppercase -mt-1 logo-subtext">
            Gestion & Stock
        </span>
    </div>
</div>

<style>
.logo-container {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    cursor: pointer;
    font-family: 'Outfit', 'Inter', system-ui, -apple-system, sans-serif;
}

.logo-icon-wrapper {
    position: relative;
    width: 2.25rem;
    height: 2.25rem;
    display: flex;
    align-items: center;
    justify-content: center;
}

.pulse-glow {
    position: absolute;
    width: 100%;
    height: 100%;
    animation: pulseGlow 3s ease-in-out infinite alternate;
}

.ring-outer {
    transform-origin: center;
    animation: rotateClockwise 8s linear infinite;
    transition: stroke-dasharray 0.5s ease;
}

.ring-inner {
    transform-origin: center;
    animation: rotateCounterClockwise 5s linear infinite;
    transition: stroke-dasharray 0.5s ease;
}

.core-dot {
    animation: corePulse 2s ease-in-out infinite alternate;
}

.logo-text {
    font-weight: 900;
    font-size: 1.125rem;
    line-height: 1.25rem;
    letter-spacing: 0.05em;
    background: linear-gradient(135deg, #34d399 0%, #059669 50%, #2563eb 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    transition: all 0.5s ease;
    background-size: 200% 200%;
    animation: gradientShift 4s ease infinite;
}

.logo-subtext {
    font-weight: 700;
    font-size: 0.55rem;
    letter-spacing: 0.15em;
    color: #10b981;
    text-shadow: 0 0 8px rgba(16, 185, 129, 0.2);
    transition: color 0.5s ease;
}

/* Hover effects */
.logo-container:hover .ring-outer {
    animation-duration: 2s;
    stroke-dasharray: 120 110;
}

.logo-container:hover .ring-inner {
    animation-duration: 1.5s;
    stroke-dasharray: 40 80;
}

.logo-container:hover .logo-text {
    background-position: right center;
    text-shadow: 0 0 12px rgba(52, 211, 153, 0.4);
}

.logo-container:hover .logo-subtext {
    color: #60a5fa;
}

/* Animations */
@keyframes rotateClockwise {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

@keyframes rotateCounterClockwise {
    0% { transform: rotate(360deg); }
    100% { transform: rotate(0deg); }
}

@keyframes corePulse {
    0% { r: 8; fill: #10b981; }
    100% { r: 11; fill: #3b82f6; }
}

@keyframes pulseGlow {
    0% { transform: scale(0.95); opacity: 0.5; filter: blur(4px); }
    100% { transform: scale(1.15); opacity: 0.9; filter: blur(6px); }
}

@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}
</style>
