// tailwind.config.js (jika menggunakan build process)
module.exports = {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            colors: {
                primary: {
                    DEFAULT: '#8B4513',
                    50: '#FEF7E6',
                    100: '#FEF0CC',
                    500: '#8B4513',
                    600: '#7A3C10',
                },
                secondary: {
                    DEFAULT: '#D4AF37',
                    500: '#D4AF37',
                    600: '#BF9B2F',
                }
            },
            fontFamily: {
                'display': ['Playfair Display', 'serif'],
                'body': ['Inter', 'sans-serif'],
            },
            animation: {
                'marquee': 'marquee 30s linear infinite',
                'fade-in': 'fadeIn 0.5s ease-in-out',
            },
            keyframes: {
                marquee: {
                    '0%': { transform: 'translateX(0)' },
                    '100%': { transform: 'translateX(-100%)' },
                },
                fadeIn: {
                    '0%': { opacity: '0', transform: 'translateY(20px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                }
            }
        },
    },
    plugins: [],
}