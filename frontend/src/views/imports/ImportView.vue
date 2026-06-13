<template>
  <div>
    <h4 class="mb-4">Bulk Import</h4>
    <AlertMessage :message="success" @close="success = ''" />
    <AlertMessage :message="error" type="danger" @close="error = ''" />
    <div class="row g-4">
      <div class="col-lg-6">
        <div class="card stat-card card-body">
          <form @submit.prevent="submit">
            <div class="mb-3">
              <label class="form-label">Excel / CSV File</label>
              <input type="file" class="form-control" required accept=".xlsx,.xls,.csv" @change="onFile" />
              <small class="text-muted">Columns: full_name, phone_number, gender, address, category</small>
            </div>
            <div class="mb-3">
              <label class="form-label">Region</label>
              <select v-model="form.region_id" class="form-select" required @change="onRegionChange">
                <option value="">Select</option>
                <option v-for="r in regions" :key="r.id" :value="r.id">{{ r.name }}</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Zone</label>
              <select v-model="form.zone_id" class="form-select" required @change="onZoneChange">
                <option value="">Select</option>
                <option v-for="z in zones" :key="z.id" :value="z.id">{{ z.name }}</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">District</label>
              <select v-model="form.district_id" class="form-select" required>
                <option value="">Select</option>
                <option v-for="d in districts" :key="d.id" :value="d.id">{{ d.name }}</option>
              </select>
            </div>
            <button type="submit" class="btn btn-primary" :disabled="loading">{{ loading ? 'Importing...' : 'Import' }}</button>
          </form>
        </div>
      </div>
      <div v-if="lastBatch" class="col-lg-6">
        <div class="card stat-card border-success">
          <div class="card-header bg-success text-white">Last Import Result</div>
          <div class="card-body">
            <p><strong>Success:</strong> {{ lastBatch.success_count }}</p>
            <p><strong>Failed:</strong> {{ lastBatch.failed_count }}</p>
            <p><strong>Duplicates:</strong> {{ lastBatch.duplicate_count }}</p>
            <div v-if="lastBatch.failed_rows?.length" class="table-responsive mt-2" style="max-height:240px">
              <table class="table table-sm">
                <thead><tr><th>Row</th><th>Errors</th></tr></thead>
                <tbody>
                  <tr v-for="row in lastBatch.failed_rows.slice(0, 15)" :key="row.row">
                    <td>{{ row.row }}</td>
                    <td>{{ row.errors?.join(', ') }}</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card stat-card mt-4">
      <div class="card-header bg-white"><strong>Import History</strong></div>
      <div class="table-responsive">
        <table class="table table-sm mb-0">
          <thead><tr><th>File</th><th>Success</th><th>Failed</th><th>Date</th></tr></thead>
          <tbody>
            <tr v-for="b in history" :key="b.id">
              <td>{{ b.file_name }}</td>
              <td>{{ b.success_count }}</td>
              <td>{{ b.failed_count }}</td>
              <td>{{ formatDate(b.created_at) }}</td>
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
import { useGeography } from '@/composables/useGeography'
import AlertMessage from '@/components/AlertMessage.vue'

const { regions, zones, districts, loadRegions, loadZones, loadDistricts } = useGeography()
const form = ref({ region_id: '', zone_id: '', district_id: '' })
const file = ref(null)
const loading = ref(false)
const success = ref('')
const error = ref('')
const lastBatch = ref(null)
const history = ref([])

onMounted(async () => {
  await loadRegions()
  const { data } = await api.get('/imports')
  history.value = data.data ?? data
})

function onFile(e) { file.value = e.target.files[0] }
async function onRegionChange() { form.value.zone_id = ''; form.value.district_id = ''; await loadZones(form.value.region_id) }
async function onZoneChange() { form.value.district_id = ''; await loadDistricts(form.value.zone_id) }

async function submit() {
  loading.value = true
  error.value = ''
  const fd = new FormData()
  fd.append('file', file.value)
  fd.append('region_id', form.value.region_id)
  fd.append('zone_id', form.value.zone_id)
  fd.append('district_id', form.value.district_id)
  try {
    const { data } = await api.post('/imports', fd, { headers: { 'Content-Type': 'multipart/form-data' } })
    success.value = data.message
    lastBatch.value = data.batch
    const { data: hist } = await api.get('/imports')
    history.value = hist.data ?? hist
  } catch (e) {
    error.value = e.response?.data?.message || 'Import failed'
  } finally {
    loading.value = false
  }
}

function formatDate(d) { return d ? new Date(d).toLocaleString() : '' }
</script>
