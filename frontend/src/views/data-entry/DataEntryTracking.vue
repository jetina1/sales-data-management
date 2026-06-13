<template>
  <div>
    <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
      <div>
        <h4 class="mb-1">Document workflow tracking</h4>
        <p class="text-muted small mb-0">
          Track documents collected by field staff and entered by data entry officers.
        </p>
      </div>
      <button class="btn btn-outline-primary btn-sm" :disabled="loading" @click="load">
        <i class="bi bi-arrow-clockwise me-1"></i> Refresh
      </button>
    </div>

    <div v-if="error" class="alert alert-danger">{{ error }}</div>
    <div v-if="loading" class="text-center py-5 text-muted">Loading…</div>

    <template v-else-if="tracking">
      <div class="row g-3 mb-4">
        <div v-for="card in summaryCards" :key="card.label" class="col-6 col-md-4 col-xl">
          <div class="card stat-card h-100">
            <div class="card-body py-3">
              <div class="text-muted small">{{ card.label }}</div>
              <div class="fs-4 fw-bold" :class="card.class">{{ card.value }}</div>
            </div>
          </div>
        </div>
      </div>

      <div v-if="tracking.invalid_items?.length" class="card stat-card mb-4 border-danger border-opacity-25">
        <div class="card-header bg-white">
          <strong class="text-danger"><i class="bi bi-exclamation-octagon me-1"></i> Invalid forms</strong>
        </div>
        <div class="table-responsive">
          <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
              <tr>
                <th>Registration</th>
                <th>Organization</th>
                <th>Sales rep</th>
                <th>Marked by</th>
                <th>Reason</th>
                <th>Notified</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in tracking.invalid_items" :key="item.id">
                <td class="font-monospace small">{{ item.sales_registration?.reference_code || item.reference_code }}</td>
                <td>{{ item.sales_registration?.organization_name || item.title }}</td>
                <td class="small">{{ item.sales_registration?.sales_rep?.name || '—' }}</td>
                <td class="small">{{ item.invalidated_by?.name || '—' }}</td>
                <td class="small">{{ item.invalid_reason }}</td>
                <td class="small">
                  <span v-if="item.sales_notified_at" class="text-success">Yes</span>
                  <span v-else class="badge bg-danger">Pending</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="row g-4">
        <div class="col-lg-6">
          <div class="card stat-card h-100">
            <div class="card-header bg-white">
              <strong><i class="bi bi-person-badge me-2"></i>Data collectors</strong>
            </div>
            <div class="card-body p-0">
              <div v-if="!tracking.collectors?.length" class="p-4 text-muted text-center">No active collectors.</div>
              <div v-else class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                  <thead class="table-light">
                    <tr>
                      <th>ID</th>
                      <th>Name</th>
                      <th class="text-end">Collected</th>
                      <th class="text-end">Awaiting</th>
                      <th class="text-end">In progress</th>
                      <th class="text-end">Entered</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="c in tracking.collectors" :key="c.id">
                      <td class="font-monospace small">{{ c.id }}</td>
                      <td>
                        <div class="fw-semibold">{{ c.name }}</div>
                        <div class="small text-muted">{{ c.email }}</div>
                      </td>
                      <td class="text-end">{{ c.collected }}</td>
                      <td class="text-end">{{ c.awaiting_entry }}</td>
                      <td class="text-end">{{ c.in_progress }}</td>
                      <td class="text-end text-success fw-semibold">{{ c.entered }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="card stat-card h-100">
            <div class="card-header bg-white">
              <strong><i class="bi bi-keyboard me-2"></i>Data entry officers</strong>
            </div>
            <div class="card-body p-0">
              <div v-if="!tracking.officers?.length" class="p-4 text-muted text-center">No active data entry officers.</div>
              <div v-else class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                  <thead class="table-light">
                    <tr>
                      <th>ID</th>
                      <th>Name</th>
                      <th class="text-end">Assigned</th>
                      <th class="text-end">To do</th>
                      <th class="text-end">In progress</th>
                      <th class="text-end">Entered</th>
                      <th class="text-end">Today</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="o in tracking.officers" :key="o.id">
                      <td class="font-monospace small">{{ o.id }}</td>
                      <td>
                        <div class="fw-semibold">{{ o.name }}</div>
                        <div class="small text-muted">{{ o.email }}</div>
                      </td>
                      <td class="text-end">{{ o.assigned }}</td>
                      <td class="text-end">{{ o.todo }}</td>
                      <td class="text-end">{{ o.in_progress }}</td>
                      <td class="text-end text-success fw-semibold">{{ o.entered }}</td>
                      <td class="text-end text-primary">{{ o.entered_today }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </template>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import api from '@/api/client'

const loading = ref(true)
const error = ref('')
const tracking = ref(null)

const summaryCards = computed(() => {
  const s = tracking.value?.summary
  if (!s) return []
  return [
    { label: 'Collector submissions', value: s.collector_submissions ?? s.total_collected, class: '' },
    { label: 'Awaiting assignment', value: s.awaiting_assignment, class: 'text-warning' },
    { label: 'In progress', value: s.in_progress, class: 'text-info' },
    { label: 'Entered (all)', value: s.entered, class: 'text-success' },
    { label: 'Entered today', value: s.entered_today, class: 'text-primary' },
    { label: 'Invalid forms', value: s.invalid ?? 0, class: 'text-danger' },
    { label: 'Awaiting notify', value: s.invalid_awaiting_notify ?? 0, class: 'text-danger' },
    { label: 'Sales notified', value: s.invalid_notified ?? 0, class: 'text-secondary' },
  ]
})

onMounted(load)

async function load() {
  loading.value = true
  error.value = ''
  try {
    const { data } = await api.get('/entry-queue/tracking')
    tracking.value = data
  } catch (e) {
    error.value = e.response?.data?.message || 'Failed to load tracking data.'
  } finally {
    loading.value = false
  }
}
</script>
