import './bootstrap';

// TAMBAHAN: Import file CSS agar font Druk Wide & Tailwind termuat
import '../css/app.css'; 

import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

Alpine.plugin(collapse);

window.Alpine = Alpine;

Alpine.start();

// Dynamically import tiptap for admin news page
document.addEventListener('DOMContentLoaded', () => {
    try {
        if (document.querySelector('#editor')) {
            import('./tiptap').then(({ default: mountTiptap }) => {
                mountTiptap('#editor', 'input[name="content"]');
            }).catch((e) => console.error('Failed to load tiptap:', e));
        }
    } catch (e) {
        console.error(e);
    }
});