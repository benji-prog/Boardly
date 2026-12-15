import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import { api } from './api'
import { setUser } from './stores/auth'
import './style.css'

async function start() {
  // Ha a böngészőnek van érvényes munkamenete, betöltjük a felhasználót, mielőtt a felület megjelenik.
  try {
    const { user } = await api('/session')
    if (user) setUser(user)
  } catch {
    // A szerver nem érhető el: vendégként indul a felület, a Rendszerállapot oldal mutatja a hibát.
  }
  createApp(App).use(router).mount('#app')
}

start()
