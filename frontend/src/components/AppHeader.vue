<script setup>
import { computed, ref, onMounted, onBeforeUnmount } from 'vue'
import { useRouter } from 'vue-router'
import logo from '../assets/logo.png'
import logoDark from '../assets/logo-darkmode.png'
import { api } from '../api'
import { auth, clearSession, applyTheme } from '../stores/auth'
import { ui } from '../stores/ui'
import { i18n, LOCALES, setLocale, t } from '../i18n'

const router = useRouter()
const profileOpen = ref(false)
const profileEl = ref(null)

const initials = computed(() =>
  (auth.user?.full_name || auth.user?.username || '?').split(/\s+/).map((p) => p[0]).slice(0, 2).join('').toUpperCase())

// --- Logo switching based on theme ---
const systemDark = ref(window.matchMedia('(prefers-color-scheme: dark)').matches)
let mq

function onSystemChange(e) { systemDark.value = e.matches }

const isDark = computed(() => {
  const theme = auth.user?.theme || 'system'
  return theme === 'dark' || (theme === 'system' && systemDark.value)
})

const currentLogo = computed(() => (isDark.value ? logoDark : logo))
// --------------------------------------

function toggleMenu() {
  ui.menuOpen = !ui.menuOpen
}

async function setTheme(theme) {
  applyTheme(theme)
  auth.user = await api('/me', { method: 'PATCH', body: { theme } })
}

async function logout() {
  profileOpen.value = false
  try { await api('/logout', { method: 'POST' }) } catch { /* a munkamenet már lejárhatott */ }
  clearSession()
  router.push({ name: 'home' })
}

function outside(e) { if (profileEl.value && !profileEl.value.contains(e.target)) profileOpen.value = false }

onMounted(() => {
  document.addEventListener('mousedown', outside)
  mq = window.matchMedia('(prefers-color-scheme: dark)')
  mq.addEventListener('change', onSystemChange)
})
onBeforeUnmount(() => {
  document.removeEventListener('mousedown', outside)
  mq?.removeEventListener('change', onSystemChange)
})
</script>

<template>
  <header class="app-header">
    <button class="icon-btn menu" :aria-label="t('header.menu')" @click="toggleMenu">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>

    <RouterLink to="/" class="brand" :aria-label="t('header.home')">
      <img :src="currentLogo" alt="Boardly" />
    </RouterLink>

    <div class="actions">
      <div class="lang" role="group" :aria-label="t('header.language')">
        <button v-for="l in LOCALES" :key="l" :class="{ on: i18n.locale === l }" @click="setLocale(l)">{{ l.toUpperCase() }}</button>
      </div>
      <RouterLink v-if="!auth.user" to="/login" class="btn btn-sm btn-ghost hide-mobile">{{ t('header.signIn') }}</RouterLink>

      <div ref="profileEl" class="profile">
        <button class="avatar" :class="{ guest: !auth.user }" :aria-label="t('header.profile')" @click="profileOpen = !profileOpen">
          <template v-if="auth.user">{{ initials }}</template>
          <svg v-else width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm0 2c-4.4 0-8 2.2-8 5v2h16v-2c0-2.8-3.6-5-8-5Z"/></svg>
        </button>
        <div v-if="profileOpen" class="dropdown card-surface" @click="profileOpen = false">
          <template v-if="auth.user">
            <div class="who">
              <strong>{{ auth.user.full_name }}</strong>
              <span class="muted">@{{ auth.user.username }}</span>
            </div>
            <RouterLink to="/profile" class="item">{{ t('header.profile.link') }}</RouterLink>
            <div class="theme" @click.stop>
              <span class="muted">{{ t('header.theme') }}</span>
              <div class="seg">
                <button v-for="th in ['light', 'dark', 'system']" :key="th" :class="{ on: auth.user.theme === th }" @click="setTheme(th)">{{ t(`theme.${th}`) }}</button>
              </div>
            </div>
            <button class="item" @click="logout">{{ t('header.signOut') }}</button>
          </template>
          <template v-else>
            <RouterLink to="/login" class="item">{{ t('header.signIn') }}</RouterLink>
            <RouterLink to="/register" class="item">{{ t('header.register') }}</RouterLink>
          </template>
        </div>
      </div>
    </div>
  </header>
</template>

<style scoped>
.app-header {
  position: sticky; top: 0; z-index: 30; height: var(--header-h);
  display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: .75rem;
  padding: 0 16px; background: var(--surface); border-bottom: 1px solid var(--border);
}
.menu { justify-self: start; }
.brand { justify-self: center; display: flex; align-items: center; }
.actions { display: flex; align-items: center; gap: .5rem; justify-self: end; }
.brand img { height: 34px; width: auto; }
.profile { position: relative; }
.lang { display: flex; border: 1px solid var(--border); border-radius: 8px; overflow: hidden; }
.lang button { border: 0; background: none; color: var(--text); padding: .3rem .5rem; font: inherit; font-size: .78rem; font-weight: 600; cursor: pointer; }
.lang button.on { background: var(--primary); color: var(--primary-text); }
.avatar {
  width: 38px; height: 38px; border-radius: 50%; border: 0; cursor: pointer;
  background: var(--tan); color: #fff; font-weight: 700; font-size: .85rem; display: grid; place-items: center;
}
.avatar.guest { background: var(--surface-2); color: var(--muted); }
.dropdown {
  position: absolute; right: 0; top: calc(100% + 8px); width: 240px; padding: .4rem; z-index: 40;
}
.who { display: grid; padding: .5rem .6rem .6rem; border-bottom: 1px solid var(--border); margin-bottom: .3rem; }
.who span { font-size: .85rem; }
.item {
  display: block; width: 100%; text-align: left; padding: .5rem .6rem; border-radius: 6px;
  color: var(--text); text-decoration: none; background: none; border: 0; font: inherit; cursor: pointer;
}
.item:hover { background: var(--surface-2); }
.theme { padding: .4rem .6rem .6rem; font-size: .85rem; }
.seg { display: flex; margin-top: .3rem; border: 1px solid var(--border); border-radius: 8px; overflow: hidden; }
.seg button { flex: 1; padding: .3rem 0; border: 0; background: none; color: var(--text); cursor: pointer; text-transform: capitalize; font: inherit; font-size: .8rem; }
.seg button.on { background: var(--primary); color: var(--primary-text); }
@media (max-width: 640px) {
  .hide-mobile { display: none; }
  .app-header { grid-template-columns: auto auto 1fr; }
  .brand { justify-self: start; }
  .actions { justify-self: end; }
  .brand img { height: 28px; }
}
</style>

<style>
/* Sötét témában a sötétkék felirat egy világos alapon marad olvasható. */
:root[data-theme="dark"] .app-header .brand { /*background: #f4ede5;*/ border-radius: 8px; padding: 3px 8px; }
@media (prefers-color-scheme: dark) {
  :root:not([data-theme="light"]) .app-header .brand { /*background: #f4ede5;*/ border-radius: 8px; padding: 3px 8px; }
}
</style>
