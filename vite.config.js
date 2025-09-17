import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/views/js/sales/sale-item-row.js'
            ],
            refresh: true,
        }),
    ],
    define: {
        global: 'globalThis',
    },
    resolve: {
        alias: {
            '~bootstrap': 'node_modules/bootstrap',
            '~@fortawesome': 'node_modules/@fortawesome',
        }
    },
    build: {
        rollupOptions: {
            output: {
                assetFileNames: (assetInfo) => {
                    // Gestion des fichiers de polices FontAwesome
                    if (assetInfo.name && (assetInfo.name.endsWith('.woff') || 
                        assetInfo.name.endsWith('.woff2') || 
                        assetInfo.name.endsWith('.eot') || 
                        assetInfo.name.endsWith('.ttf'))) {
                        return 'fonts/[name][extname]';
                    }
                    return 'assets/[name]-[hash][extname]';
                }
            }
        }
    }
});