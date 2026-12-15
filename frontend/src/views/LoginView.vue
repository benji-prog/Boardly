<script setup>
import { ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import AuthLayout from '../components/AuthLayout.vue'
import { api, fieldError } from '../api'
import { setUser } from '../stores/auth'
import { afterLogin } from '../router'
import { t } from '../i18n'

const route = useRoute()
const router = useRouter()
const form = ref({ email: '', password: '' })
const error = ref(null)
const busy = ref(false)

async function submit() {
  busy.value = true
  error.value = null
  try {
    setUser(await api('/login', { method: 'POST', body: form.value }))
    router.push(route.query.redirect || afterLogin)
  } catch (e) {
    error.value = e
  } finally {
    busy.value = false
  }
}
</script>

<template>
  <AuthLayout :title="t('auth.loginTitle')" :subtitle="t('auth.loginSubtitle')">
    <form @submit.prevent="submit">
      <div class="field">
        <label for="email">{{ t('auth.email') }}</label>
        <input id="email" v-model="form.email" class="input" type="email" autocomplete="email" required />
        <span class="error">{{ fieldError(error, 'email') }}</span>
      </div>
      <div class="field">
        <label for="password">{{ t('auth.password') }}</label>
        <input id="password" v-model="form.password" class="input" type="password" autocomplete="current-password" required />
        <span class="error">{{ fieldError(error, 'password') }}</span>
      </div>
      <p v-if="error && !Object.keys(error.errors).length" class="error">{{ error.message }}</p>
      <button class="btn full" :disabled="busy">{{ t('auth.loginBtn') }}</button>
    </form>
    <p class="switch muted">{{ t('auth.noAccount') }} <RouterLink to="/register">{{ t('auth.createOne') }}</RouterLink></p>
  </AuthLayout>
</template>

<style scoped>
.full { width: 100%; margin-top: .4rem; }
.switch { text-align: center; margin: 1.2rem 0 0; font-size: .92rem; }
</style>
