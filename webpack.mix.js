const mix = require('laravel-mix');

mix.js('resources/js/app.js', 'public/js')
    .sass('resources/sass/plantilla/base.scss', 'public/css')
    .vue(); // Add this line to enable Vue loader
