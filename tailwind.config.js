/** @type {import('tailwindcss').Config} */

const { colors: defaultColors } = require('tailwindcss/defaultTheme')
const colors = require('tailwindcss/colors')

const themeColors = {
    ...defaultColors,
    ...{
      'primary': {
        '100': '#009fb8',
        '500': '#007c8f',
        DEFAULT: '#006879',
        '600': '#006879',
        '700': '#005866',
        '800': '#004752',
      },
      danger: colors.rose,
      success: colors.green,
      warning: colors.yellow,
    },
  }

module.exports = {
    darkMode: 'class',
    content: [
      "./resources/**/*.blade.php",
      "./resources/**/*.js",
      "./resources/**/*.vue",
      './vendor/rappasoft/laravel-livewire-tables/resources/views/**/*.blade.php',
      './vendor/filament/**/*.blade.php',
    ],
    theme: {
        extend: {
          colors: themeColors,
          screens: {
            print: {raw: 'print'},
            screen: {raw: 'screen'},
          },
        },
    },
    variants: {
        space: ['responsive', 'direction', 'text'],
        textDecoration: ['responsive', 'hover', 'focus'],
    },
    plugins: [
        require('@tailwindcss/forms'),
        require('@tailwindcss/typography'),
        require('@tailwindcss/aspect-ratio'),
        require('tailwindcss-rtl'),
    ],
}
