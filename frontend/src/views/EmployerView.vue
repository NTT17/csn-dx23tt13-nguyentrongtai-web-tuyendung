<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const activeTab = ref('applications') // 'applications' hoặc 'post-job'
const applications = ref([])
const loading = ref(false)
const message = ref('')

// Form đăng tin mới
const jobForm = ref({
  company_id: 1, // Mặc định chọn Công ty ABC (ID = 1)
  title: '',
  job_type: 'internship',
  location: 'TP. Hồ Chí Minh',
  salary: '',
  deadline: '',
  description: ''
})

// Lấy danh sách CV đã nộp
const fetchApplications = async () => {
  loading.value = true
  try {
    const res = await axios.get('http://localhost:8000/api/employer/applications')
    applications.value = res.data
  } catch (error) {
    console.error('Lỗi tải danh sách ứng viên:', error)
  } finally {
    loading.value = false
  }
}

// Đổi trạng thái hồ sơ
const updateStatus = async (id, newStatus) => {
  try {
    await axios.patch(`http://localhost:8000/api/employer/applications/${id}/status`, {
      status: newStatus
    })
    fetchApplications()
  } catch (error) {
    alert('Không thể cập nhật trạng thái!')
  }
}

// Đăng tin tuyển dụng mới
const submitJob = async () => {
  message.value = ''
  try {
    const res = await axios.post('http://localhost:8000/api/employer/jobs', jobForm.value)
    message.value = res.data.message
    jobForm.value = {
      company_id: 1,
      title: '',
      job_type: 'internship',
      location: 'TP. Hồ Chí Minh',
      salary: '',
      deadline: '',
      description: ''
    }
  } catch (error) {
    alert('Vui lòng kiểm tra lại thông tin nhập vào!')
  }
}

const statusLabel = (status) => {
  const map = {
    pending: { text: 'Chờ duyệt', class: 'bg-yellow-50 text-yellow-700' },
    reviewed: { text: 'Đã xem CV', class: 'bg-blue-50 text-blue-700' },
    interviewed: { text: 'Mời phỏng vấn', class: 'bg-emerald-50 text-emerald-700' },
    rejected: { text: 'Từ chối', class: 'bg-red-50 text-red-700' }
  }
  return map[status] || { text: status, class: 'bg-gray-100 text-gray-700' }
}

onMounted(() => {
  fetchApplications()
})
</script>

