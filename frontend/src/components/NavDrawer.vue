<script setup>
// Mobil menü (a táblán a projektlista nyílik meg helyette).
import { t } from '../i18n'
import { auth } from '../stores/auth'
import { ui } from '../stores/ui'
</script>

<template>
  <div class="scrim" @click="ui.menuOpen = false">
    <nav class="drawer" @click.stop>
      <RouterLink to="/" @click="ui.menuOpen = false">{{ t('nav.home') }}</RouterLink>
      <template v-if="auth.user">
        <RouterLink to="/profile" @click="ui.menuOpen = false">{{ t('header.profile.link') }}</RouterLink>
      </template>
      <template v-else>
        <RouterLink to="/login" @click="ui.menuOpen = false">{{ t('header.signIn') }}</RouterLink>
        <RouterLink to="/register" @click="ui.menuOpen = false">{{ t('header.register') }}</RouterLink>
      </template>
    </nav>
  </div>
</template>

<style scoped>
.scrim { position: fixed; inset: var(--header-h) 0 0 0; background: rgba(10, 10, 30, .35); z-index: 25; }
.drawer { width: min(280px, 85vw); height: 100%; background: var(--surface); border-right: 1px solid var(--border); padding: .8rem; display: grid; align-content: start; gap: .2rem; }
.drawer a, .drawer button {
  padding: .7rem .8rem; border-radius: 8px; text-decoration: none; color: var(--text); font: inherit;
  background: none; border: 0; text-align: left; cursor: pointer;
}
.drawer a:hover, .drawer button:hover, .drawer a.router-link-exact-active { background: var(--surface-2); }
</style>
