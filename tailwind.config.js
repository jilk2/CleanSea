import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/**
 * Colours, fonts and corner radius follow the CleanSea style guide in Figma.
 *
 * @type {import('tailwindcss').Config}
 */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    /*
     * The site has a light design only. With 'class', the dark: variants (for example in Laravel's pagination)
     * only apply under a .dark class, which the site never sets, instead of following the system dark mode.
     */
    darkMode: 'class',

    theme: {
        /*
         * Every card and element uses the same 5px corner radius, so all radius sizes resolve to it.
         * Only `rounded-full` (avatars, toggles, round icon buttons) stays round.
         */
        borderRadius: {
            none: '0',
            sm: '5px',
            DEFAULT: '5px',
            md: '5px',
            lg: '5px',
            xl: '5px',
            '2xl': '5px',
            '3xl': '5px',
            full: '9999px',
        },

        extend: {
            colors: {
                /** Secondary background and navigation buttons. */
                ocean: {
                    DEFAULT: '#003755',
                    dark: '#02223E',
                },
                /** Tertiary background and the donate buttons. */
                aqua: {
                    DEFAULT: '#01CBE1',
                    dark: '#00B4C7',
                },
                /** Text and the underline below every section title. */
                ink: {
                    DEFAULT: '#170812',
                    muted: '#4A4453',
                },
                /** Main page background, and text on dark backgrounds. */
                mist: '#F4F4F6',
            },

            fontFamily: {
                sans: ['"Fira Sans"', ...defaultTheme.fontFamily.sans],
                mono: ['"Fira Mono"', ...defaultTheme.fontFamily.mono],
            },
        },
    },

    plugins: [forms],
};
