import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './App.vue'
import router from './router/index.js'
import './assets/main.css'

// Buat instance aplikasi Vue
const app = createApp(App)

// Daftarkan Pinia untuk state management
const pinia = createPinia()
app.use(pinia)

// Daftarkan Vue Router
app.use(router)

// Mount aplikasi ke DOM
app.mount('#app')
