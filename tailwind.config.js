/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ['./resources/views/**/*.blade.php', './app/**/*.php'],
  theme: {
    extend: {
      colors: {
        bordo: { DEFAULT: '#7A1428', 50: '#FBF1F3', 100: '#F3DCE1', 600: '#8E1830', 700: '#7A1428', 800: '#5E0F1F', 900: '#3D0914' },
        kirmizi: { DEFAULT: '#E3212F', 600: '#E3212F', 700: '#B8141F' },
        asit: { DEFAULT: '#D7FF3D', 600: '#C2EE1F' },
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
      boxShadow: { hard: '4px 4px 0 0 #0E0E0E', 'hard-sm': '3px 3px 0 0 #0E0E0E', 'hard-red': '4px 4px 0 0 #E3212F' },
      keyframes: { marquee: { from: { transform: 'translateX(0)' }, to: { transform: 'translateX(-50%)' } } },
      animation: { marquee: 'marquee 28s linear infinite', 'marquee-slow': 'marquee 45s linear infinite' },
    },
  },
  plugins: [],
};
