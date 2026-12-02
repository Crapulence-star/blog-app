import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            colors: {
                'bg-base': '#13141f',      // Глубокий ночной фон (не черный)
                'bg-card': '#1c1e2e',      // Фон карточек (чуть светлее)
                'text-main': '#e2e2e9',    // Основной текст (мягкий белый)
                'text-muted': '#9e9eaf',   // Вторичный текст (серо-лиловый)
                'accent': '#b8a9d6',       // Нежный лавандовый (основной акцент)
                'accent-hover': '#c9bce3', // Лавандовый при наведении
                'accent-glow': 'rgba(184, 169, 214, 0.15)', // Легкое свечение
            },
            fontFamily: {
                sans: ['Inter', 'sans-serif'],
                serif: ['Noto Serif', 'serif'],
            },
            boxShadow: {
                'soft': '0 4px 20px -2px rgba(0, 0, 0, 0.4)',
                'glow': '0 0 20px -5px rgba(184, 169, 214, 0.2)',
            }
        },
    },
    plugins: [],
};