/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ["./resources/**/*.blade.php", "./resources/**/*.js"],
  theme: {
    extend: {
      fontFamily: {
        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
        mono: ['"JetBrains Mono"', 'monospace'],
      },
      colors: {
        canvas: '#F8FAFC',
        surface: '#FFFFFF',
        line: '#E2E8F0',
        civic: '#0F172A',
        brand: {
          DEFAULT: '#059669',
          hover: '#047857',
          tint: '#ECFDF5',
        },
        muted: '#475569',
      },
    },
  },
  plugins: [],
};

