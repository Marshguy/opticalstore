import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],
    darkMode: 'class',
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                serif: ['Playfair Display', ...defaultTheme.fontFamily.serif],
                inter: ['Inter', 'sans-serif'],
                playfair: ['Playfair Display', 'serif'],
            },
            colors: {
                primary: {
                    50: '#eff6ff',
                    100: '#dbeafe',
                    200: '#bfdbfe',
                    300: '#93c5fd',
                    400: '#60a5fa',
                    500: '#3b82f6',
                    600: '#2563eb',
                    700: '#1d4ed8',
                    800: '#1e40af',
                    900: '#1e3a8a',
                },
            },
            animation: {
                'fade-in': 'fadeIn 0.6s ease-out',
                'slide-up': 'slideUp 0.8s ease-out',
                'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0', transform: 'translateY(20px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                slideUp: {
                    '0%': { opacity: '0', transform: 'translateY(40px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
            },
            backgroundImage: {
                'gradient-primary': 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                'gradient-secondary': 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
                'gradient-accent': 'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
                'pattern': 'radial-gradient(circle at 25% 25%, #667eea 0%, transparent 50%), radial-gradient(circle at 75% 75%, #764ba2 0%, transparent 50%)',
            },
            boxShadow: {
                'glow': '0 10px 30px rgba(0, 0, 0, 0.2)',
                'glow-lg': '0 20px 40px rgba(0, 0, 0, 0.3)',
            },
            scale: {
                '102': '1.02',
                '103': '1.03',
            },
            backdropBlur: {
                'xs': '2px',
            },
            maxWidth: {
                '8xl': '88rem',
                '9xl': '96rem',
            },
            spacing: {
                '18': '4.5rem',
                '88': '22rem',
                '128': '32rem',
            },
            borderRadius: {
                '4xl': '2rem',
                '5xl': '2.5rem',
            },
            fontSize: {
                '2xs': '0.625rem',
                '3xs': '0.5rem',
            },
            lineHeight: {
                '12': '3rem',
                '14': '3.5rem',
            },
            zIndex: {
                '60': '60',
                '70': '70',
                '80': '80',
                '90': '90',
                '100': '100',
            },
            transitionDuration: {
                '400': '400ms',
                '600': '600ms',
                '800': '800ms',
                '1200': '1200ms',
            },
            transitionTimingFunction: {
                'bounce-in': 'cubic-bezier(0.68, -0.55, 0.265, 1.55)',
                'smooth': 'cubic-bezier(0.4, 0, 0.2, 1)',
            },
        },
    },
    plugins: [
        forms,
        function({ addUtilities, theme }) {
            const newUtilities = {
                '.text-shadow': {
                    'text-shadow': '2px 2px 4px rgba(0, 0, 0, 0.1)',
                },
                '.text-shadow-lg': {
                    'text-shadow': '3px 3px 6px rgba(0, 0, 0, 0.2)',
                },
                '.hover-scale': {
                    'transition': 'transform 0.3s ease',
                    '&:hover': {
                        'transform': 'scale(1.05)',
                    },
                },
                '.hover-glow': {
                    'transition': 'box-shadow 0.3s ease',
                    '&:hover': {
                        'box-shadow': '0 10px 30px rgba(0, 0, 0, 0.2)',
                    },
                },
                '.glass-effect': {
                    'backdrop-filter': 'blur(10px)',
                    'background': 'rgba(255, 255, 255, 0.1)',
                    'border': '1px solid rgba(255, 255, 255, 0.2)',
                },
                '.border-gradient': {
                    'border': '2px solid',
                    'border-image': 'linear-gradient(135deg, #667eea 0%, #764ba2 100%) 1',
                },
            };
            addUtilities(newUtilities);
        },
    ],
};
