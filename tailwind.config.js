import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

const withOpacity = (cssVar) => `rgb(var(${cssVar}) / <alpha-value>)`;

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'Nunito', ...defaultTheme.fontFamily.sans],
                mono: ['JetBrains Mono', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                surface: {
                    page: withOpacity('--ts-bg-page'),
                    card: withOpacity('--ts-bg-card'),
                    subtle: withOpacity('--ts-bg-subtle'),
                    hover: withOpacity('--ts-bg-hover'),
                },
                line: {
                    DEFAULT: withOpacity('--ts-border'),
                    strong: withOpacity('--ts-border-strong'),
                },
                ink: {
                    DEFAULT: withOpacity('--ts-ink'),
                    strong: withOpacity('--ts-ink-strong'),
                    muted: withOpacity('--ts-ink-muted'),
                    subtle: withOpacity('--ts-ink-subtle'),
                },
                brand: {
                    DEFAULT: withOpacity('--ts-brand'),
                    hover: withOpacity('--ts-brand-hover'),
                    soft: withOpacity('--ts-brand-soft'),
                    ink: withOpacity('--ts-brand-ink'),
                },
                primary: {
                    DEFAULT: withOpacity('--ts-primary'),
                    hover: withOpacity('--ts-primary-hover'),
                    soft: withOpacity('--ts-primary-soft'),
                    ink: withOpacity('--ts-primary-ink'),
                },
                success: {
                    DEFAULT: withOpacity('--ts-success'),
                    hover: withOpacity('--ts-success-hover'),
                    soft: withOpacity('--ts-success-soft'),
                    ink: withOpacity('--ts-success-ink'),
                },
                warning: {
                    DEFAULT: withOpacity('--ts-warning'),
                    hover: withOpacity('--ts-warning-hover'),
                    soft: withOpacity('--ts-warning-soft'),
                    ink: withOpacity('--ts-warning-ink'),
                },
                danger: {
                    DEFAULT: withOpacity('--ts-danger'),
                    hover: withOpacity('--ts-danger-hover'),
                    soft: withOpacity('--ts-danger-soft'),
                    ink: withOpacity('--ts-danger-ink'),
                },
                neutral: {
                    DEFAULT: withOpacity('--ts-neutral'),
                    hover: withOpacity('--ts-neutral-hover'),
                },
                secondary: {
                    DEFAULT: withOpacity('--ts-secondary'),
                    hover: withOpacity('--ts-secondary-hover'),
                },
                scale: {
                    masuk: 'var(--ts-scale-masuk)',
                    keluar: 'var(--ts-scale-keluar)',
                    edit: 'var(--ts-scale-edit)',
                    wsConnected: withOpacity('--ts-ws-connected'),
                    wsDisconnected: withOpacity('--ts-ws-disconnected'),
                    plcGood: withOpacity('--ts-plc-good'),
                    plcWarn: withOpacity('--ts-plc-warn'),
                    plcError: withOpacity('--ts-plc-error'),
                },
            },
        },
    },

    plugins: [forms],
};
