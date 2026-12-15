// Felületi állapot, amelyen több komponens osztozik.
import { reactive } from 'vue'

export const ui = reactive({
  menuOpen: false,          // mobil menü / oldalsáv
})
