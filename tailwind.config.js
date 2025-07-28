module.exports = {
  darkMode: 'class',
  content: [
    './**/*.php',
    './template-parts/html/**/*.html'
  ],
  theme: {
    extend: {
      colors: {
        primary: '#FFB800',
        'accent-1': '#FF3C75',
        'accent-2': '#00D6EF',
        'accent-3': '#925CFF',
        danger: '#EF4444'
      },
      screens: {
        sm: '640px',
        md: '768px',
        lg: '1024px',
        xl: '1200px'
      }
    }
  },
  corePlugins: {
    preflight: false
  }
};
