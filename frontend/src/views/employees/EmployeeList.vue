<template>
  <div>
    <div class="d-flex justify-content-between mb-4">
      <div>
        <h4 class="mb-1">Employees</h4>
        <p class="text-muted small mb-0">All staff — sales, data entry, supervisors, and admins.</p>
      </div>
      <router-link v-if="auth.isAdmin" to="/employees/create" class="btn btn-primary btn-sm">Add Employee</router-link>
    </div>
    <div class="card stat-card mb-3">
      <div class="card-body py-2">
        <form class="row g-2 align-items-end" @submit.prevent="load(1)">
          <div class="col-md-3">
            <label class="form-label small text-muted mb-1">Search</label>
            <input v-model="filters.search" class="form-control form-control-sm" placeholder="Name, username, phone..." />
          </div>
          <div class="col-md-2">
            <label class="form-label small text-muted mb-1">Parent org code</label>
            <input v-model="filters.parent_short_code" class="form-control form-control-sm" placeholder="e.g. 405900" />
          </div>
          <div class="col-md-2">
            <label class="form-label small text-muted mb-1">Role</label>
            <select v-model="filters.role" class="form-select form-select-sm">
              <option value="">All roles</option>
              <option value="admin">Administrator</option>
              <option value="supervisor">Supervisor</option>
              <option value="field_collector">Sales</option>
              <option value="data_entry_officer">Data Entry Officer</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label small text-muted mb-1">Status</label>
            <select v-model="filters.employee_status" class="form-select form-select-sm">
              <option value="">All status</option>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label small text-muted mb-1">Region</label>
            <select v-model="filters.region_id" class="form-select form-select-sm" @change="onRegionChange">
              <option value="">All regions</option>
              <option v-for="r in regions" :key="r.id" :value="r.id">{{ r.name }}</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label small text-muted mb-1">Zone</label>
            <select v-model="filters.zone_id" class="form-select form-select-sm" @change="onZoneChange">
              <option value="">All zones</option>
              <option v-for="z in zones" :key="z.id" :value="z.id">{{ z.name }}</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label small text-muted mb-1">Area</label>
            <select v-model="filters.district_id" class="form-select form-select-sm">
              <option value="">All areas</option>
              <option v-for="d in districts" :key="d.id" :value="d.id">{{ d.name }}</option>
            </select>
          </div>
          <div class="col-md-1">
            <button type="submit" class="btn btn-sm btn-secondary w-100">Filter</button>
          </div>
          <div class="col-md-1">
            <button type="button" class="btn btn-sm btn-outline-secondary w-100" @click="clearFilters">Clear</button>
          </div>
        </form>
      </div>
    </div>
    <div class="card stat-card">
      <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
          <thead class="table-light">
            <tr>
              <th>Name</th>
              <th>Username</th>
              <th>Phone</th>
              <th>Role</th>
              <th>Region / Area</th>
              <th>Parent org codes</th>
              <th>Status</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="!items.length">
              <td colspan="8" class="text-center text-muted py-4">No employees found</td>
            </tr>
            <tr v-for="e in items" :key="e.id">
              <td>
                <div class="fw-semibold">{{ e.name }}</div>
                <div class="text-muted small">{{ e.email }}</div>
              </td>
              <td class="font-monospace small">{{ e.username || '—' }}</td>
              <td class="small">{{ e.phone || '—' }}</td>
              <td><span class="badge bg-info">{{ e.role_label }}</span></td>
              <td class="small">
                {{ e.region?.name || '—' }}
                <span v-if="e.district?.name" class="text-muted">/ {{ e.district.name }}</span>
              </td>
              <td class="small font-monospace">
                <template v-if="e.parent_short_codes?.length">
                  {{ e.parent_short_codes.slice(0, 3).join(', ') }}
                  <span v-if="e.parent_short_codes.length > 3" class="text-muted">+{{ e.parent_short_codes.length - 3 }}</span>
                </template>
                <template v-else>—</template>
              </td>
              <td><span class="badge" :class="e.employee_status === 'active' ? 'bg-success' : 'bg-secondary'">{{ e.employee_status }}</span></td>
              <td><router-link :to="`/employees/${e.id}`" class="btn btn-sm btn-outline-primary">View</router-link></td>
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
import { useAuthStore } from '@/stores/auth'
import { useGeography } from '@/composables/useGeography'
import PaginationBar from '@/components/PaginationBar.vue'

const auth = useAuthStore()
const items = ref([])
const meta = ref(null)
const links = ref({})
const filters = ref({
  search: '',
  parent_short_code: '',
  role: '',
  employee_status: '',
  region_id: '',
  zone_id: '',
  district_id: '',
})

const { regions, zones, districts, loadRegions, loadZones, loadDistricts } = useGeography()

onMounted(async () => {
  await loadRegions()
  await load(1)
})

async function onRegionChange() {
  filters.value.zone_id = ''
  filters.value.district_id = ''
  await loadZones(filters.value.region_id)
}

async function onZoneChange() {
  filters.value.district_id = ''
  await loadDistricts(filters.value.zone_id)
}

async function clearFilters() {
  filters.value = {
    search: '',
    parent_short_code: '',
    role: '',
    employee_status: '',
    region_id: '',
    zone_id: '',
    district_id: '',
  }
  zones.value = []
  districts.value = []
  await load(1)
}

async function load(page = 1) {
  const params = { page, ...filters.value }
  Object.keys(params).forEach((k) => { if (!params[k]) delete params[k] })
  const { data } = await api.get('/employees', { params })
  items.value = data.data
  meta.value = data.meta
  links.value = data.links
}
</script>
