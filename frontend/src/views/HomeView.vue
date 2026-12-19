<script setup>
import { ref, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import axios from 'axios'

const jobs = ref([])
const loading = ref(false)

const filters = ref({
  q: '',
  type: '',
  location: ''
})

const fetchJobs = async () => {
  loading.value = true
  try {
   const res = await axios.get('http://localhost:8000/api/jobs', {
  params: filters.value
    })
    jobs.value = res.data
  } catch (error) {
    console.error('Lỗi tải danh sách việc làm:', error)
  } finally {
    loading.value = false
  }
}

const resetFilters = () => {
  filters.value = { q: '', type: '', location: '' }
  fetchJobs()
}

const formatJobType = (type) => {
  const map = {
    internship: 'Thực tập sinh',
    part_time: 'Bán thời gian',
    full_time: 'Toàn thời gian'
  }
  return map[type] || type
}

onMounted(() => {
  fetchJobs()
})
</script>

<template>
  <main class="max-w-5xl mx-auto p-6">
    <header class="mb-6">
      <h1 class="text-2xl font-bold text-blue-600">
        Việc làm & Thực tập Sinh viên
      </h1>
      <p class="text-sm text-gray-500 mt-1">
        Tìm kiếm cơ hội thực tập và việc làm phù hợp với chuyên ngành của bạn
      </p>
    </header>

    <!-- Khung Tìm kiếm & Bộ lọc -->
    <section class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm mb-6">
      <form @submit.prevent="fetchJobs" class="grid grid-cols-1 md:grid-cols-4 gap-3">
        <input
          v-model="filters.q"
          type="text"
          placeholder="Tên vị trí, công ty..."
          class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-blue-500"
        />

        <select
          v-model="filters.type"
          class="border border-gray-300 rounded-md px-3 py-2 text-sm bg-white focus:outline-none focus:border-blue-500"
        >
          <option value="">Tất cả hình thức</option>
          <option value="internship">Thực tập sinh (Internship)</option>
          <option value="part_time">Bán thời gian (Part-time)</option>
          <option value="full_time">Toàn thời gian (Full-time)</option>
        </select>

        <select
          v-model="filters.location"
          class="border border-gray-300 rounded-md px-3 py-2 text-sm bg-white focus:outline-none focus:border-blue-500"
        >
          <option value="">Tất cả địa điểm</option>
          <option value="TP. Hồ Chí Minh">TP. Hồ Chí Minh</option>
          <option value="Hà Nội">Hà Nội</option>
          <option value="Đà Nẵng">Đà Nẵng</option>
        </select>

        <div class="flex gap-2">
          <button
            type="submit"
            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2 px-4 rounded-md cursor-pointer"
          >
            Tìm kiếm
          </button>
          <button
            type="button"
            @click="resetFilters"
            class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium py-2 px-3 rounded-md cursor-pointer"
          >
            Xóa
          </button>
        </div>
      </form>
    </section>

    <!-- Trạng thái tải / trống -->
    <div v-if="loading" class="text-center py-10 text-gray-500">
      Đang tải danh sách việc làm...
    </div>

    <div
      v-else-if="jobs.length === 0"
      class="text-center py-10 bg-gray-50 rounded-lg border border-dashed border-gray-300 text-gray-500"
    >
      Không tìm thấy công việc nào phù hợp với bộ lọc hiện tại.
    </div>

    <!-- Danh sách việc làm -->
    <div v-else class="space-y-4">
      <article
        v-for="job in jobs"
        :key="job.id"
        class="p-5 bg-white border border-gray-200 rounded-lg shadow-sm hover:border-blue-300 transition"
      >
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-2">
          <div>
            <!-- Tiêu đề bấm được sang trang chi tiết -->
            <RouterLink
              :to="`/jobs/${job.id}`"
              class="text-lg font-semibold text-gray-800 hover:text-blue-600 transition"
            >
              {{ job.title }}
            </RouterLink>
            <p class="text-sm text-gray-600 mt-1">
              {{ job.company?.name }} • {{ job.location }}
            </p>
          </div>
          <span class="text-emerald-600 font-semibold text-sm shrink-0">
            {{ job.salary }}
          </span>
        </div>

        <div class="mt-3 flex items-center justify-between text-sm">
          <span class="px-2.5 py-1 bg-blue-50 text-blue-700 rounded font-medium">
            {{ formatJobType(job.job_type) }}
          </span>
          <span class="text-xs text-gray-400">
            Hạn nộp: {{ job.deadline }}
          </span>
        </div>
      </article>
    </div>
  </main>
</template>