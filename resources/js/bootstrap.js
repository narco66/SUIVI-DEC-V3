import axios from 'axios';
import Alpine from 'alpinejs';
import * as bootstrap from 'bootstrap';
import ApexCharts from 'apexcharts';
import { Chart, registerables } from 'chart.js';

window.axios = axios;
window.bootstrap = bootstrap;
window.Alpine = Alpine;
window.ApexCharts = ApexCharts;
window.Chart = Chart;

Chart.register(...registerables);
Alpine.start();

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
