<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import AuthLayout from '../components/AuthLayout.vue'
import { api, fieldError } from '../api'
import { setUser } from '../stores/auth'
import { afterLogin } from '../router'
import { t } from '../i18n'

const router = useRouter()
const form = ref({ full_name: '', username: '', email: '', password: '', password_confirmation: '' })
const error = ref(null)
const busy = ref(false)

async function submit() {
  busy.value = true
  error.value = null
  try {
    setUser(await api('/register', { method: 'POST', body: form.value }))
    router.push(afterLogin)
  } catch (e) {
    error.value = e
  } finally {
    busy.value = false
  }
}
</script>

<template>
  <AuthLayout :title="t('auth.registerTitle')" :subtitle="t('auth.registerSubtitle')">
    <form @submit.prevent="submit">
      <div class="field">
        <label for="full_name">{{ t('auth.fullName') }}</label>
        <input id="full_name" v-model="form.full_name" class="input" autocomplete="name" maxlength="100" required />
        <span class="error">{{ fieldError(error, 'full_name') }}</span>
      </div>
      <div class="field">
        <label for="username">{{ t('auth.username') }}</label>
        <input id="username" v-model="form.username" class="input" autocomplete="username" minlength="3" maxlength="30"
               pattern="[A-Za-z0-9_]+" required />
        <small class="muted">{{ t('auth.usernameHint') }}</small>
        <span class="error">{{ fieldError(error, 'username') }}</span>
      </div>
      <div class="field">
        <label for="email">{{ t('auth.email') }}</label>
        <input id="email" v-model="form.email" class="input" type="email" autocomplete="email" required />
        <span class="error">{{ fieldError(error, 'email') }}</span>
      </div>
      <div class="field">
        <label for="password">{{ t('auth.password') }}</label>
        <input id="password" v-model="form.password" class="input" type="password" autocomplete="new-password" minlength="8" required />
        <span class="error">{{ fieldError(error, 'password') }}</span>
      </div>
      <div class="field">
        <label for="password2">{{ t('auth.password2') }}</label>
        <input id="password2" v-model="form.password_confirmation" class="input" type="password" autocomplete="new-password" required />
      </div>
      <p v-if="error && !Object.keys(error.errors).length" class="error">{{ error.message }}</p>
      <button class="btn full" :disabled="busy">{{ t('auth.registerBtn') }}</button>
    </form>
    <p class="switch muted">{{ t('auth.hasAccount') }} <RouterLink to="/login">{{ t('auth.loginTitle') }}</RouterLink></p>
  </AuthLayout>
</template>

<style scoped>
.full { width: 100%; margin-top: .4rem; }
.switch { text-align: center; margin: 1.2rem 0 0; font-size: .92rem; }
small { font-size: .78rem; }
</style>
