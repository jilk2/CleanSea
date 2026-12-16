import Alpine from 'alpinejs';
import './donate.js';
import pausableAnimation from './pausable-animation.js';
import './fishdex-badges.js';
import './still-gif.js';

window.Alpine = Alpine;

Alpine.data('pausableAnimation', pausableAnimation);

Alpine.start();
