<script setup>
import { RouterLink, RouterView, useRouter } from 'vue-router'
import { useAuthStore } from './stores/auth'

const authStore = useAuthStore()
const router = useRouter()

const handleLogout = async () => {
  await authStore.logout()
  router.push('/login')
}
</script>

<template>
  <div class="min-h-screen bg-gray-50">
    <nav class="bg-white border-b border-gray-200 px-6 py-3">
      <div class="max-w-5xl mx-auto flex items-center justify-between">
        <RouterLink to="/" class="text-lg font-bold text-blue-600">
          StudentJobs
        </RouterLink>

        <div class="flex items-center gap-4 text-sm font-medium">
          <RouterLink to="/" class="text-gray-600 hover:text-blue-600">
            Tìm việc làm
          </RouterLink>

          <!-- Chỉ hiện nút Nhà tuyển dụng nếu là Employer hoặc Admin -->
          <RouterLink
            v-if="authStore.isEmployer || authStore.isAdmin"
            to="/employer"
            class="px-3 py-1.5 bg-blue-50 text-blue-700 hover:bg-blue-100 rounded-md"
          >
            Kênh Nhà tuyển dụng
          </RouterLink>
          <RouterLink
  v-if="authStore.isAdmin"
  to="/admin"
  class="px-3 py-1.5 bg-purple-50 text-purple-700 hover:bg-purple-100 rounded-md"
>
  Quản trị Admin
</RouterLink>

          <!-- Nếu chưa đăng nhập -->
          <RouterLink
            v-if="!authStore.isLoggedIn"
            to="/login"
            class="px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-md"
          >
            Đăng nhập / Đăng ký
          </RouterLink>

          <!-- Nếu đã đăng nhập -->
          <div v-else class="flex items-center gap-3 pl-3 border-l border-gray-200">
            <span class="text-gray-700">
              👋 {{ authStore.user?.name }}
              <span class="text-xs px-2 py-0.5 bg-gray-100 text-gray-600 rounded uppercase">
                {{ authStore.user?.role }}
              </span>
            </span>
            <button
              @click="handleLogout"
              class="text-red-500 hover:underline text-xs cursor-pointer"
            >
              Đăng xuất
            </button>
          </div>
        </div>
      </div>
    </nav>

    <RouterView />
  </div>
</template>