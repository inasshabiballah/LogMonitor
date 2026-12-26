import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

// Chart.js n'est chargé que sur la page qui contient des données de graphiques
if (document.getElementById('chart-data')) {
    import('./charts.js');
}