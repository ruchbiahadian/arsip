/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./app/Livewire/**/*.php",
  ],
  theme: {
    extend: {
      colors: {
        navy: {
          50:  '#e8edf3',
          100: '#c5d0de',
          200: '#9db3c8',
          300: '#7596b3',
          400: '#567fa3',
          500: '#3d6a93',
          600: '#335a7e',
          700: '#264869',
          800: '#1e3a56',
          900: '#1A3A5C',
        },
        teal: {
          50:  '#e0f5f7',
          100: '#b3e5eb',
          200: '#80d4de',
          300: '#4dc3d1',
          400: '#26b5c6',
          500: '#0aa7ba',
          600: '#0997a8',
          700: '#078392',
          800: '#06717d',
          900: '#0D7A8A',
        },
      },
      fontFamily: {
        sans: ['Arial', 'Helvetica Neue', 'sans-serif'],
      },
    },
  },
  plugins: [
    require('@tailwindcss/forms'),
  ],
}
