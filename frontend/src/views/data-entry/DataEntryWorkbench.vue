<template>
  <div>
    <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
      <div>
        <h4 class="mb-1">Data Entry Workbench</h4>
        <p class="text-muted small mb-0">
          All assigned agents in the list table. Open the form, copy fields into CBE, then update status.
        </p>
      </div>
      <button class="btn btn-outline-primary btn-sm" :disabled="loading" @click="loadBoard">
        <i class="bi bi-arrow-clockwise me-1"></i> Refresh
      </button>
    </div>

    <div v-if="auth.user" class="alert alert-light border mb-3 py-2 small">
      <strong>Your data entry officer ID:</strong>
      <span class="font-monospace text-primary">{{ auth.user.id }}</span>
      — you cannot view or work on documents assigned to other officers.
    </div>

    <div
      v-if="shortCodeQuota"
      class="alert py-2 mb-3"
      :class="shortCodeQuota.low_quota ? 'alert-warning' : 'alert-light border'"
    >
      <i v-if="shortCodeQuota.low_quota" class="bi bi-exclamation-triangle-fill me-2"></i>
      <strong>{{ shortCodeQuota.low_quota ? 'CBE short code quota warning:' : 'CBE short code quota:' }}</strong>
      {{ shortCodeQuota.available }} of {{ shortCodeQuota.total }} available
      (range {{ shortCodeQuota.range_label }})
      <span v-if="shortCodeQuota.low_quota" class="ms-2 fw-semibold">
        Fewer than {{ shortCodeQuota.threshold }} codes left — request a new quota from CBE.
      </span>
    </div>

    <div v-if="submitWarning" class="alert alert-warning">{{ submitWarning }}</div>
    <div v-if="error" class="alert alert-danger">{{ error }}</div>

    <div class="row g-3 mb-4">
      <div v-for="card in statCards" :key="card.label" class="col-6 col-md">
        <div class="card stat-card h-100">
          <div class="card-body py-3">
            <div class="text-muted small">{{ card.label }}</div>
            <div class="fs-4 fw-bold" :class="card.class">{{ card.value }}</div>
          </div>
        </div>
      </div>
    </div>

    <div v-if="loading" class="text-center py-5 text-muted">Loading queue…</div>

    <template v-else>
      <div class="card stat-card mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
          <strong>Agents list</strong>
          <span class="badge bg-primary">{{ allItems.length }}</span>
        </div>
        <div class="table-responsive">
          <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
              <tr>
                <th>Queue ref</th>
                <th>Registration</th>
                <th>Name</th>
                <th>Type</th>
                <th>Short code</th>
                <th>Status</th>
                <th>Submitted</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-if="!allItems.length">
                <td colspan="8" class="text-center text-muted py-5">No agents assigned to you yet.</td>
              </tr>
              <tr v-for="item in allItems" :key="'row-' + item.id">
                <td class="font-monospace small">{{ item.reference_code }}</td>
                <td class="font-monospace small text-muted">
                  {{ item.sales_registration?.reference_code || '—' }}
                </td>
                <td>
                  <template v-if="item.sales_registration">
                    {{ item.sales_registration.agent_name || item.sales_registration.organization_name }}
                    <div class="small text-muted">{{ item.sales_registration.organization_name }}</div>
                  </template>
                  <template v-else>{{ item.title }}</template>
                </td>
                <td>
                  <span v-if="item.sales_registration" class="badge bg-info">
                    {{ item.sales_registration.type_label }}
                  </span>
                  <span v-else class="text-muted">—</span>
                </td>
                <td class="font-monospace small">{{ itemShortCode(item) }}</td>
                <td><span class="badge" :class="statusBadge(item.status)">{{ item.status_label }}</span></td>
                <td class="small text-muted">{{ formatDate(item.submitted_at) }}</td>
                <td class="text-end">
                  <div class="d-flex flex-wrap gap-1 justify-content-end">
                    <button class="btn btn-sm btn-outline-primary" @click="openFormModal(item)">View form</button>
                    <button
                      v-if="canAct && item.status === 'todo'"
                      class="btn btn-sm btn-primary"
                      :disabled="acting === item.id"
                      @click="moveStatus(item, 'doing')"
                    >
                      Start
                    </button>
                    <button
                      v-if="canAct && item.status === 'doing'"
                      class="btn btn-sm btn-success"
                      :disabled="acting === item.id"
                      @click="openSubmitModal(item)"
                    >
                      Submitted
                    </button>
                    <button
                      v-if="canAct && item.status === 'doing'"
                      class="btn btn-sm btn-outline-danger"
                      :disabled="acting === item.id"
                      @click="openInvalidModal(item)"
                    >
                      Invalid
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <h6 class="text-muted mb-2">Workflow board <span class="fw-normal">(drag between columns)</span></h6>

      <div class="row g-3 entry-board">
      <div v-for="col in columns" :key="col.key" class="col-lg-4">
        <div class="card stat-card h-100">
          <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <strong>{{ col.label }}</strong>
            <span class="badge bg-secondary">{{ col.items.length }}</span>
          </div>
          <div
            class="card-body entry-column"
            @dragover.prevent
            @drop="onDrop($event, col.key)"
          >
            <div v-if="!col.items.length" class="text-muted small text-center py-4">
              Drop agents here
            </div>
            <div
              v-for="item in col.items"
              :key="item.id"
              class="entry-card card mb-2"
              draggable="true"
              @dragstart="onDragStart($event, item)"
            >
              <div class="card-body py-2 px-3">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                  <span class="font-monospace small text-primary">{{ item.reference_code }}</span>
                  <span class="badge" :class="statusBadge(item.status)">{{ item.status_label }}</span>
                </div>
                <div class="fw-semibold small mb-1">{{ item.title }}</div>
                <div v-if="item.sales_registration" class="small mb-1">
                  <div class="fw-semibold">
                    {{ item.sales_registration.agent_name || item.sales_registration.organization_name }}
                  </div>
                  <div v-if="item.sales_registration.agent_code" class="text-muted">
                    Agent code: {{ item.sales_registration.agent_code }}
                  </div>
                  <div class="text-muted">
                    {{ item.sales_registration.type_label }} — {{ item.sales_registration.organization_name }}
                  </div>
                </div>
                <div v-if="item.merchant" class="text-muted small mb-2">
                  {{ item.merchant.application_id }} — {{ item.merchant.registered_trade_name }}
                </div>
                <div v-if="item.assignee" class="text-muted small mb-2">
                  <i class="bi bi-person me-1"></i>{{ item.assignee.name }}
                </div>
                <div v-if="item.external_reference" class="small text-success mb-2">
                  Short code: {{ item.external_reference }}
                </div>
                <div class="d-flex flex-wrap gap-1">
                  <button
                    class="btn btn-sm btn-outline-primary"
                    @click="openFormModal(item)"
                  >
                    <i class="bi bi-ui-checks me-1"></i> View form
                  </button>
                  <button
                    v-if="canAct && item.status === 'todo'"
                    class="btn btn-sm btn-primary"
                    :disabled="acting === item.id"
                    @click="moveStatus(item, 'doing')"
                  >
                    Start
                  </button>
                  <button
                    v-if="canAct && item.status === 'doing'"
                    class="btn btn-sm btn-success"
                    :disabled="acting === item.id"
                    @click="openSubmitModal(item)"
                  >
                    Submitted
                  </button>
                    <button
                      v-if="canAct && item.status === 'doing'"
                      class="btn btn-sm btn-outline-danger"
                      :disabled="acting === item.id"
                      @click="openInvalidModal(item)"
                    >
                      Invalid
                    </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    </template>

  </div>

  <div v-if="formItem" class="modal show d-block" tabindex="-1" style="background: rgba(0,0,0,.4)">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <div>
            <h5 class="modal-title mb-0">Registration form</h5>
            <p class="text-muted small mb-0 font-monospace">{{ formItem.reference_code }}</p>
          </div>
          <button type="button" class="btn-close" @click="closeFormModal"></button>
        </div>
        <div class="modal-body">
          <div v-if="formLoading" class="text-center py-4 text-muted">Loading form…</div>
          <div v-else>
            <p class="text-muted small">Read-only — click a field to select, or use the copy button.</p>
            <div class="row g-2">
              <div v-for="field in formFields" :key="field.label" class="col-md-6">
                <CopyField :label="field.label" :value="field.value" />
              </div>
            </div>

            <div v-if="formDocuments.length" class="mt-4">
              <h6 class="text-primary border-bottom pb-2 mb-3">Document preview</h6>
              <div class="row g-3">
                <div v-for="doc in formDocuments" :key="doc.file_name + doc.label" class="col-md-6">
                  <div class="border rounded p-2 bg-light h-100">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                      <div class="fw-semibold small">{{ doc.label }}</div>
                      <a :href="doc.preview_url" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary py-0 px-2">
                        <i class="bi bi-arrows-fullscreen"></i>
                      </a>
                    </div>
                    <a v-if="doc.is_image" :href="doc.preview_url" target="_blank" rel="noopener" class="d-block">
                      <img :src="doc.preview_url" :alt="doc.label" class="img-fluid rounded w-100" style="max-height:280px; object-fit:contain; background:#fff;">
                    </a>
                    <iframe v-else-if="doc.is_pdf" :src="doc.preview_url" :title="doc.label" class="w-100 rounded border bg-white" style="height:280px;"></iframe>
                    <div v-else class="text-muted small py-4 text-center">Preview not available for this file type.</div>
                    <div class="text-muted small mt-2">{{ doc.file_name }}</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-outline-primary btn-sm" :disabled="!formFields.length" @click="copyAllFields">
            <i class="bi bi-clipboard-plus me-1"></i> Copy all fields
          </button>
          <button class="btn btn-secondary" @click="closeFormModal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <div v-if="submitItem" class="modal show d-block" tabindex="-1" style="background: rgba(0,0,0,.4)">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Mark as submitted</h5>
          <button type="button" class="btn-close" @click="submitItem = null"></button>
        </div>
        <div class="modal-body">
          <p class="small text-muted">{{ submitItem.title }}</p>
          <div v-if="shortCodeQuota?.low_quota" class="alert alert-warning py-2 small mb-3">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>
            Only {{ shortCodeQuota.available }} short codes left. Request a new quota from CBE if needed.
          </div>
          <div class="mb-3">
            <label class="form-label">Operator ID *</label>
            <input
              v-model="submitForm.external_reference"
              class="form-control"
              :class="{ 'is-invalid': submitFieldError }"
              required
              placeholder="e.g. 405900"
            />
            <div v-if="submitFieldError" class="invalid-feedback d-block">{{ submitFieldError }}</div>
            <div class="form-text">
              Enter the unique operator ID assigned on the CBE form
              <span v-if="shortCodeQuota">(range {{ shortCodeQuota.range_label }})</span>.
            </div>
          </div>
          <div class="mb-0">
            <label class="form-label">Notes</label>
            <textarea v-model="submitForm.notes" class="form-control" rows="2"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" @click="submitItem = null">Cancel</button>
          <button class="btn btn-success" :disabled="acting" @click="confirmSubmit">Confirm submitted</button>
        </div>
      </div>
    </div>
  </div>

  <div v-if="invalidItem" class="modal show d-block" tabindex="-1" style="background: rgba(0,0,0,.4)">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Mark as invalid</h5>
          <button type="button" class="btn-close" @click="invalidItem = null"></button>
        </div>
        <div class="modal-body">
          <p class="small text-muted">{{ invalidItem.title }}</p>
          <label class="form-label">Reason *</label>
          <textarea v-model="invalidReason" class="form-control" rows="4" required
                    placeholder="Explain what is wrong"></textarea>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" @click="invalidItem = null">Cancel</button>
          <button class="btn btn-danger" :disabled="acting" @click="confirmInvalid">Mark invalid</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import api from '@/api/client'
