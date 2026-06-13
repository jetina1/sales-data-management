<template>
  <div>
    <div class="mb-4">
      <h4 class="mb-1">Submit collected document</h4>
      <p class="text-muted small mb-0">
        Upload documents you collected in the field. Only you can see submissions tied to your collector ID.
      </p>
    </div>

    <div v-if="auth.user" class="alert alert-light border mb-3 py-2 small">
      <strong>Your collector ID:</strong>
      <span class="font-monospace text-primary">{{ auth.user.id }}</span>
      — admin uses this to distribute your documents to a specific data entry officer.
    </div>

    <div v-if="success" class="alert alert-success">{{ success }}</div>
    <div v-if="error" class="alert alert-danger">{{ error }}</div>

    <div class="row g-4">
      <div class="col-lg-5">
        <div class="card stat-card">
          <div class="card-body">
            <form @submit.prevent="submit">
              <div class="mb-3">
                <label class="form-label">Title *</label>
                <input v-model="form.title" class="form-control" required placeholder="e.g. Merchant TIN certificate" />
              </div>
              <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea v-model="form.description" class="form-control" rows="2" placeholder="Optional notes"></textarea>
              </div>
              <div class="mb-3">
                <label class="form-label">Document file *</label>
                <input type="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" required @change="onFile" />
              </div>
              <button type="submit" class="btn btn-primary w-100" :disabled="saving">
                {{ saving ? 'Uploading…' : 'Submit document' }}
              </button>
            </form>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="row g-3 mb-3">
          <div v-for="card in statCards" :key="card.label" class="col-6 col-md-3">
            <div class="card stat-card h-100">
              <div class="card-body py-3 text-center">
                <div class="text-muted small">{{ card.label }}</div>
                <div class="fs-4 fw-bold" :class="card.class">{{ card.value }}</div>
              </div>
            </div>
          </div>
        </div>

        <div class="card stat-card">
          <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <strong>My submissions</strong>
            <button class="btn btn-sm btn-outline-secondary" :disabled="loading" @click="loadSubmissions">
              <i class="bi bi-arrow-clockwise"></i>
            </button>
          </div>
          <div class="card-body p-0">
            <div v-if="loading" class="p-4 text-center text-muted">Loading…</div>
            <div v-else-if="!submissions.length" class="p-4 text-center text-muted">No documents submitted yet.</div>
            <div v-else class="table-responsive">
              <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                  <tr>
                    <th>Reference</th>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Assigned to</th>
                    <th>Submitted</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="item in submissions" :key="item.id">
                    <td class="font-monospace small">{{ item.reference_code }}</td>
                    <td>{{ item.title }}</td>
                    <td><span class="badge" :class="statusBadge(item.status)">{{ item.status_label }}</span></td>
                    <td class="small">{{ item.assignee?.name || '—' }}</td>
                    <td class="small text-muted">{{ formatDate(item.created_at) }}</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import api from '@/api/client'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()

const form = ref({ title: '', description: '' })
const file = ref(null)
const saving = ref(false)
const loading = ref(true)
const error = ref('')
const success = ref('')
const submissions = ref([])
const stats = ref({ todo: 0, doing: 0, submitted: 0, unassigned: 0 })

const statCards = computed(() => [
  { label: 'Awaiting entry', value: stats.value.todo, class: 'text-secondary' },
  { label: 'In progress', value: stats.value.doing, class: 'text-warning' },
  { label: 'Entered', value: stats.value.submitted, class: 'text-success' },
  { label: 'Unassigned', value: stats.value.unassigned, class: 'text-info' },
])

onMounted(async () => {
  await Promise.all([loadSubmissions(), loadStats()])
})

async function loadStats() {
  try {
    const { data } = await api.get('/entry-queue/stats')
    stats.value = data
  } catch {
    /* ignore */
  }
}

async function loadSubmissions() {
  loading.value = true
  try {
    const { data } = await api.get('/entry-queue')
    submissions.value = data.data ?? data
  } catch (e) {
    error.value = e.response?.data?.message || 'Failed to load submissions.'
  } finally {
    loading.value = false
  }
}

function onFile(e) {
  file.value = e.target.files?.[0] || null
}

async function submit() {
  if (!file.value) {
    error.value = 'Please select a file.'
    return
  }
  saving.value = true
  error.value = ''
  success.value = ''
  try {
    const fd = new FormData()
    fd.append('title', form.value.title)
    if (form.value.description) fd.append('description', form.value.description)
    fd.append('file', file.value)
    const { data } = await api.post('/entry-queue', fd)
    const item = data.data ?? data
    success.value = `Document ${item.reference_code} submitted. Admin will assign it for data entry.`
    form.value = { title: '', description: '' }
    file.value = null
    await Promise.all([loadSubmissions(), loadStats()])
  } catch (e) {
    error.value = e.response?.data?.message
      || Object.values(e.response?.data?.errors || {}).flat().join(' ')
      || 'Upload failed.'
  } finally {
    saving.value = false
  }
}

function statusBadge(status) {
  return { todo: 'bg-secondary', doing: 'bg-warning text-dark', submitted: 'bg-success' }[status] || 'bg-secondary'
}

function formatDate(iso) {
  if (!iso) return '—'
  return new Date(iso).toLocaleString()
}
</script>
