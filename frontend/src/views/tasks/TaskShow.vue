<template>
  <div v-if="task">
    <div class="d-flex justify-content-between mb-4">
      <h4>{{ task.title }}</h4>
      <router-link to="/tasks" class="btn btn-light btn-sm">Back</router-link>
    </div>
    <div class="card stat-card card-body">
      <p class="text-muted">{{ task.description }}</p>
      <div class="row mt-3">
        <div class="col-md-3"><strong>Assignee:</strong> {{ task.assignee?.name }}</div>
        <div class="col-md-3"><strong>Due:</strong> {{ task.due_date }}</div>
        <div class="col-md-3"><span class="badge bg-secondary">{{ task.priority }}</span></div>
        <div class="col-md-3"><span class="badge bg-primary">{{ task.status }}</span></div>
      </div>
      <form class="mt-4 d-flex gap-2 align-items-center" @submit.prevent="updateStatus">
        <select v-model="status" class="form-select form-select-sm" style="max-width:200px">
          <option value="pending">Pending</option>
          <option value="in_progress">In Progress</option>
          <option value="completed">Completed</option>
          <option value="cancelled">Cancelled</option>
        </select>
        <button type="submit" class="btn btn-sm btn-primary">Update Status</button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import api from '@/api/client'

const route = useRoute()
const task = ref(null)
const status = ref('pending')

onMounted(async () => {
  const { data } = await api.get(`/tasks/${route.params.id}`)
  task.value = data
  status.value = data.status
})

async function updateStatus() {
  const { data } = await api.patch(`/tasks/${task.value.id}/status`, { status: status.value })
  task.value = data
}
</script>
