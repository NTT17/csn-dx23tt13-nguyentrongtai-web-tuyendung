import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import axios from 'axios'

export const useAuthStore = defineStore('auth', () => {
  const user = ref(JSON.parse(localStorage.getItem('user')) || null)
  const token = ref(localStorage.getItem('token') || null)

  // Gắn sẵn token vào Axios nếu đã đăng nhập từ trước
  if (token.value) {
    axios.defaults.headers.common['Authorization'] = `Bearer ${token.value}`
  }

  const isLoggedIn = computed(() => !!token.value)
  const isStudent = computed(() => user.value?.role === 'student')
  const isEmployer = computed(() => user.value?.role === 'employer')
  const isAdmin = computed(() => user.value?.role === 'admin')

  const setAuth = (userData, tokenData) => {
    user.value = userData
    token.value = tokenData
    localStorage.setItem('user', JSON.stringify(userData))
    localStorage.setItem('token', tokenData)
    axios.defaults.headers.common['Authorization'] = `Bearer ${tokenData}`
  }

  const logout = async () => {
    try {
      await axios.post('http://localhost:8000/api/auth/logout')
    } catch (e) {
      // Bỏ qua nếu token đã hết hạn
    }
    user.value = null
    token.value = null
    localStorage.removeItem('user')
    localStorage.removeItem('token')
    delete axios.defaults.headers.common['Authorization']
  }

  return { user, token, isLoggedIn, isStudent, isEmployer, isAdmin, setAuth, logout }
})