import { useAuthStore } from '@/stores/auth'
import CopyField from '@/components/CopyField.vue'

const auth = useAuthStore()

const loading = ref(true)
const error = ref('')
const acting = ref(null)
const stats = ref({ todo: 0, doing: 0, submitted: 0, submitted_today: 0, submitted_this_week: 0 })
const board = ref({ todo: [], doing: [], submitted: [] })
const draggedItem = ref(null)
const submitItem = ref(null)
const submitForm = ref({ external_reference: '', notes: '' })
const formItem = ref(null)
const formFields = ref([])
const formDocuments = ref([])
const formLoading = ref(false)
const submitFieldError = ref('')
const submitWarning = ref('')
const shortCodeQuota = ref(null)
const invalidItem = ref(null)
const invalidReason = ref('')
const canAct = computed(() => auth.isDataEntry)

const statCards = computed(() => [
  { label: 'To Do', value: stats.value.todo, class: 'text-secondary' },
  { label: 'In Progress', value: stats.value.doing, class: 'text-warning' },
  { label: 'Submitted (all)', value: stats.value.submitted, class: 'text-success' },
  { label: 'Submitted today', value: stats.value.submitted_today, class: 'text-primary' },
  { label: 'This week', value: stats.value.submitted_this_week, class: 'text-info' },
])

