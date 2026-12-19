<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, RouterLink } from 'vue-router'
import axios from 'axios'

const route = useRoute()
const job = ref(null)
const loading = ref(true)

// Dữ liệu form ứng tuyển
const form = ref({
  student_name: '',
  student_email: '',
  student_phone: '',
  cover_letter: '',
  cv: null
})

const submitting = ref(false)
const successMessage = ref('')
const errorMessage = ref('')

// Lấy chi tiết công việc khi mở trang
onMounted(async () => {
  try {
    const res = await axios.get(`http://localhost:8000/api/jobs/${route.params.id}`)
    job.value = res.data
  } catch (error) {
    console.error('Lỗi tải chi tiết việc làm:', error)
  } finally {
    loading.value = false
  }
})

// Bắt sự kiện chọn file CV
const handleFileChange = (event) => {
  form.value.cv = event.target.files[0]
}

// Gửi form ứng tuyển (dùng FormData vì có đính kèm file)
const submitApplication = async () => {
  if (!form.value.cv) {
    errorMessage.value = 'Vui lòng chọn file CV định dạng PDF.'
    return
  }

  submitting.value = true
  errorMessage.value = ''
  successMessage.value = ''

  const formData = new FormData()
  formData.append('student_name', form.value.student_name)
  formData.append('student_email', form.value.student_email)
  formData.append('student_phone', form.value.student_phone)
  formData.append('cover_letter', form.value.cover_letter)
  formData.append('cv', form.value.cv)

  try {
  const res = await axios.post(
  `http://localhost:8000/api/jobs/${route.params.id}/apply`,
      formData,
      { headers: { 'Content-Type': 'multipart/form-data' } }
    )
    successMessage.value = res.data.message
    // Reset form sau khi nộp thành công
    form.value = { student_name: '', student_email: '', student_phone: '', cover_letter: '', cv: null }
  } catch (error) {
    errorMessage.value = error.response?.data?.message || 'Có lỗi xảy ra khi nộp hồ sơ.'
  } finally {
    submitting.value = false
  }
}
</script>

<template>
  <main class="max-w-4xl mx-auto p-6">
    <RouterLink to="/" class="text-sm text-blue-600 hover:underline mb-4 inline-block">
      ← Quay lại danh sách việc làm
    </RouterLink>

    <div v-if="loading" class="text-center py-10 text-gray-500">Đang tải thông tin...</div>

    <div v-else-if="job" class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <!-- Cột trái: Thông tin chi tiết công việc -->
      <section class="md:col-span-2 bg-white p-6 rounded-lg border border-gray-200 shadow-sm space-y-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-800">{{ job.title }}</h1>
          <p class="text-blue-600 font-medium mt-1">{{ job.company?.name }}</p>
        </div>

        <div class="flex flex-wrap gap-3 text-sm text-gray-600 border-y border-gray-100 py-3">
          <span>📍 {{ job.location }}</span>
          <span>💰 {{ job.salary }}</span>
          <span>⏳ Hạn nộp: {{ job.deadline }}</span>
        </div>

        <div>
          <h2 class="font-semibold text-gray-800 mb-2">Mô tả công việc</h2>
          <p class="text-gray-600 text-sm whitespace-pre-line leading-relaxed">
            {{ job.description }}
          </p>
        </div>

        <div v-if="job.company?.description" class="pt-4 border-t border-gray-100">
          <h2 class="font-semibold text-gray-800 mb-1">Về công ty</h2>
          <p class="text-gray-600 text-sm">{{ job.company.description }}</p>
        </div>
      </section>

      <!-- Cột phải: Form nộp CV -->
      <aside class="bg-white p-5 rounded-lg border border-gray-200 shadow-sm h-fit">
        <h2 class="text-lg font-bold text-gray-800 mb-4">Ứng tuyển ngay</h2>

        <div v-if="successMessage" class="p-3 mb-4 bg-emerald-50 text-emerald-700 text-sm rounded border border-emerald-200">
          {{ successMessage }}
        </div>

        <div v-if="errorMessage" class="p-3 mb-4 bg-red-50 text-red-600 text-sm rounded border border-red-200">
          {{ errorMessage }}
        </div>

        <form @submit.prevent="submitApplication" class="space-y-3">
          <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Họ và tên sinh viên *</label>
            <input v-model="form.student_name" type="text" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm" placeholder="Nguyễn Văn A" />
          </div>

          <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Email liên hệ *</label>
            <input v-model="form.student_email" type="email" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm" placeholder="sinhvien@gmail.com" />
          </div>

          <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Số điện thoại *</label>
            <input v-model="form.student_phone" type="text" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm" placeholder="0901234567" />
          </div>

          <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Tải lên CV (Chỉ nhận PDF, tối đa 5MB) *</label>
            <input type="file" accept=".pdf" required @change="handleFileChange" class="w-full text-xs text-gray-600 file:mr-2 file:py-1.5 file:px-3 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" />
          </div>

          <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Thư giới thiệu ngắn</label>
            <textarea v-model="form.cover_letter" rows="3" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" placeholder="Giới thiệu kỹ năng, kỳ thực tập của bạn..."></textarea>
          </div>

          <button
            type="submit"
            :disabled="submitting"
            class="w-full bg-blue-600 hover:bg-blue-700 disabled:bg-blue-300 text-white font-medium py-2.5 rounded text-sm cursor-pointer transition"
          >
            {{ submitting ? 'Đang gửi hồ sơ...' : 'Gửi hồ sơ ứng tuyển' }}
          </button>
        </form>
      </aside>
    </div>
  </main>
</template>