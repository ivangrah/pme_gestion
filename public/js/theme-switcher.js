document.addEventListener('DOMContentLoaded', function() {
    // 1. Initialiser le thème depuis le localStorage
    const savedTheme = localStorage.getItem('pme_theme') || 'minimal';
    
    // Nettoyer les anciennes classes
    document.body.classList.remove('theme-glass', 'theme-minimal');
    
    // Appliquer la classe sélectionnée
    document.body.classList.add(`theme-${savedTheme}`);
    
    // 2. Fonction globale pour changer de thème
    window.toggleTheme = function(themeName) {
        if(themeName !== 'glass' && themeName !== 'minimal') return;
        
        localStorage.setItem('pme_theme', themeName);
        document.body.classList.remove('theme-glass', 'theme-minimal');
        document.body.classList.add(`theme-${themeName}`);
        
        // Dispatcher un événement pour les graphiques si nécessaire
        window.dispatchEvent(new CustomEvent('themeChanged', { detail: { theme: themeName } }));
    };
});
