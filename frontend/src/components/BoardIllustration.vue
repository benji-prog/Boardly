<script setup>
import { columnName } from '../i18n'
// Kis, kódból rajzolt táblaillusztráció a nyitóoldalra (nincs szükség képfájlra).
const cols = [
  { name: 'To do', cards: ['#ffdf4f', '#ffffff', '#93c5fd'] },
  { name: 'In progress', cards: ['#6ee7b7', '#ffffff'] },
  { name: 'Done', cards: ['#ffffff', '#93c5fd', '#ffdf4f'] },
]
</script>

<template>
  <div class="illus" aria-hidden="true">
    <div v-for="c in cols" :key="c.name" class="col">
      <span>{{ columnName(c.name) }}</span>
      <div v-for="(color, i) in c.cards" :key="i" class="card" :style="{ background: color }">
        <i /><i class="short" />
      </div>
    </div>
  </div>
</template>

<style scoped>
.illus {
  display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; padding: 14px;
  background: var(--tan); border-radius: 18px; box-shadow: 0 18px 40px rgba(0, 0, 60, .18);
}
.col { background: rgba(255, 255, 255, .28); border-radius: 10px; padding: 8px; display: grid; gap: 7px; align-content: start; min-height: 170px; }
.col span { font-size: .72rem; font-weight: 700; color: #fff; text-transform: uppercase; letter-spacing: .04em; }
.card { border-radius: 7px; padding: 8px; display: grid; gap: 5px; box-shadow: 0 1px 2px rgba(0, 0, 0, .08); }
.card i { display: block; height: 6px; border-radius: 3px; background: rgba(0, 0, 60, .28); }
.card i.short { width: 60%; }
</style>
