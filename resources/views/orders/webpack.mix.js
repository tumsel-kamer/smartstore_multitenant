const mix = require('laravel-mix');

// Compilation des assets
mix.js('resources/js/app.js', 'public/js')
   .sass('resources/sass/app.scss', 'public/css')
   .copy('node_modules/@fortawesome/fontawesome-free/webfonts', 'public/webfonts')
   .copy('node_modules/animate.css/animate.min.css', 'public/css/animate.min.css')
   .version();