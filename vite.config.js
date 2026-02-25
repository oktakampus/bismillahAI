import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    server: { // TAMBAHKAN BAGIAN INI
        hmr: {
            host: 'localhost',
        },
        cors: true, // Ini untuk mengatasi error merah di console kamu
    },
});