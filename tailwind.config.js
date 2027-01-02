/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ["./resources/**/*.blade.php", "./resources/**/*.js"],
  theme: {
    extend: {
      fontFamily: {
        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
      },
      colors: {
        ink: '#1F1F1F',
        charcoal: '#2C2C2C',
        muted: '#525252',
        gold: {
          DEFAULT: '#E6C229',
          hover: '#D4B01E',
        },
        mist: '#F7F7F7',
        line: '#E5E5E5',
        danger: '#B91C1C',
      },
    },
  },
  plugins: [],
};
