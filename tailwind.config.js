/** @type {import('tailwindcss').Config} */
module.exports = {
  darkMode: 'class',
  content: [
    './*.php',
    './template-parts/**/*.php',
    './woocommerce/**/*.php',
    './inc/**/*.php',
    './js/**/*.js',
  ],
  theme: {
    extend: {
      colors: {
        // Dark Theme Colors
        'driffle-black': '#0C0C0C',
        'driffle-layer': '#161616',
        'driffle-surface': '#121212',
        'driffle-card': '#1a1a1a',
        'driffle-card-hover': '#252525',

        // Primary Colors
        'mint-green': '#00FFA3',
        'mint-green-hover': '#00e692',

        // Light Theme Colors
        'cloud-white': '#f5f5f7',
        'light-gray': '#a1a1aa',
        'pure-white': '#FFFFFF',

        // Accent Colors
        'accent-red': '#ff385c',
        'subscribe-blue': '#407BFF',

        // Platform Colors
        'xbox-green': '#107C10',
        'ps-blue': '#0070D1',
        'nintendo-red': '#E60012',
        'steam-blue': '#171a21',
        'epic-dark': '#343434',
        'gog-purple': '#8636a8',

        // Footer
        'footer-bg': '#141414',
      },
      fontFamily: {
        sans: ['Almarai', 'Tajawal', 'sans-serif'],
        onest: ['Onest', 'sans-serif'],
      },
      fontSize: {
        '2xs': ['0.625rem', { lineHeight: '0.875rem' }], // 10px
      },
      spacing: {
        '18': '4.5rem',
        '88': '22rem',
      },
      maxWidth: {
        'container': '1440px',
      },
      borderRadius: {
        'xl': '0.75rem',
        '2xl': '1rem',
      },
      transitionDuration: {
        '400': '400ms',
      },
      boxShadow: {
        'mint-glow': '0 0 15px rgba(0, 255, 163, 0.08)',
        'card': '0 10px 25px -5px rgba(0, 0, 0, 0.3)',
      },
      animation: {
        'fade-in': 'fadeIn 0.3s ease-out',
        'slide-up': 'slideUp 0.3s ease-out',
      },
      keyframes: {
        fadeIn: {
          '0%': { opacity: '0' },
          '100%': { opacity: '1' },
        },
        slideUp: {
          '0%': { opacity: '0', transform: 'translateY(10px)' },
          '100%': { opacity: '1', transform: 'translateY(0)' },
        },
      },
    },
  },
  plugins: [
    require('@tailwindcss/forms'),
    require('@tailwindcss/typography'),
  ],
};
