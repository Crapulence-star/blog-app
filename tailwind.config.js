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
                'bg-base': '#13141f',      // Глубокий ночной фон
                'bg-card': '#1c1e2e',      // Фон карточек
                'text-main': '#e2e2e9',    // Основной текст
                'text-muted': '#9e9eaf',   // Вторичный текст
                'accent': '#b8a9d6',       // Лавандовый акцент
                'accent-hover': '#c9bce3', // Акцент при наведении
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                serif: ['Noto Serif', ...defaultTheme.fontFamily.serif],
            },
            boxShadow: {
                'soft': '0 4px 20px -2px rgba(0, 0, 0, 0.4)',
                'glow': '0 0 20px -5px rgba(184, 169, 214, 0.2)',
            }
        },
    },
    plugins: [],
};