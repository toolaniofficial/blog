import './bootstrap';

import Alpine from 'alpinejs';
import carousel from './components/carousel';

window.Alpine = Alpine;
Alpine.data('carousel', carousel);
Alpine.start();
