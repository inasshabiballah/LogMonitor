import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                soc: {
                    bg: '#0B1120',
                    sidebar: '#111827',
                    card: '#172337',
                    border: '#263449',
                    primary: '#3B82F6',
                    success: '#10B981',
                    warning: '#F59E0B',
                    danger: '#EF4444',
                    text: '#F8FAFC',
                    muted: '#94A3B8',
                },
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0', transform: 'translateY(6px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
            },
            animation: {
                'fade-in': 'fadeIn .35s ease-out',
            },
        },
    },

    plugins: [forms],
};