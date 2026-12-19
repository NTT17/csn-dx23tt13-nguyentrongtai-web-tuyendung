import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'
import JobDetailView from '../views/JobDetailView.vue'
import EmployerView from '../views/EmployerView.vue'
import AdminView from '../views/AdminView.vue'
import AuthView from '../views/AuthView.vue'
import { useAuthStore } from '../stores/auth'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    { path: '/', name: 'home', component: HomeView },
    { path: '/jobs/:id', name: 'job-detail', component: JobDetailView },
    { path: '/login', name: 'login', component: AuthView },
    {
      path: '/employer',
      name: 'employer',
      component: EmployerView,
      meta: { requiresEmployer: true }
    },
    {
      path: '/admin',
      name: 'admin',
      component: AdminView,
      meta: { requiresAdmin: true }
    }
  ]
})

router.beforeEach((to) => {
  const authStore = useAuthStore()

  if (to.meta.requiresEmployer) {
    if (!authStore.isLoggedIn) return '/login'
    if (!authStore.isEmployer && !authStore.isAdmin) {
      alert('Chỉ tài khoản Nhà tuyển dụng mới có quyền truy cập trang này!')
      return '/'
    }
  }

  if (to.meta.requiresAdmin) {
    if (!authStore.isLoggedIn) return '/login'
    if (!authStore.isAdmin) {
      alert('Chỉ Quản trị viên (Admin) mới có quyền truy cập trang này!')
      return '/'
    }
  }
})

export default router