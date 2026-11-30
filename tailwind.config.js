/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ['./resources/views/**/*.blade.php', './app/**/*.php'],
  theme: {
    extend: {
      colors: {
        bordo: { DEFAULT: '#7A1428', 50: '#FBF1F3', 100: '#F3DCE1', 600: '#8E1830', 700: '#7A1428', 800: '#5E0F1F', 900: '#3D0914' },
        kirmizi: { DEFAULT: '#C8102E', 600: '#C8102E', 700: '#A50D26' },
        ink: { DEFAULT: '#121212', 800: '#1E1E1E', 700: '#2A2A2A' },
        kemik: '#F7F5F2',
        tas: { 100: '#F1EFEC', 200: '#E6E3DE', 300: '#D3CFC9', 500: '#8C8780', 700: '#4D4A46' },
      },
      fontFamily: {
        display: ['"Archivo Black"', '"Arial Black"', 'Impact', 'sans-serif'],
        sans: ['Inter', 'system-ui', '-apple-system', 'Segoe UI', 'Roboto', 'sans-serif'],
      },
      letterSpacing: { widest2: '.25em' },
    },
  },
  plugins: [],
};
