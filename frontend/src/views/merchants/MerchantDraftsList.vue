<template>
  <div>
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h4 class="mb-0">My Drafts</h4>
        <p class="text-muted small mb-0">Incomplete or returned applications — continue and submit when ready</p>
      </div>
      <router-link to="/merchants/register" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> New Registration
      </router-link>
    </div>

    <div class="card stat-card">
      <div class="card-body p-0">
        <div v-if="loading" class="p-4 text-muted">Loading drafts…</div>
        <div v-else-if="!drafts.length" class="p-5 text-center text-muted">
          <i class="bi bi-file-earmark-text display-4 d-block mb-3 opacity-50"></i>
          <p>No drafts yet. Start a registration and use <strong>Save as Draft</strong> anytime.</p>
          <router-link to="/merchants/register" class="btn btn-primary">Start Registration</router-link>
        </div>
        <table v-else class="table table-hover mb-0 align-middle">
          <thead>
            <tr>
              <th>Application ID</th>
              <th>Trade Name</th>
              <th>MSISDN</th>
              <th>Status</th>
              <th>Last Updated</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="d in drafts" :key="d.id">
              <td class="font-monospace small">{{ d.application_id }}</td>
              <td>{{ d.registered_trade_name }}</td>
              <td>{{ d.msisdn !== '—' ? d.msisdn : '—' }}</td>
              <td>
                <span class="badge" :class="statusBadge(d.status)">{{ d.status_label || d.status }}</span>
              </td>
              <td class="text-muted small">{{ formatDate(d.updated_at) }}</td>
              <td class="text-end">
                <router-link :to="`/merchants/${d.id}/edit`" class="btn btn-sm btn-outline-primary me-1">
                  Continue
                </router-link>
                <button type="button" class="btn btn-sm btn-outline-danger" @click="removeDraft(d)">
                  Delete
                </button>
              </td>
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

const drafts = ref([])
const loading = ref(true)

onMounted(loadDrafts)

async function loadDrafts() {
  loading.value = true
  try {
    const { data } = await api.get('/merchants/drafts')
    drafts.value = data.data ?? data
  } catch (e) {
    drafts.value = []
    if (e.response?.status !== 401) {
      console.error('Failed to load drafts', e)
    }
  } finally {
    loading.value = false
  }
}

async function removeDraft(draft) {
  if (!confirm(`Delete draft "${draft.registered_trade_name}"?`)) return
  try {
    await api.delete(`/merchants/${draft.id}`)
    drafts.value = drafts.value.filter((d) => d.id !== draft.id)
  } catch (e) {
    alert(e.response?.data?.message || 'Could not delete this draft.')
  }
}

function statusBadge(status) {
  return {
    draft: 'bg-secondary',
    rejected: 'bg-danger',
  }[status] || 'bg-secondary'
}

function formatDate(d) {
  return d ? new Date(d).toLocaleString() : ''
}
</script>
