<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'
import { useAuthStore } from '../stores/auth'

const router = useRouter()
const authStore = useAuthStore()

const isRegister = ref(false)
const loading = ref(false)
const errorMessage = ref('')

const form = ref({
  name: '',
  email: '',
  password: '',
  role: 'student'
})

const handleSubmit = async () => {
  loading.value = true
  errorMessage.value = ''

  const url = isRegister.value
    ? 'http://localhost:8000/api/auth/register'
    : 'http://localhost:8000/api/auth/login'

  try {
    const res = await axios.post(url, form.value)
    authStore.setAuth(res.data.user, res.data.token)

    // Điều hướng tự động theo vai trò sau khi đăng nhập
    if (res.data.user.role === 'employer') {
      router.push('/employer')
    } else {
      router.push('/')
    }
  } catch (error) {
    errorMessage.value = error.response?.data?.message || 'Có lỗi xảy ra, vui lòng kiểm tra lại.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <main class="max-w-md mx-auto mt-12 p-6 bg-white rounded-lg border border-gray-200 shadow-sm">
    <h1 class="text-2xl font-bold text-center text-gray-800 mb-2">
      {{ isRegister ? 'Đăng ký tài khoản' : 'Đăng nhập hệ thống' }}
    </h1>
    <p class="text-xs text-center text-gray-500 mb-6">
      Tài khoản mẫu (mật khẩu 123456): sv@gmail.com | hr@gmail.com | admin@gmail.com
    </p>

    <div v-if="errorMessage" class="p-3 mb-4 bg-red-50 text-red-600 text-sm rounded border border-red-200">
      {{ errorMessage }}
    </div>

    <form @submit.prevent="handleSubmit" class="space-y-4">
      <div v-if="isRegister">
        <label class="block text-xs font-medium text-gray-700 mb-1">Họ và tên (hoặc Tên công ty) *</label>
        <input v-model="form.name" type="text" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm" placeholder="Nguyễn Văn A" />
      </div>

      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">Email *</label>
        <input v-model="form.email" type="email" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm" placeholder="email@example.com" />
      </div>

      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">Mật khẩu *</label>
        <input v-model="form.password" type="password" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm" placeholder="Ít nhất 6 ký tự" />
      </div>

      <div v-if="isRegister">
        <label class="block text-xs font-medium text-gray-700 mb-1">Bạn đăng ký với vai trò nào? *</label>
        <select v-model="form.role" class="w-full border border-gray-300 rounded px-3 py-2 text-sm bg-white">
          <option value="student">Sinh viên (Tìm việc & Thực tập)</option>
          <option value="employer">Nhà tuyển dụng (Đăng tin tuyển dụng)</option>
        </select>
      </div>

      <button
        type="submit"
        :disabled="loading"
        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded text-sm cursor-pointer transition"
      >
        {{ loading ? 'Đang xử lý...' : (isRegister ? 'Tạo tài khoản' : 'Đăng nhập') }}
      </button>
    </form>

    <div class="mt-5 text-center text-sm text-gray-600">
      <span v-if="!isRegister">
        Chưa có tài khoản?
        <button @click="isRegister = true; errorMessage = ''" class="text-blue-600 font-medium hover:underline cursor-pointer">
          Đăng ký ngay
        </button>
      </span>
      <span v-else>
        Đã có tài khoản?
        <button @click="isRegister = false; errorMessage = ''" class="text-blue-600 font-medium hover:underline cursor-pointer">
          Đăng nhập
        </button>
      </span>
    </div>
  </main>
</template>