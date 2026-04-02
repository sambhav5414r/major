import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

import.meta.glob([
  '../assets/images/**',
  '../assets/fonts/**',
]);

Alpine.start();
