<template>
  <div>
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="mb-0">Arcane Merchant Applications</h4>
      <div class="d-flex gap-2">
        <router-link to="/merchants/drafts" class="btn btn-outline-secondary">My Drafts</router-link>
        <router-link to="/merchants/register" class="btn btn-primary">
          <i class="bi bi-plus-lg me-1"></i> Register Merchant
        </router-link>
      </div>
    </div>
    <div class="card stat-card">
      <div class="card-body p-0">
        <div v-if="loading" class="p-4 text-muted">Loading…</div>
        <div v-else-if="!merchants.length" class="p-5 text-center text-muted">
          <p>No merchant applications yet.</p>
          <router-link to="/merchants/register" class="btn btn-primary">Register First Merchant</router-link>
        </div>
        <table v-else class="table table-hover mb-0">
          <thead>
            <tr>
              <th>Application ID</th>
              <th>Trade Name</th>
              <th>MSISDN</th>
              <th>Status</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="m in merchants" :key="m.id">
              <td class="font-monospace small">{{ m.application_id }}</td>
              <td>{{ m.registered_trade_name }}</td>
              <td>{{ m.msisdn }}</td>
              <td><span class="badge" :class="statusBadge(m.status)">{{ m.status_label || m.status }}</span></td>
              <td class="text-muted small">{{ formatDate(m.created_at) }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '@/api/client'

const merchants = ref([])
const loading = ref(true)

onMounted(async () => {
  try {
    const { data } = await api.get('/merchants')
    merchants.value = data.data ?? data
  } finally {
    loading.value = false
  }
})

function statusBadge(status) {
  const map = {
    draft: 'bg-secondary',
    submitted: 'bg-info',
    under_review: 'bg-warning text-dark',
    approved: 'bg-success',
    rejected: 'bg-danger',
    activated: 'bg-primary',
  }
  return map[status] || 'bg-secondary'
}

function formatDate(d) {
  return d ? new Date(d).toLocaleDateString() : ''
}
</script>
