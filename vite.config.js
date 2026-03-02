import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    server: {
        host: '192.168.1.21',  // Membuka akses ke semua IP (termasuk dari device lain)
        port: 5173,       // Port default Vite, pastikan ini tidak diblokir firewall
        strictPort: true, // Wajib gunakan port ini, tidak pindah otomatis
    },
    plugins: [
        laravel({
            input: [
                'resources/js/app.js',
                'resources/css/app.css',
            ],
            refresh: true,
        }),
    ],
});
