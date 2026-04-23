/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './index.html',
    './src/**/*.{vue,js,ts,jsx,tsx}',
  ],
  theme: {
    extend: {
      // Palet warna POS Toko Material Ci Ali
      colors: {
        'toko-bg': '#FFFFFF',
        'toko-text': '#000000',
        'toko-aksi': '#FBBF24',
      },
      // Ukuran font minimal text-2xl (1.5rem) untuk aksesibilitas
      fontSize: {
        'base': ['1rem', { lineHeight: '1.5rem' }],
      },
    },
  },
  plugins: [],
}
