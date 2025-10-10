import { defineConfig, loadEnv } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig(({ mode }) => {
    const env = loadEnv(mode, process.cwd(), '');

    return {
        server: {
            host: '0.0.0.0',
            port: Number(env.VITE_PORT) || 5173,
            strictPort: true,
            cors: true, // ✅ penting agar bisa diakses dari device lain
            hmr: {
                host: env.VITE_PUSHER_HOST || '192.168.1.100', // ⚠️ IP LAN kamu
                protocol: env.VITE_PUSHER_SCHEME || 'ws',
                clientPort: Number(env.VITE_PORT) || 5173,
            },
        },
        plugins: [
            laravel({
                input: [
                    'resources/css/app.css',
                    'resources/js/app.js',
                ],
                refresh: true,
            }),
        ],
    };
});
