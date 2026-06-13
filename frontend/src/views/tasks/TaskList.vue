<template>
  <div>
    <div class="d-flex justify-content-between mb-4">
      <h4>Tasks</h4>
      <router-link v-if="auth.can(['admin','supervisor'])" to="/tasks/create" class="btn btn-primary btn-sm">New Task</router-link>
    </div>
    <div class="card stat-card">
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead class="table-light"><tr><th>Title</th><th>Assignee</th><th>Due</th><th>Priority</th><th>Status</th><th></th></tr></thead>
          <tbody>
            <tr v-for="t in items" :key="t.id">
              <td>{{ t.title }}</td>
              <td>{{ t.assignee?.name }}</td>
              <td>{{ t.due_date }}</td>
              <td><span class="badge bg-secondary">{{ t.priority }}</span></td>
              <td><span class="badge bg-primary">{{ t.status }}</span></td>
              <td><router-link :to="`/tasks/${t.id}`" class="btn btn-sm btn-outline-primary">View</router-link></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="card-footer">
        <PaginationBar :meta="meta" :links="links" @page="load" />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '@/api/client'
import { useAuthStore } from '@/stores/auth'
import PaginationBar from '@/components/PaginationBar.vue'

const auth = useAuthStore()
const items = ref([])
const meta = ref(null)
const links = ref({})

onMounted(() => load(1))

async function load(page = 1) {
  const { data } = await api.get('/tasks', { params: { page } })
  items.value = data.data
  meta.value = data.meta
  links.value = data.links
}
</script>
