import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './App.vue'
import router from './router'
import './assets/main.css'
import '@vuepic/vue-datepicker/dist/main.css'
import { useAuthStore } from './stores/auth'

const app = createApp(App)
const pinia = createPinia()

app.use(pinia)

// Restore session (token -> /auth/me) before mounting so guards see auth state.
const auth = useAuthStore()
auth
  .bootstrap()
  .catch(() => {})
  .finally(() => {
    app.use(router)
    app.mount('#app')
  })
