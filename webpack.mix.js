const mix = require('laravel-mix');
const tailwindcss = require('tailwindcss');

mix.js('resources/js/newsletter.js', 'public/js/newsletter.js')
    .sass('resources/sass/newsletter.scss', 'public/css')
    .options({
        processCssUrls: false,
        postCss: [ tailwindcss('./tailwind.config.js') ],
    });