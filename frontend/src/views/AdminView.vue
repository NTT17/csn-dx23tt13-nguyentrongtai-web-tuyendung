<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const stats = ref({
  total_users: 0,
  total_students: 0,
  total_employers: 0,
  total_jobs: 0,
  pending_jobs: 0,
  total_applications: 0
})

const jobs = ref([])
const loading = ref(true)

const fetchData = async () => {
  loading.value = true
  try {
    const [statsRes, jobsRes] = await Promise.all([
      axios.get('http://localhost:8000/api/admin/stats'),
      axios.get('http://localhost:8000/api/admin/jobs')
    ])
    stats.value = statsRes.data
    jobs.value = jobsRes.data
  } catch (error) {
    console.error('Lỗi tải dữ liệu Admin:', error)
  } finally {
    loading.value = false
  }
}

const approveJob = async (id) => {
  try {
    await axios.patch(`http://localhost:8000/api/admin/jobs/${id}/approve`)
    fetchData()
  } catch (error) {
    alert('Không thể duyệt tin!')
  }
}

const deleteJob = async (id) => {
  if (!confirm('Bạn có chắc chắn muốn xóa tin tuyển dụng này không?')) return
  try {
    await axios.delete(`http://localhost:8000/api/admin/jobs/${id}`)
    fetchData()
  } catch (error) {
    alert('Không thể xóa tin!')
  }
}

onMounted(() => {
  fetchData()
})
</script>

<template>
  <main class="max-w-5xl mx-auto p-6">
    <header class="mb-6">
      <h1 class="text-2xl font-bold text-gray-800">Trang Quản Trị Hệ Thống (Admin)</h1>
      <p class="text-sm text-gray-500">Thống kê hoạt động và kiểm duyệt tin tuyển dụng</p>
    </header>

    <!-- 4 thẻ thống kê số liệu -->
    <section class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
      <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
        <p class="text-xs text-gray-500 uppercase font-medium">Tổng tài khoản</p>
        <p class="text-2xl font-bold text-gray-800 mt-1">{{ stats.total_users }}</p>
        <p class="text-xs text-gray-400 mt-1">
          {{ stats.total_students }} SV • {{ stats.total_employers }} DN
        </p>
      </div>

      <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
        <p class="text-xs text-gray-500 uppercase font-medium">Tổng tin tuyển dụng</p>
        <p class="text-2xl font-bold text-blue-600 mt-1">{{ stats.total_jobs }}</p>
      </div>

      <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
        <p class="text-xs text-gray-500 uppercase font-medium">Tin chờ duyệt</p>
        <p class="text-2xl font-bold text-amber-500 mt-1">{{ stats.pending_jobs }}</p>
      </div>

      <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
        <p class="text-xs text-gray-500 uppercase font-medium">Lượt nộp CV</p>
        <p class="text-2xl font-bold text-emerald-600 mt-1">{{ stats.total_applications }}</p>
      </div>
    </section>

    <!-- Bảng quản lý & duyệt tin tuyển dụng -->
    <section class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
      <div class="p-4 border-b border-gray-200">
        <h2 class="font-bold text-gray-800">Danh sách tin tuyển dụng trên hệ thống</h2>
      </div>

      <div v-if="loading" class="p-8 text-center text-gray-500">Đang tải dữ liệu...</div>

      <div v-else class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
          <thead>
            <tr class="bg-gray-50 border-b border-gray-200 text-gray-600">
              <th class="p-4">Vị trí tuyển dụng</th>
              <th class="p-4">Công ty</th>
              <th class="p-4">Hạn nộp</th>
              <th class="p-4">Trạng thái</th>
              <th class="p-4">Thao tác</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            <tr v-for="job in jobs" :key="job.id" class="hover:bg-gray-50">
              <td class="p-4 font-medium text-gray-800">{{ job.title }}</td>
              <td class="p-4 text-gray-600">{{ job.company?.name }}</td>
              <td class="p-4 text-gray-500">{{ job.deadline }}</td>
              <td class="p-4">
                <span
                  v-if="job.status === 'approved'"
                  class="px-2.5 py-1 bg-emerald-50 text-emerald-700 rounded-full text-xs font-medium"
                >
                  Đã hiển thị
                </span>
                <span
                  v-else
                  class="px-2.5 py-1 bg-amber-50 text-amber-700 rounded-full text-xs font-medium"
                >
                  Chờ duyệt
                </span>
              </td>
              <td class="p-4 space-x-2">
                <button
                  v-if="job.status !== 'approved'"
                  @click="approveJob(job.id)"
                  class="px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded text-xs cursor-pointer"
                >
                  Duyệt tin
                </button>
                <button
                  @click="deleteJob(job.id)"
                  class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded text-xs cursor-pointer"
                >
                  Xóa
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>
  </main>
</template>