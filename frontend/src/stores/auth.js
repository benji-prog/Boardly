// Bejelentkezési állapot: a bejelentkezett felhasználó adatai, reaktívan.
// A munkamenet a szerveren van; a böngésző csak a munkamenet-sütit tárolja.
import { reactive } from 'vue'

export const auth = reactive({
  user: null,
})

export function setUser(user) {
  auth.user = user
  applyTheme(user?.theme)
}

export function clearSession() {
  auth.user = null
  applyTheme('system')
}

/** A felhasználó témája (light / dark / system) a <html> elemre kerül. */
export function applyTheme(theme = 'system') {
  const root = document.documentElement
  if (theme === 'light' || theme === 'dark') root.dataset.theme = theme
  else delete root.dataset.theme
}
