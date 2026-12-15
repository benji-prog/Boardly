<script setup>
import { ref } from 'vue'
import { api } from '../api'
import { auth, applyTheme } from '../stores/auth'
import { i18n, LOCALES, setLocale, t } from '../i18n'

const fullName = ref(auth.user?.full_name || '')
const profileMsg = ref('')
const profileErr = ref({})

const pw = ref({ current_password: '', password: '', password_confirmation: '' })
const pwMsg = ref('')
const pwErr = ref({})

async function saveProfile() {
  profileErr.value = {}
  profileMsg.value = ''
  try {
    auth.user = await api('/me', { method: 'PATCH', body: { full_name: fullName.value } })
    profileMsg.value = t('profile.saved')
  } catch (e) {
    profileErr.value = e.errors
  }
}

async function setTheme(theme) {
  applyTheme(theme)
  auth.user = await api('/me', { method: 'PATCH', body: { theme } })
}

async function changePassword() {
  pwErr.value = {}
  pwMsg.value = ''
  try {
    await api('/me/password', { method: 'PUT', body: pw.value })
    pw.value = { current_password: '', password: '', password_confirmation: '' }
    pwMsg.value = t('profile.passwordChanged')
  } catch (e) {
    pwErr.value = e.errors
  }
}
</script>

<template>
  <main v-if="auth.user" class="profile">
    <h1>{{ t('profile.title') }}</h1>

    <section class="card-surface">
      <h2>{{ t('profile.account') }}</h2>
      <form @submit.prevent="saveProfile">
        <div class="field">
          <label for="p-name">{{ t('auth.fullName') }}</label>
          <input id="p-name" v-model="fullName" class="input" maxlength="100" required />
          <span class="error">{{ profileErr.full_name?.[0] }}</span>
        </div>
        <div class="row2">
          <div class="field">
            <label>{{ t('auth.username') }}</label>
            <input class="input" :value="'@' + auth.user.username" disabled />
          </div>
          <div class="field">
            <label>{{ t('auth.email') }}</label>
            <input class="input" :value="auth.user.email" disabled />
          </div>
        </div>
        <div class="actions">
          <span class="ok">{{ profileMsg }}</span>
          <button class="btn">{{ t('common.save') }}</button>
        </div>
      </form>
    </section>

    <section class="card-surface">
      <h2>{{ t('profile.appearance') }}</h2>
      <div class="row2">
        <div class="field">
          <span class="lbl">{{ t('header.theme') }}</span>
          <div class="seg">
            <button v-for="th in ['light', 'dark', 'system']" :key="th" type="button" :class="{ on: auth.user.theme === th }" @click="setTheme(th)">
              {{ t(`theme.${th}`) }}
            </button>
          </div>
        </div>
        <div class="field">
          <span class="lbl">{{ t('profile.language') }}</span>
          <div class="seg">
            <button v-for="l in LOCALES" :key="l" type="button" :class="{ on: i18n.locale === l }" @click="setLocale(l)">
              {{ t(`lang.${l}`) }}
            </button>
          </div>
        </div>
      </div>
    </section>

    <section class="card-surface">
      <h2>{{ t('profile.password') }}</h2>
      <form @submit.prevent="changePassword">
        <div class="field">
          <label for="p-cur">{{ t('profile.currentPassword') }}</label>
          <input id="p-cur" v-model="pw.current_password" class="input" type="password" autocomplete="current-password" required />
          <span class="error">{{ pwErr.current_password?.[0] }}</span>
        </div>
        <div class="row2">
          <div class="field">
            <label for="p-new">{{ t('profile.newPassword') }}</label>
            <input id="p-new" v-model="pw.password" class="input" type="password" autocomplete="new-password" minlength="8" required />
            <span class="error">{{ pwErr.password?.[0] }}</span>
          </div>
          <div class="field">
            <label for="p-new2">{{ t('profile.newPassword2') }}</label>
            <input id="p-new2" v-model="pw.password_confirmation" class="input" type="password" autocomplete="new-password" required />
          </div>
        </div>
        <div class="actions">
          <span class="ok">{{ pwMsg }}</span>
          <button class="btn">{{ t('profile.changePassword') }}</button>
        </div>
      </form>
    </section>

  </main>
</template>

<style scoped>
.profile { max-width: 760px; margin: 0 auto; padding: 2rem 16px 4rem; display: grid; gap: 1.2rem; }
h1 { font-size: 1.6rem; }
section { padding: 1.2rem 1.3rem; }
h2 { font-size: 1.05rem; margin-bottom: 1rem; }
.row2 { display: grid; grid-template-columns: 1fr 1fr; gap: .8rem; }
.lbl { font-size: .85rem; font-weight: 600; }
.seg { display: flex; border: 1px solid var(--border); border-radius: 8px; overflow: hidden; }
.seg button { flex: 1; padding: .5rem 0; border: 0; background: none; color: var(--text); cursor: pointer; font: inherit; font-size: .9rem; text-transform: capitalize; }
.seg button.on { background: var(--primary); color: var(--primary-text); }
.actions { display: flex; align-items: center; justify-content: flex-end; gap: 1rem; }
.ok { color: #15803d; font-size: .88rem; }
.danger-zone { border-color: color-mix(in srgb, var(--danger) 45%, var(--border)); }
.check { display: flex; gap: .5rem; align-items: center; font-size: .9rem; margin-bottom: .8rem; }
.check input { width: 16px; height: 16px; }
@media (max-width: 600px) { .row2 { grid-template-columns: 1fr; } }
</style>
