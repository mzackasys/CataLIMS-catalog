/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                // CataLIMS brand palette
                'cata-ocean': '#0F7FC4',
                'cata-midnight': '#01047B',
                'cata-acid': '#DEF434',
            },
            fontFamily: {
                'display': ['Space Grotesk', 'system-ui', 'sans-serif'],
                'mono': ['JetBrains Mono', 'Fira Code', 'monospace'],
            },
        },
    },
    plugins: [],
};