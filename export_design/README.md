# Kit de Design "Glassmorphism & Minimal" pour Filament PHP

Ce kit contient tous les éléments nécessaires pour reproduire le design system (avec les thèmes Glass et Minimal, le sélecteur de thème, le mode jour/nuit automatique, et le bandeau d'actualités) dans un autre projet Laravel / Filament v3.

## Fichiers Inclus :

1. `resources/css/themes/theme.css` : Contient tout le code CSS pur (les variables, les effets de verre "glassmorphism", les animations, la personnalisation de la scrollbar).
2. `public/js/theme-switcher.js` : Le script JavaScript qui gère le changement de thème et sauvegarde le choix dans le navigateur.
3. `resources/views/components/theme-orbs.blade.php` : Les bulles lumineuses colorées en arrière-plan.
4. `resources/views/filament/topbar-ticker.blade.php` : Le bandeau défilant d'actualités en haut de l'écran.
5. `resources/views/filament/pages/theme-selector.blade.php` & `app/Filament/Pages/ThemeSelector.php` : La page personnalisée qui permet à l'utilisateur de choisir son thème visuel.
6. `app/Http/Middleware/ApplyUserTheme.php` : Middleware pour appliquer le thème.
7. `app/Providers/Filament/AdminPanelProvider.php` : (Fichier d'exemple). Il montre comment enregistrer les CSS/JS, les hooks (HEAD_START, BODY_START, GLOBAL_SEARCH_BEFORE), et le script de mode Nuit automatique en fonction de l'heure.

## Comment l'installer dans un nouveau projet :

1. **Copiez les fichiers** dans les répertoires correspondants de votre nouveau projet.
2. **Si vous utilisez Vite**, assurez-vous d'importer `resources/css/themes/theme.css` dans votre fichier CSS principal, ou compilez-le. Le plus simple est de lier le fichier directement ou de le copier dans `public/css/themes/theme.css`.
3. Dans votre `AdminPanelProvider.php`, ajoutez les `->renderHook(...)` pour injecter le CSS, le JS, et les bulles lumineuses (voir le fichier fourni comme modèle).
4. Le mode jour/nuit automatique (basé sur 19h-07h) est un petit script situé dans `AdminPanelProvider.php` (dans le `HEAD_START`).

## 📖 Documentation & Charte Graphique
Le dossier `documentation_design/` contient toute la réflexion UI/UX, les codes couleurs (Hexadécimal), les règles typographiques, et la charte graphique complète sous différents formats (PDF, Markdown, Word, HTML). Vous pouvez utiliser ces documents pour donner les bonnes directives à vos développeurs ou designers sur vos autres projets.
