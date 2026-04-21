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
            colors: {
                brand: {
                    50: '#fbf7f2',
                    100: '#f4eadc',
                    200: '#e9d5ba',
                    300: '#d9b58a',
                    400: '#c5925d',
                    500: '#b27644',
                    600: '#945b35',
                    700: '#75462c',
                    800: '#5e3927',
                    900: '#4d3023',
                    950: '#2a1913',
                },
                surface: {
                    50: '#fbfaf8',
                    100: '#f5f2ed',
                    200: '#eae2d7',
                },
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
