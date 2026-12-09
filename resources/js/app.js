import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import carousel from './carousel';
import registerConsent from './consent';

window.Alpine = Alpine;

Alpine.plugin(focus);
Alpine.data('carousel', carousel);
registerConsent(Alpine);

Alpine.start();
