import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
  server: {
    host: '0.0.0.0',     // ✅ izinkan akses dari jaringan luar
    port: 5173,          // ✅ pastikan port tetap sama
    hmr: {
      host: '192.168.1.100', // ✅ GANTI ke IP LAN PC kamu
    },
  },
  plugins: [
    laravel({
      input: ['resources/css/app.css', 'resources/js/app.js'],
      refresh: true,
    }),
  ],
});
