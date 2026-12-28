import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import { createIcons, icons } from 'lucide';

window.Alpine = Alpine;
window.Chart = Chart;
window.lucideRefresh = () => {
    createIcons({ icons });
};

document.addEventListener('DOMContentLoaded', () => {
    createIcons({ icons });
});

Alpine.start();
