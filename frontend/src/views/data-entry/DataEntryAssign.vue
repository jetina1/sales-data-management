<template>
  <div>
    <div class="mb-4">
      <h4 class="mb-1">Assign & distribute documents</h4>
      <p class="text-muted small mb-0">
        Distribute <strong>field collector submissions</strong> to one data entry officer per document. Each officer only sees documents assigned to their own ID.
      </p>
    </div>

    <div v-if="success" class="alert alert-success">{{ success }}</div>
    <div v-if="error" class="alert alert-danger">{{ error }}</div>

    <div class="row g-4 mb-4">
      <div class="col-lg-5">
        <div class="card stat-card">
          <div class="card-header bg-white"><strong>Admin direct upload (optional)</strong></div>
          <div class="card-body">
            <form @submit.prevent="submit">
              <div class="mb-3">
                <label class="form-label">Title *</label>
                <input v-model="form.title" class="form-control" required />
              </div>
              <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea v-model="form.description" class="form-control" rows="2"></textarea>
              </div>
              <div class="mb-3">
                <label class="form-label">Assign to data entry officer</label>
                <select v-model="form.assigned_to" class="form-select">
                  <option value="">Unassigned (distribute later)</option>
                  <option v-for="u in assignees" :key="u.id" :value="u.id">ID {{ u.id }} — {{ u.name }}</option>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label">Document file *</label>
                <input type="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" required @change="onFile" />
              </div>
              <button type="submit" class="btn btn-primary w-100" :disabled="saving">
                {{ saving ? 'Uploading…' : 'Add to queue' }}
              </button>
            </form>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="card stat-card">
          <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <strong>Collector submissions — pending ({{ pendingTotal }})</strong>
            <div class="d-flex gap-2">
              <button
                class="btn btn-sm btn-success"
                :disabled="distributing || !pendingTotal"
                @click="distributeAll"
              >
                <i class="bi bi-people me-1"></i>
                {{ distributing ? 'Distributing…' : 'Distribute all (one officer each)' }}
              </button>
              <button class="btn btn-sm btn-outline-secondary" :disabled="loadingPending" @click="loadPending">
                <i class="bi bi-arrow-clockwise"></i>
              </button>
            </div>
          </div>
          <div class="card-body p-0">
            <p class="small text-muted px-3 pt-3 mb-0">
              Only documents submitted by field collectors appear here. Each document is assigned to exactly one data entry officer — officers cannot see each other's queue.
            </p>
            <div v-if="loadingPending" class="p-4 text-center text-muted">Loading…</div>
            <div v-else-if="!pending.length" class="p-4 text-center text-muted">No documents waiting for assignment.</div>
            <div v-else class="table-responsive">
              <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                  <tr>
                    <th>Reference</th>
                    <th>Title</th>
                    <th>Collector ID</th>
                    <th>Collector</th>
                    <th>Officer ID</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="item in pending" :key="item.id">
                    <td class="font-monospace small">{{ item.reference_code }}</td>
                    <td>{{ item.title }}</td>
                    <td class="font-monospace small">{{ item.collector_id || item.collector?.id || '—' }}</td>
                    <td class="small">{{ item.collector?.name || item.creator?.name || '—' }}</td>
                    <td>
                      <select
                        v-model="rowAssign[item.id]"
                        class="form-select form-select-sm"
                        style="min-width: 160px"
                      >
                        <option value="">Officer ID…</option>
                        <option v-for="u in assignees" :key="u.id" :value="u.id">
                          ID {{ u.id }} — {{ u.name }}
                        </option>
                      </select>
                    </td>
                    <td>
                      <button
                        class="btn btn-sm btn-primary"
                        :disabled="!rowAssign[item.id] || assigning === item.id"
                        @click="assignOne(item)"
                      >
                        Assign
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="p-3">
              <PaginationBar :meta="pendingMeta" :links="pendingLinks" @page="loadPending" />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import api from '@/api/client'
import PaginationBar from '@/components/PaginationBar.vue'

const form = ref({ title: '', description: '', assigned_to: '' })
const file = ref(null)
const assignees = ref([])
const pending = ref([])
const pendingMeta = ref({ current_page: 1, last_page: 1, total: 0 })
const pendingLinks = ref({ prev: false, next: false })
const pendingTotal = ref(0)
const rowAssign = reactive({})
const saving = ref(false)
const distributing = ref(false)
const loadingPending = ref(true)
const assigning = ref(null)
const error = ref('')
const success = ref('')

onMounted(async () => {
  const { data } = await api.get('/entry-queue/assignees')
  assignees.value = data
  await loadPending()
})

function onFile(e) {
  file.value = e.target.files?.[0] || null
}

async function loadPending(page = 1) {
  loadingPending.value = true
  try {
    const { data } = await api.get('/entry-queue/pending', { params: { page } })
    pending.value = data.data ?? []
    pendingMeta.value = {
      current_page: data.current_page ?? 1,
      last_page: data.last_page ?? 1,
      total: data.total ?? 0,
    }
    pendingLinks.value = { prev: !!data.prev_page_url, next: !!data.next_page_url }
    pendingTotal.value = data.total ?? pending.value.length
  } catch (e) {
    error.value = e.response?.data?.message || 'Failed to load pending documents.'
  } finally {
    loadingPending.value = false
  }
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
    if (form.value.assigned_to) fd.append('assigned_to', form.value.assigned_to)
    fd.append('file', file.value)
    const { data } = await api.post('/entry-queue', fd)
    const item = data.data ?? data
    success.value = `Added ${item.reference_code} to the queue.`
    form.value = { title: '', description: '', assigned_to: '' }
    file.value = null
    await loadPending()
  } catch (e) {
    error.value = e.response?.data?.message
      || Object.values(e.response?.data?.errors || {}).flat().join(' ')
      || 'Upload failed.'
  } finally {
    saving.value = false
  }
}

async function distributeAll() {
  distributing.value = true
  error.value = ''
  success.value = ''
  try {
    const { data } = await api.post('/entry-queue/distribute')
    success.value = data.message
    await loadPending()
  } catch (e) {
    error.value = e.response?.data?.message || 'Distribution failed.'
  } finally {
    distributing.value = false
  }
}

async function assignOne(item) {
  const officerId = rowAssign[item.id]
  if (!officerId) return
  assigning.value = item.id
  error.value = ''
  try {
    await api.post(`/entry-queue/${item.id}/assign`, { assigned_to: officerId })
    success.value = `Assigned ${item.reference_code}.`
    delete rowAssign[item.id]
    await loadPending()
  } catch (e) {
    error.value = e.response?.data?.message || 'Assignment failed.'
  } finally {
    assigning.value = null
  }
}
</script>