const columns = computed(() => [
  { key: 'todo', label: 'To Do', items: board.value.todo },
  { key: 'doing', label: 'In Progress', items: board.value.doing },
  { key: 'submitted', label: 'Submitted', items: board.value.submitted },
])

const allItems = computed(() =>
  [...board.value.todo, ...board.value.doing, ...board.value.submitted].sort(
    (a, b) => new Date(b.created_at) - new Date(a.created_at),
  ),
)

onMounted(loadBoard)

async function loadBoard() {
  loading.value = true
  error.value = ''
  try {
    const { data } = await api.get('/entry-queue/board')
    const cols = data.columns || {}
    board.value = {
      todo: cols.todo?.data ?? cols.todo ?? [],
      doing: cols.doing?.data ?? cols.doing ?? [],
      submitted: cols.submitted?.data ?? cols.submitted ?? [],
    }
    stats.value = data.stats || stats.value
    shortCodeQuota.value = data.short_code_quota || null
  } catch (e) {
    error.value = e.response?.data?.message || 'Failed to load workbench.'
  } finally {
    loading.value = false
  }
}

function onDragStart(e, item) {
  if (!canAct.value) return
  draggedItem.value = item
  e.dataTransfer.effectAllowed = 'move'
}

async function onDrop(e, targetStatus) {
  e.preventDefault()
  if (!canAct.value) return
  const item = draggedItem.value
  draggedItem.value = null
  if (!item || item.status === targetStatus) return

  const allowed = {
    todo: ['doing'],
    doing: ['submitted', 'todo'],
    submitted: [],
  }
  if (!allowed[item.status]?.includes(targetStatus)) {
    error.value = `Cannot move from ${item.status_label} to ${targetStatus}.`
    return
  }

  if (targetStatus === 'submitted') {
    openSubmitModal(item)
    return
  }

  await moveStatus(item, targetStatus)
}

