<template>
  <div>
    <div class="d-flex justify-content-between mb-4">
      <h4>Notifications</h4>
      <button class="btn btn-sm btn-outline-secondary" @click="markAll">Mark all read</button>
    </div>
    <div class="card stat-card">
      <div class="list-group list-group-flush">
        <button
          v-for="n in items"
          :key="n.id"
          type="button"
          class="list-group-item list-group-item-action text-start"
          :class="{ 'fw-bold': !n.read_at }"
          @click="open(n)"
        >
          {{ n.data?.message || 'Notification' }}
          <small class="d-block text-muted">{{ formatDate(n.created_at) }}</small>
        </button>
        <div v-if="!items.length" class="list-group-item text-muted">No notifications</div>
      </div>
      <div class="card-footer">
        <PaginationBar :meta="meta" :links="links" @page="load" />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '@/api/client'
import PaginationBar from '@/components/PaginationBar.vue'

const router = useRouter()
const items = ref([])
const meta = ref(null)
const links = ref({})

onMounted(() => load(1))

async function load(page = 1) {
  const { data } = await api.get('/notifications', { params: { page } })
  items.value = data.data
  meta.value = data.meta
  links.value = data.links
}

async function open(n) {
  const { data } = await api.post(`/notifications/${n.id}/read`)
  if (data.url) {
    try {
      const path = new URL(data.url, window.location.origin).pathname
      router.push(path)
    } catch {
      router.push(data.url)
    }
  } else {
    load(meta.value?.current_page || 1)
  }
}

async function markAll() {
  await api.post('/notifications/read-all')
  load(1)
}

function formatDate(d) { return d ? new Date(d).toLocaleString() : '' }
</script>
