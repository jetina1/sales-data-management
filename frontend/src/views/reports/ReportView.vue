<template>
  <div>
    <h4 class="mb-4">Export Reports</h4>
    <div class="card stat-card card-body">
      <form class="row g-3" @submit.prevent>
        <div class="col-md-3"><label class="form-label">Date From</label><input v-model="filters.date_from" type="date" class="form-control" /></div>
        <div class="col-md-3"><label class="form-label">Date To</label><input v-model="filters.date_to" type="date" class="form-control" /></div>
        <div class="col-md-3">
          <label class="form-label">Region</label>
          <select v-model="filters.region_id" class="form-select">
            <option value="">All</option>
            <option v-for="r in regions" :key="r.id" :value="r.id">{{ r.name }}</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Status</label>
          <select v-model="filters.status" class="form-select">
            <option value="">All</option>
            <option value="pending">Pending</option>
            <option value="under_review">Under Review</option>
            <option value="approved">Approved</option>
            <option value="rejected">Rejected</option>
          </select>
        </div>
        <div class="col-12 d-flex gap-2">
          <button type="button" class="btn btn-success" @click="doExport('excel')"><i class="bi bi-file-earmark-excel"></i> Excel</button>
          <button type="button" class="btn btn-info text-white" @click="doExport('csv')"><i class="bi bi-filetype-csv"></i> CSV</button>
          <button type="button" class="btn btn-danger" @click="doExport('pdf')"><i class="bi bi-file-earmark-pdf"></i> PDF</button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useGeography } from '@/composables/useGeography'
import { exportReport } from '@/utils/download'

const { regions, loadRegions } = useGeography()
const filters = ref({ date_from: '', date_to: '', region_id: '', status: '' })

onMounted(loadRegions)

function doExport(format) {
  const params = Object.fromEntries(
    Object.entries(filters.value).filter(([, v]) => v !== '' && v != null)
  )
  exportReport(format, params)
}
</script>
