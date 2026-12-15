<script setup>
import { t } from '../i18n'
import icon from '../assets/logo-icon.png'
const year = new Date().getFullYear()
</script>

<template>
  <footer class="footer">
    <div class="inner">
      <div class="brand">
        <img :src="icon" alt="" width="32" height="32" />
        <span>{{ t('footer.text') }}</span>
      </div>
      <nav class="links">
        <span>© {{ year }} Boardly. {{ t('footer.rights') }}</span>
        <RouterLink to="/privacy">{{ t('footer.privacy') }}</RouterLink>
        <RouterLink to="/terms">{{ t('footer.terms') }}</RouterLink>
      </nav>
    </div>
  </footer>
</template>

<style scoped>
.footer { background: #23232f; color: #e8e8ef; margin-top: 3rem; }
.inner { max-width: 1100px; margin: 0 auto; padding: 1.6rem 16px; display: grid; gap: .9rem; }
.brand { display: flex; align-items: center; gap: .8rem; }
.links { display: flex; flex-wrap: wrap; gap: .4rem 1.6rem; font-size: .88rem; color: #b9b9c8; }
.links a { color: #e8e8ef; text-decoration: none; }
.links a:hover { text-decoration: underline; }
</style>
