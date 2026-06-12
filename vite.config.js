import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    server: {
        host: '0.0.0.0',
        port: 5173,
        strictPort: false,
        hmr: {
            host: '192.168.1.32',  // IP komputer Anda
            protocol: 'ws',
            port: 5173,
        },
        // Tambahkan CORS headers
        cors: true,
    },
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            // Tambahkan konfigurasi ini
            valetTls: false,
        }),
    ],
    // Konfigurasi untuk resolve asset paths
    base: '/',
    build: {
        manifest: true,
        outDir: 'public/build',
        rollupOptions: {
            input: ['resources/css/app.css', 'resources/js/app.js'],
        },
    },
});