<script setup>
import AppFooter from '../components/AppFooter.vue'
import BoardIllustration from '../components/BoardIllustration.vue'
import { auth } from '../stores/auth'
import { afterLogin } from '../router'
import { t } from '../i18n'

const features = [1, 2, 3, 4]
</script>

<template>
  <main>
    <section class="hero">
      <div class="hero-inner">
        <div class="copy">
          <h1>{{ t('home.slogan') }}</h1>
          <p>{{ t('home.intro') }}</p>
          <RouterLink :to="auth.user ? afterLogin : '/register'" class="btn cta">
            {{ auth.user ? t('home.open') : t('home.start') }}
          </RouterLink>
        </div>
        <BoardIllustration class="art" />
      </div>
    </section>
    <section class="about">
      <div class="text">
        <h2>{{ t('home.aboutTitle') }}</h2>
        <p class="muted">{{ t('home.about') }}</p>
        <ul class="features">
          <li v-for="n in features" :key="n">
            <strong>{{ t(`home.f${n}.title`) }}</strong>
            <span class="muted">{{ t(`home.f${n}.text`) }}</span>
          </li>
        </ul>
      </div>
    </section>
  </main>
  <AppFooter />
</template>

<style scoped>
.hero { background: linear-gradient(180deg, var(--tan-100), var(--bg)); border-bottom: 1px solid var(--border); }
.hero-inner {
  max-width: 1100px; margin: 0 auto; padding: 4rem 16px 3.5rem;
  display: grid; grid-template-columns: 1.1fr 1fr; gap: 3rem; align-items: center;
}
h1 { font-size: clamp(2rem, 4.5vw, 3.1rem); color: var(--primary); letter-spacing: -.02em; }
.copy p { font-size: 1.08rem; color: var(--muted); max-width: 34rem; margin: 1.1rem 0 1.6rem; }
.cta { height: 46px; padding: 0 1.6rem; font-size: 1rem; }
.about { max-width: 1100px; margin: 0 auto; padding: 3.5rem 16px 1rem; }
.about h2 { font-size: 1.6rem; margin-bottom: .8rem; }
.about .text > p { max-width: 46rem; }
.features { list-style: none; padding: 0; margin: 1.8rem 0 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 1rem; }
.features li { display: grid; gap: .3rem; padding: 1rem 1.1rem; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); border-top: 3px solid var(--tan); }
@media (max-width: 820px) {
  .hero-inner { grid-template-columns: 1fr; padding-top: 2.5rem; gap: 2rem; text-align: center; }
  .copy p { margin-left: auto; margin-right: auto; }
  .art { max-width: 420px; width: 100%; margin: 0 auto; }
}
</style>
