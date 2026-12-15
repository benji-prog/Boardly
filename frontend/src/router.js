import { createRouter, createWebHistory } from 'vue-router'
import { auth } from './stores/auth'
import HomeView from './views/HomeView.vue'

/** Bejelentkezés után ide kerül a felhasználó. */
export const afterLogin = '/profile'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/', name: 'home', component: HomeView },
    { path: '/login', name: 'login', component: () => import('./views/LoginView.vue'), meta: { guest: true } },
    { path: '/register', name: 'register', component: () => import('./views/RegisterView.vue'), meta: { guest: true } },
    { path: '/profile', name: 'profile', component: () => import('./views/ProfileView.vue'), meta: { auth: true } },
    { path: '/privacy', name: 'privacy', component: () => import('./views/InfoView.vue'), props: { page: 'privacy' } },
    { path: '/terms', name: 'terms', component: () => import('./views/InfoView.vue'), props: { page: 'terms' } },
    { path: '/:pathMatch(.*)*', name: 'not-found', component: () => import('./views/InfoView.vue'), props: { page: 'not-found' } },
  ],
  scrollBehavior: () => ({ top: 0 }),
})

// Védett oldalak: bejelentkezés nélkül a belépésre irányítunk.
router.beforeEach((to) => {
  if (to.meta.auth && !auth.user) return { name: 'login', query: { redirect: to.fullPath } }
  if (to.meta.guest && auth.user) return afterLogin
})

export default router
