/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./assets/**/*.js",
    "./templates/**/*.html.twig",
    "./src/**/*.php",
    "./vendor/symfony/twig-bridge/Resources/views/Form/tailwind_2_layout.html.twig",
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}
