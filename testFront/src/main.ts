import { createApp } from 'vue'
import './style.css'
import App from './App.vue'
import router from './router'
import { authService } from './services/auth.service'

const app = createApp(App)

// Initialize auth token if exists
const token = authService.getToken()
if (token) {
  authService.setToken(token)
}

app.use(router)
app.mount('#app')
