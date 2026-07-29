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
                surface: '#f8fafc', // slate-50
                'surface-container': '#f1f5f9', // slate-100
                'surface-container-low': '#ffffff', // white
                'surface-container-high': '#e2e8f0', // slate-200
                'on-surface': '#0f172a', // slate-900
                'on-surface-variant': '#475569', // slate-600
                outline: '#94a3b8', // slate-400
                'outline-variant': '#cbd5e1', // slate-300
                
                // Modern Green (Emerald)
                primary: '#059669', // emerald-600
                'primary-hover': '#047857', // emerald-700
                'on-primary': '#ffffff',
                'primary-container': '#d1fae5', // emerald-100
                
                secondary: '#0f766e', // teal-600
                'secondary-hover': '#0d9488', // teal-500
                
                tertiary: '#0284c7', // light blue 600
                'tertiary-hover': '#0ea5e9',
                
                error: '#dc2626', // red-600
                success: '#16a34a', // green-600
                warning: '#ca8a04', // yellow-600
                danger: '#ef4444', // red-500
                'traffic-heavy': '#dc2626',
                'traffic-moderate': '#ea580c',
                'traffic-clear': '#16a34a',
            },
            fontFamily: {
                sans: ['"Inter"', ...defaultTheme.fontFamily.sans],
                display: ['"Plus Jakarta Sans"', 'sans-serif'],
                body: ['"Inter"', 'sans-serif'],
                label: ['"Inter"', 'sans-serif'],
            },
            boxShadow: {
                card: '0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03)',
                'card-hover': '0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.03)',
                float: '0 8px 24px rgba(5, 150, 105, 0.18)',
            },
        },
    },

    plugins: [forms],
};
