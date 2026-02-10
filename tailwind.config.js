import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                // 1. Font Utama (Body text) - Creato Display
                sans: ['"Creato Display"', 'sans-serif', ...defaultTheme.fontFamily.sans],
                
                // 2. Font Baru - Druk Wide (Bisa dipanggil dengan class font-druk)
                druk: ['"Druk Wide"', 'sans-serif'], 
            },
            colors: {
                // Brand Colors - Primary (Updated)
                p50: '#fef2e6',
                p75: '#f9cb9a',
                p100: '#f7b570',
                p200: '#f39633',
                p300: '#f18009',
                p400: '#a95a06',
                p500: '#934e05',

                // Brand Colors - Secondary (New)
                s50: '#fbe6e7',
                s75: '#ed999d',
                s100: '#e66f74',
                s200: '#db3138',
                s300: '#d4070f',
                s400: '#94050b',
                s500: '#810409',

                b50: '#e8e8f7',
                b75: '#a2a1de',
                b100: '#7b7ad1',
                b200: '#4341bd',
                b300: '#1c1aaf',
                b400: '#14127a',
                b500: '#11106b',

                // Semantic Colors
                success: {
                    50: '#eefcea',
                    200: '#75e752',
                    500: '#368d1d',
                },
                info: {
                    50: '#e6f7fe',
                    200: '#2bb8fa',
                    500: '#006898',
                },
                warning: {
                    50: '#fffde5',
                    200: '#ffee30',
                    400: '#b3a404',
                },
                danger: {
                    50: '#ffecea',
                    300: '#fc3f2a',
                    500: '#9a261a',
                },
            },
            // Animasi untuk Mitra Strategis (Marquee)
            keyframes: {
                'scroll-right': {
                    '0%': { transform: 'translateX(-50%)' },
                    '100%': { transform: 'translateX(0)' },
                },
            },
            animation: {
                'scroll-right': 'scroll-right 40s linear infinite',
            },
        },
    }
};