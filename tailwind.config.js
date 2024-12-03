/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './resources/views/**/*.blade.php',   // Automatically target all Blade files
    './resources/js/**/*.js',             // Automatically target all JS files
    './resources/css/**/*.css',           // Automatically target all CSS files
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}

