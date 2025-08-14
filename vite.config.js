import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/js/app.js',
                'resources/css/app.css',
                'resources/js/sales/create.js',
                'resources/css/sales/create.css',
                'resources/js/sales/returns/create.js',
                // Add other page-specific assets here
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
