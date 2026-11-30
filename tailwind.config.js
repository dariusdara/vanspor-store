/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ['./resources/views/**/*.blade.php', './app/**/*.php'],
  theme: {
    extend: {
      colors: {
        bordo: { DEFAULT: '#AE1218', 50: '#FDF2F2', 100: '#FADADB', 600: '#C2161C', 700: '#AE1218', 800: '#8A0E13', 900: '#5C090C' },
        kirmizi: { DEFAULT: '#DA1A21', 600: '#DA1A21', 700: '#AE1218' },
        asit: { DEFAULT: '#FFFFFF', 600: '#F1F1F1' },
        ink: { DEFAULT: '#0E0E0E', 800: '#1A1A1A', 700: '#262626' },
        kemik: '#EEECE7',
        tas: { 100: '#F1EFEC', 200: '#E6E3DE', 300: '#D3CFC9', 500: '#8C8780', 700: '#4D4A46' },
      },
      fontFamily: {
        display: ['Anton', 'Impact', '"Arial Narrow"', 'sans-serif'],
        mono: ['"Space Mono"', 'ui-monospace', 'SFMono-Regular', 'Menlo', 'monospace'],
        sans: ['Inter', 'system-ui', '-apple-system', 'Segoe UI', 'Roboto', 'sans-serif'],
      },
      letterSpacing: { widest2: '.25em' },
      boxShadow: { hard: '4px 4px 0 0 #0E0E0E', 'hard-sm': '3px 3px 0 0 #0E0E0E', 'hard-red': '4px 4px 0 0 #DA1A21' },
      keyframes: { marquee: { from: { transform: 'translateX(0)' }, to: { transform: 'translateX(-50%)' } } },
      animation: { marquee: 'marquee 28s linear infinite', 'marquee-slow': 'marquee 45s linear infinite' },
    },
  },
  plugins: [],
};
