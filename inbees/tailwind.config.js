/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        'inbees-orange': '#FF8C00',
        'inbees-yellow': '#FFD700',
        'inbees-black': '#1A1A1A',
        'inbees-grey': '#6B6B6B',
      },

      fontFamily: {
        'retro': ['"Press Start 2P"', 'cursive'],
        'modern': ['Inter', 'ui-sans-serif', 'system-ui'],
      },

      animation: {
        'float': 'float 3s ease-in-out infinite',
        'pulse-soft': 'pulse-soft 2.5s ease-in-out infinite',
      },

      keyframes: {
        float: {
          '0%, 100%': { transform: 'translateY(0px)' },
          '50%': { transform: 'translateY(-20px)' },
        },
        'pulse-soft': {
          '0%, 100%': { opacity: 1 },
          '50%': { opacity: 0.6 },
        },
      },

      boxShadow: {
        'glow-orange': '0 0 40px rgba(255, 140, 0, 0.25)',
      },
    },
  },
  plugins: [],
}
