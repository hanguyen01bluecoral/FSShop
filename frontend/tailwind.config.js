/** @type {import('tailwindcss').Config} */
export default {
  mode: "jit",
  content: ["./**/*.{html,js}"],
  theme: {
    extend: {
      boxShadow: {
        'black-04': '0px 4px 12px 0px rgba(0, 0, 0, 0.04)',
        'black-015': '0px 4px 12px 0px rgba(0, 0, 0, 0.15)',
        'black-010': '0px 10px 36px 0px rgba(0, 0, 0, 0.10)',
        'black-05': '0px 1px 2px 0px rgba(16, 24, 40, 0.05)',
        'black-020': '0px 0px 20px 0px rgba(0, 0, 0, 0.20)',
      },

      backgroundColor: {
        'gray-010': 'rgba(52, 73, 183, 0.10)',
        'violet-1': 'rgba(52, 73, 183, 0.10)',
      },

      width: {
        'fill-available': '-webkit-fill-available',
      },
    },
  },
  plugins: [],
};

