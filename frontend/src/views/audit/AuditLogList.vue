<template>
  <div>
    <h4 class="mb-4">Audit Logs</h4>
    <div class="card stat-card">
      <div class="table-responsive">
        <table class="table table-hover table-sm mb-0">
          <thead class="table-light">
            <tr><th>User</th><th>Action</th><th>Description</th><th>IP</th><th>Date</th></tr>
          </thead>
          <tbody>
            <tr v-for="log in items" :key="log.id">
              <td>{{ log.user?.name || 'System' }}</td>
              <td><span class="badge bg-secondary">{{ log.action }}</span></td>
              <td>{{ log.description || '-' }}</td>
              <td>{{ log.ip_address }}</td>
              <td>{{ formatDate(log.created_at) }}</td>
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
import PaginationBar from '@/components/PaginationBar.vue'

const items = ref([])
const meta = ref(null)
const links = ref({})

onMounted(() => load(1))

async function load(page = 1) {
  const { data } = await api.get('/audit-logs', { params: { page } })
  items.value = data.data
  meta.value = data.meta
  links.value = data.links
}

function formatDate(d) { return d ? new Date(d).toLocaleString() : '' }
</script>
