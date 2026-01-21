/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./app/Filament/**/*.php",
    "./resources/views/filament/**/*.blade.php", // This is where your custom dashboard is
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}
