import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { resolve } from 'path';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.scss',
                'resources/js/app.js'
            ],
            refresh: true,
        }),
    ],
    resolve: {
        alias: {
            '~bootstrap': resolve(__dirname, 'node_modules/bootstrap'),
            '~@fortawesome': resolve(__dirname, 'node_modules/@fortawesome'),
        }
    },
    css: {
        preprocessorOptions: {
            scss: {
                additionalData: ``,
                quietDeps: true, // Supprime les warnings de dépendance
            }
        }
    }
});