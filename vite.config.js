import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css', 
                'resources/js/app.js'
            ],
            refresh: true,
        }),
    ],
    build: {
        // Optimisations pour la production
        minify: 'terser',
        terserOptions: {
            compress: {
                drop_console: true, // Supprime les console.log en production
                drop_debugger: true,
            },
        },
        rollupOptions: {
            output: {
                // Séparation des chunks pour un meilleur cache
                manualChunks: {
                    vendor: ['axios'],
                },
                // Noms de fichiers avec hash pour le cache busting
                chunkFileNames: 'assets/js/[name].[hash].js',
                entryFileNames: 'assets/js/[name].[hash].js',
                assetFileNames: 'assets/[ext]/[name].[hash].[ext]',
            },
        },
        // Optimisations CSS
        cssCodeSplit: true,
        cssMinify: true,
        // Taille des chunks
        chunkSizeWarningLimit: 1000,
    },
    // Optimisations pour le développement
    server: {
        hmr: {
            overlay: false,
        },
    },
});