async function moveStatus(item, status) {
  acting.value = item.id
  error.value = ''
  try {
    await api.post(`/entry-queue/${item.id}/status`, { status })
    await loadBoard()
  } catch (e) {
    error.value = e.response?.data?.message || 'Could not update status.'
  } finally {
    acting.value = null
  }
}

function openInvalidModal(item) {
  invalidItem.value = item
  invalidReason.value = ''
}

async function confirmInvalid() {
  if (!invalidReason.value.trim()) {
    error.value = 'A reason is required when marking invalid.'
    return
  }
  acting.value = invalidItem.value.id
  error.value = ''
  try {
    await api.post(`/entry-queue/${invalidItem.value.id}/status`, {
      status: 'invalid',
      invalid_reason: invalidReason.value.trim(),
    })
    invalidItem.value = null
    await loadBoard()
  } catch (e) {
    error.value = e.response?.data?.message || 'Could not mark as invalid.'
  } finally {
    acting.value = null
  }
}

function registrationShortCode(item) {
  const reg = item.sales_registration
  if (!reg) return ''
  return reg.type === 'agent' ? (reg.parent_short_code || '') : (reg.agent_code || '')
}

function openSubmitModal(item) {
  submitItem.value = item
  submitFieldError.value = ''
  submitWarning.value = ''
  submitForm.value = {
    external_reference: item.external_reference || '',
    notes: item.notes || '',
  }
}

async function openFormModal(item) {
  formItem.value = item
  formFields.value = []
  formDocuments.value = []
  formLoading.value = true
  try {
    const { data } = await api.get(`/entry-queue/${item.id}/form`)
    formFields.value = data.fields ?? []
    formDocuments.value = data.documents ?? []
  } catch (e) {
    error.value = e.response?.data?.message || 'Could not load form.'
    formItem.value = null
  } finally {
    formLoading.value = false
  }
}

function closeFormModal() {
  formItem.value = null
  formFields.value = []
  formDocuments.value = []
}

async function copyAllFields() {
  const lines = formFields.value
    .filter((f) => f.value)
    .map((f) => `${f.label}: ${f.value}`)
  if (!lines.length) return
  try {
    await navigator.clipboard.writeText(lines.join('\n'))
  } catch {
    /* ignore */
  }
}

async function confirmSubmit() {
  if (!submitForm.value.external_reference?.trim()) {
    submitFieldError.value = 'Operator ID is required when marking submitted.'
    return
  }
  acting.value = submitItem.value.id
  submitFieldError.value = ''
  submitWarning.value = ''
  error.value = ''
  try {
    const { data } = await api.post(`/entry-queue/${submitItem.value.id}/status`, {
      status: 'submitted',
      external_reference: submitForm.value.external_reference.trim(),
      notes: submitForm.value.notes,
    })
    if (data.warning) {
      submitWarning.value = data.warning
    }
    submitItem.value = null
    await loadBoard()
  } catch (e) {
    submitFieldError.value = e.response?.data?.errors?.external_reference?.[0]
      || e.response?.data?.message
      || 'Could not mark as submitted.'
  } finally {
    acting.value = null
  }
}

function statusBadge(status) {
  return { todo: 'bg-secondary', doing: 'bg-warning text-dark', submitted: 'bg-success' }[status] || 'bg-secondary'
}

function itemShortCode(item) {
  if (item.external_reference) return item.external_reference
  const reg = item.sales_registration
  if (!reg) return '—'
  return reg.cbe_short_code
    || (reg.type === 'agent' ? reg.parent_short_code : reg.agent_code)
    || '—'
}

function formatDate(value) {
  if (!value) return '—'
  return new Date(value).toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' })
}
</script>

<style scoped>
.entry-column {
  min-height: 280px;
  max-height: 65vh;
  overflow-y: auto;
}

.entry-card {
  cursor: grab;
  border: 1px solid #e5e7eb;
  box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}

.entry-card:active {
  cursor: grabbing;
}
</style>
