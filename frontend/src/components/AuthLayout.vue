<script setup>
import icon from '../assets/logo-icon.png'
defineProps({ title: String, subtitle: String })
</script>

<template>
  <main class="auth">
    <div class="box card-surface">
      <img :src="icon" alt="" width="52" height="52" class="icon" />
      <h1>{{ title }}</h1>
      <p class="muted">{{ subtitle }}</p>
      <slot />
    </div>
  </main>
</template>

<style scoped>
.auth { min-height: calc(100vh - var(--header-h)); display: grid; place-items: start center; padding: 6vh 16px 4rem; }
.box { width: min(420px, 100%); padding: 2rem 1.6rem 1.6rem; }
.icon { margin: 0 auto .8rem; }
h1 { text-align: center; font-size: 1.45rem; }
.box > p { text-align: center; margin: .3rem 0 1.4rem; }
</style>
