import { createApp } from 'vue'
import './style.css'
import App from './App.vue'
import { createPinia } from 'pinia';
import piniaPluginPersistedstate from 'pinia-plugin-persistedstate';
import ToastPlugin from 'vue-toast-notification'
import router from './router';
import Toast from "vue-toastification";
import "vue-toastification/dist/index.css";



const app = createApp(App);

const pinia = createPinia();

pinia.use(piniaPluginPersistedstate);

app.use(pinia);
app.use(router)
app.use(Toast)
app.mount('#app');





