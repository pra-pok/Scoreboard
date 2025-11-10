import { createApp } from 'vue';
import App from './App.vue';
import router from './router'; // your Vue Router setup
import '../css/app.css'; // Import Tailwind CSS

const app = createApp(App);

app.use(router);

app.mount('#app');
