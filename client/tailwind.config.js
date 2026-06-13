/** @type {import('tailwindcss').Config} */
export default {
  content: ['./index.html', './src/**/*.{js,ts,jsx,tsx}'],
  theme: {
    extend: {
      colors: {
        cbe: {
          purple: '#6B2C91',
          gold: '#F5A623',
          dark: '#1a1a2e',
        },
      },
    },
  },
  plugins: [],
}
