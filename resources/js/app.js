 import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Jalankan Alpine setelah semua script dimuat
document.addEventListener('DOMContentLoaded', () => {
    Alpine.start();
});
