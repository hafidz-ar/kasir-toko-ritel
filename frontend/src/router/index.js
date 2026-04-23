import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/authStore.js'

// Definisi route aplikasi
const routes = [
  {
    path: '/login',
    name: 'login',
    component: () => import('@/pages/LoginPage.vue'),
    meta: { requiresGuest: true },
  },
  {
    path: '/',
    redirect: '/dashboard',
  },
  {
    path: '/dashboard',
    name: 'dashboard',
    component: () => import('@/pages/DashboardPage.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/pos',
    name: 'pos',
    component: () => import('@/pages/POSPage.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/inventory',
    name: 'inventory',
    component: () => import('@/pages/InventoryPage.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/analytics',
    name: 'analytics',
    component: () => import('@/pages/AnalyticsPage.vue'),
    meta: { requiresAuth: true, requiresOwner: true },
  },
  {
    path: '/approval',
    name: 'approval',
    component: () => import('@/pages/ApprovalPage.vue'),
    meta: { requiresAuth: true, requiresOwner: true },
  },
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes,
})

// Route guard berbasis peran
router.beforeEach((to, from, next) => {
  const authStore = useAuthStore()

  // Redirect ke login jika belum terautentikasi
  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    return next({ name: 'login' })
  }

  // Redirect ke dashboard jika sudah login tapi mencoba akses halaman guest
  if (to.meta.requiresGuest && authStore.isAuthenticated) {
    return next({ name: 'dashboard' })
  }

  // Tolak akses halaman Owner untuk Employee — redirect ke dashboard + pesan error
  if (to.meta.requiresOwner && !authStore.isOwner) {
    return next({ name: 'dashboard', query: { error: 'access_denied' } })
  }

  next()
})

export default router
