import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',        // ← TAMBAHKAN INI
        './resources/js/**/*.vue',       // ← Jika pakai Vue
        './resources/css/**/*.css',      // ← TAMBAHKAN INI
        './app/Http/Livewire/**/*.php',  // ← Jika pakai Livewire
        './app/View/Components/**/*.php', // ← Jika pakai View Components
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};