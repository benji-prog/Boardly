import { defineConfig, loadEnv } from 'vite'
import vue from '@vitejs/plugin-vue'

// A fejlesztői szerver az /api kéréseket a Laravel backendnek továbbítja,
// így a böngészőnek nem kell másik címre (CORS) küldenie őket.
export default defineConfig(({ mode }) => {
  const env = loadEnv(mode, process.cwd(), '')
  const backend = env.BACKEND_URL || 'http://127.0.0.1:8000'

  return {
    plugins: [vue()],
    server: {
      port: 5173,
      proxy: {
        '/api': { target: backend, changeOrigin: true },
      },
    },
  }
})
