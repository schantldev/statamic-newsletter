const mix = require('laravel-mix');

mix.js('resources/js/newsletter.js', 'public/js/newsletter.js').vue({ version: 2 });