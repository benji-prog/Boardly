<script setup>
import { computed } from 'vue'
import AppFooter from '../components/AppFooter.vue'
import { t } from '../i18n'

const props = defineProps({ page: String })
const KEYS = { privacy: 'privacy', terms: 'terms', 'not-found': 'notFound' }
const key = computed(() => KEYS[props.page] || 'notFound')
</script>

<template>
  <main class="info">
    <h1>{{ t(`info.${key}.title`) }}</h1>
    <p class="muted">{{ t(`info.${key}.text`) }}</p>
    <RouterLink to="/" class="btn btn-ghost">{{ t('info.back') }}</RouterLink>
  </main>
  <AppFooter />
</template>

<style scoped>
.info { max-width: 720px; margin: 0 auto; padding: 4rem 16px 2rem; min-height: 50vh; }
h1 { margin-bottom: .6rem; }
p { margin-bottom: 1.6rem; }
</style>
