<script setup>
import { t } from '../i18n'
import { ref } from 'vue'
const open = ref(false)

// A súgó csak az elkészült funkciókat írja le.
const items = [
  'help.language',
  'help.account',
]
</script>

<template>
  <div class="help">
    <div v-if="open" class="tip card-surface" role="dialog" :aria-label="t('help.open')">
      <strong>{{ t('help.title') }}</strong>
      <ul>
        <li v-for="key in items" :key="key">{{ t(key) }}</li>
      </ul>
    </div>
    <button class="fab" :aria-expanded="open" :aria-label="t('help.open')" @click="open = !open">?</button>
  </div>
</template>

<style scoped>
.help { position: fixed; right: 18px; bottom: 18px; z-index: 20; display: grid; justify-items: end; gap: .6rem; }
.fab {
  width: 46px; height: 46px; border-radius: 50%; border: 0; cursor: pointer; font-size: 1.35rem; font-weight: 800;
  background: var(--navy); color: #fff; box-shadow: 0 4px 14px rgba(0, 0, 60, .3);
}
.tip { width: min(300px, calc(100vw - 36px)); padding: .9rem 1rem; font-size: .88rem; }
.tip ul { margin: .5rem 0 0; padding-left: 1.1rem; display: grid; gap: .35rem; }
</style>
