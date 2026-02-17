import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Space Grotesk', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                ink: {
                    50: '#f5f5f7',
                    100: '#e5e5ea',
                    200: '#c7c7cc',
                    300: '#a0a0a8',
                    400: '#6e6e78',
                    500: '#48484f',
                    600: '#333338',
                    700: '#28282d',
                    800: '#1c1c21',
                    900: '#121215',
                    950: '#0a0a0c',
                },
                electric: {
                    50: '#eef2ff',
                    100: '#dfe6ff',
                    200: '#c6cfff',
                    300: '#a3adff',
                    400: '#7c7fff',
                    500: '#6358f5',
                    600: '#5340e8',
                    700: '#4732cc',
                    800: '#392ba4',
                    900: '#322982',
                },
                accent: {
                    50: '#f0fdf4',
                    100: '#dcfce7',
                    200: '#bbf7d0',
                    300: '#4ade80',
                    400: '#22c55e',
                    500: '#16a34a',
                },
            },
        },
    },

    plugins: [forms],
};
