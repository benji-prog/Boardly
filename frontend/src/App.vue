<script setup>
import { watch } from 'vue'
import { useRoute } from 'vue-router'
import AppHeader from './components/AppHeader.vue'
import HelpButton from './components/HelpButton.vue'
import NavDrawer from './components/NavDrawer.vue'
import { ui } from './stores/ui'

const route = useRoute()

// Oldalváltáskor a mobil menü bezárul.
watch(() => route.fullPath, () => { ui.menuOpen = false })
</script>

<template>
  <AppHeader />
  <NavDrawer v-if="ui.menuOpen" />
  <RouterView />
  <HelpButton />
</template>
