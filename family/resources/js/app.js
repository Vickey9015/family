import './bootstrap'; // Keep this if you need Bootstrap's JS functionalities

// Import jQuery if you haven't already and plan to use it globally
window.$ = window.jQuery = require('jquery');

// Import your custom scripts
import './family-dashboard';

// If you're using Alpine.js, ensure it's initialized
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();