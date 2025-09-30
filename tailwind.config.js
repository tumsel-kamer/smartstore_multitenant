const defaultTheme = require('tailwindcss/defaultTheme');
const forms = require('@tailwindcss/forms');
const typography = require('@tailwindcss/typography');

/** @type {import('tailwindcss').Config} */
module.exports = {
    // 1. AJOUT D'UN PREFICXE POUR TOUTES LES CLASSES TAILWIND
    prefix: 'tw-',

    // 2. AJOUT DES CHEMINS VERS LES FICHIERS CONTENANT DES CLASSES TAILWIND
    //    AFIN DE PURGER LE CSS INUTILE EN PRODUCTION
    //    (ICI, ON AJOUTE LES VUES LARAVEL ET LES FICHIERS BLADE)
    //    (AJOUTER AUSSI LES FICHIERS JS/TS SI NÉCESSAIRE)
    //    (PAR DÉFAUT, L'INSTALLATION DE JETSTREAM AJOUTE CES CHEMINS)
    //    (PENSER À AJOUTER LES CHEMINS VERS LES COMPOSANTS VUS DANS LES VUES)
    //    (PAR EXEMPLE, SI VOUS AVEZ DES COMPOSANTS DANS RESSOURCES/JS, AJOUTEZ './resources/js/**/*.vue' OU './resources/js/**/*.jsx')
    //    (AINSI, TOUTES LES CLASSES UTILISÉES DANS CES FICHIERS SERONT INCLUSES DANS LE CSS FINAL)
    //    (C'EST IMPORTANT POUR OPTIMISER LA TAILLE DU FICHIER CSS EN PRODUCTION)
    //    (VOIR LA DOCUMENTATION DE TAILWIND CSS POUR PLUS DE DÉTAILS)

    // 3. DESACTIVATION DE PREFLIGHT
    // Cela empêche Tailwind d'appliquer ses styles de base (preflight) qui peuvent entrer en conflit avec les styles par défaut de Laravel.
    // laissant Bootstrap (via son fichier app.css) gérer les styles de base.
    corePlugins: {
        preflight: false,
    },    
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            // 4. AJOUT D'UNE FAMILLE DE POLICE PERSONNALISÉE
            //    (ICI, ON AJOUTE 'Inter' AVANT LES POLICES PAR DÉFAUT)
            fontFamily: {
                sans: ['NunitoI', ...defaultTheme.fontFamily.sans],
            },
            // 5. AJOUT DE COULEURS PERSONNALISÉES
            colors: {
                primary: {
                    light: '#3ABFF8',
                },
            },
        },
    },

    plugins: [forms, typography],
};