<template>
  <main class="max-w-5xl mx-auto p-6">
    <header class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-gray-800">Kênh Nhà Tuyển Dụng</h1>
        <p class="text-sm text-gray-500">Quản lý tin tuyển dụng và hồ sơ thực tập sinh</p>
      </div>

      <!-- Nút chuyển qua lại giữa 2 chức năng -->
      <div class="flex gap-2 bg-gray-100 p-1 rounded-lg">
        <button
          @click="activeTab = 'applications'; fetchApplications()"
          :class="activeTab === 'applications' ? 'bg-white shadow text-blue-600 font-semibold' : 'text-gray-600'"
          class="px-4 py-2 rounded-md text-sm cursor-pointer transition"
        >
          Hồ sơ ứng viên ({{ applications.length }})
        </button>
        <button
          @click="activeTab = 'post-job'; message = ''"
          :class="activeTab === 'post-job' ? 'bg-white shadow text-blue-600 font-semibold' : 'text-gray-600'"
          class="px-4 py-2 rounded-md text-sm cursor-pointer transition"
        >
          + Đăng tin mới
        </button>
      </div>
    </header>

    <!-- TAB 1: DANH SÁCH ỨNG VIÊN NỘP CV -->
    <section v-if="activeTab === 'applications'" class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
      <div v-if="loading" class="p-8 text-center text-gray-500">Đang tải danh sách ứng viên...</div>

      <div v-else-if="applications.length === 0" class="p-8 text-center text-gray-500">
        Chưa có sinh viên nào nộp hồ sơ ứng tuyển.
      </div>

      <div v-else class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
          <thead>
            <tr class="bg-gray-50 border-b border-gray-200 text-gray-600">
              <th class="p-4">Ứng viên</th>
              <th class="p-4">Vị trí ứng tuyển</th>
              <th class="p-4">File CV</th>
              <th class="p-4">Trạng thái</th>
              <th class="p-4">Thao tác</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            <tr v-for="app in applications" :key="app.id" class="hover:bg-gray-50">
              <td class="p-4">
                <div class="font-semibold text-gray-800">{{ app.student_name }}</div>
                <div class="text-xs text-gray-500">{{ app.student_email }} • {{ app.student_phone }}</div>
                <p v-if="app.cover_letter" class="text-xs text-gray-500 italic mt-1">"{{ app.cover_letter }}"</p>
              </td>
              <td class="p-4 font-medium text-gray-700">
                {{ app.job?.title }}
              </td>
              <td class="p-4">
                <a
                  :href="`http://localhost:8000/storage/${app.cv_path}`"
                  target="_blank"
                  class="inline-flex items-center px-3 py-1.5 bg-blue-50 text-blue-700 hover:bg-blue-100 rounded text-xs font-medium"
                >
                  📄 Xem CV (PDF)
                </a>
              </td>
              <td class="p-4">
                <span :class="statusLabel(app.status).class" class="px-2.5 py-1 rounded-full text-xs font-medium">
                  {{ statusLabel(app.status).text }}
                </span>
              </td>
              <td class="p-4 space-x-2">
                <button
                  @click="updateStatus(app.id, 'interviewed')"
                  class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded text-xs cursor-pointer"
                >
                  Mời PV
                </button>
                <button
                  @click="updateStatus(app.id, 'rejected')"
                  class="px-2.5 py-1 bg-red-500 hover:bg-red-600 text-white rounded text-xs cursor-pointer"
                >
                  Từ chối
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

    <!-- TAB 2: FORM ĐĂNG TIN TUYỂN DỤNG -->
    <section v-if="activeTab === 'post-job'" class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm max-w-2xl">
      <h2 class="text-lg font-bold text-gray-800 mb-4">Đăng tin tuyển dụng / thực tập mới</h2>

      <div v-if="message" class="p-3 mb-4 bg-emerald-50 text-emerald-700 text-sm rounded border border-emerald-200">
        {{ message }}
      </div>

      <form @submit.prevent="submitJob" class="space-y-4">
        <div>
          <label class="block text-xs font-medium text-gray-700 mb-1">Công ty đăng tuyển</label>
          <select v-model="jobForm.company_id" class="w-full border border-gray-300 rounded px-3 py-2 text-sm bg-white">
            <option :value="1">Công ty Công nghệ ABC</option>
            <option :value="2">Tập đoàn Viễn thông XYZ</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-medium text-gray-700 mb-1">Tiêu đề vị trí *</label>
          <input v-model="jobForm.title" type="text" required placeholder="VD: Thực tập sinh Frontend VueJS" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Hình thức làm việc *</label>
            <select v-model="jobForm.job_type" class="w-full border border-gray-300 rounded px-3 py-2 text-sm bg-white">
              <option value="internship">Thực tập sinh (Internship)</option>
              <option value="part_time">Bán thời gian (Part-time)</option>
              <option value="full_time">Toàn thời gian (Full-time)</option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Địa điểm làm việc *</label>
            <select v-model="jobForm.location" class="w-full border border-gray-300 rounded px-3 py-2 text-sm bg-white">
              <option value="TP. Hồ Chí Minh">TP. Hồ Chí Minh</option>
              <option value="Hà Nội">Hà Nội</option>
              <option value="Đà Nẵng">Đà Nẵng</option>
            </select>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Mức lương / Phụ cấp *</label>
            <input v-model="jobForm.salary" type="text" required placeholder="VD: 3.000.000 - 5.000.000 VNĐ" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" />
          </div>

          <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Hạn nộp hồ sơ *</label>
            <input v-model="jobForm.deadline" type="date" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm" />
          </div>
        </div>

        <div>
          <label class="block text-xs font-medium text-gray-700 mb-1">Mô tả công việc & Yêu cầu *</label>
          <textarea v-model="jobForm.description" rows="4" required placeholder="Nhập mô tả công việc, yêu cầu kỹ năng cho sinh viên..." class="w-full border border-gray-300 rounded px-3 py-2 text-sm"></textarea>
        </div>

        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2.5 rounded text-sm cursor-pointer">
          Đăng tin ngay
        </button>
      </form>
    </section>
  </main>
</template>