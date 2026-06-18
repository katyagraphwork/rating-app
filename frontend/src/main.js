import { createApp } from 'vue';
import App from './App.vue';
import router from './router.js';
import store from './state.js';
import axios from 'axios';
import PrimeVue from 'primevue/config';

import ConfirmationService from 'primevue/confirmationservice';
import Tooltip from 'primevue/tooltip';

import 'primevue/resources/themes/bootstrap4-light-blue/theme.css';
import 'primeicons/primeicons.css';
import 'primeflex/primeflex.css';
import 'primevue/resources/primevue.min.css';

window.axios = axios;

const app = createApp(App);

app.use(PrimeVue);
app.use(ConfirmationService);
app.directive('tooltip', Tooltip);

app.use(store);
app.use(router);

app.mount('#app');