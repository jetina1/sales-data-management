<template>
  <div>
    <h4 class="mb-4">{{ isEdit ? 'Edit' : 'Add' }} Employee</h4>
    <div class="card stat-card">
      <div class="card-body">
        <form @submit.prevent="submit" class="row g-3">
          <div class="col-md-6"><label class="form-label">Name</label><input v-model="form.name" class="form-control" required /></div>
          <div class="col-md-6"><label class="form-label">Email</label><input v-model="form.email" type="email" class="form-control" required /></div>
          <div class="col-md-6"><label class="form-label">Phone</label><input v-model="form.phone" class="form-control" /></div>
          <div class="col-md-6"><label class="form-label">Password</label><input v-model="form.password" type="password" class="form-control" :required="!isEdit" /></div>
          <div class="col-md-4">
            <label class="form-label">Role</label>
            <select v-model="form.role" class="form-select" required>
              <option value="admin">Administrator</option>
              <option value="supervisor">Supervisor</option>
              <option value="field_collector">Field Collector</option>
              <option value="data_entry_officer">Data Entry Officer</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Status</label>
            <select v-model="form.employee_status" class="form-select">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Region</label>
            <select v-model="form.region_id" class="form-select" @change="onRegionChange">
              <option value="">—</option>
              <option v-for="r in regions" :key="r.id" :value="r.id">{{ r.name }}</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Zone</label>
            <select v-model="form.zone_id" class="form-select" @change="onZoneChange">
              <option value="">—</option>
              <option v-for="z in zones" :key="z.id" :value="z.id">{{ z.name }}</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">District</label>
            <select v-model="form.district_id" class="form-select">
              <option value="">—</option>
              <option v-for="d in districts" :key="d.id" :value="d.id">{{ d.name }}</option>
            </select>
          </div>
          <div class="col-12">
            <button type="submit" class="btn btn-primary" :disabled="saving">{{ saving ? 'Saving...' : 'Save' }}</button>
            <router-link to="/employees" class="btn btn-light ms-2">Cancel</router-link>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import api from '@/api/client'
import { useGeography } from '@/composables/useGeography'

const route = useRoute()
const router = useRouter()
const isEdit = computed(() => !!route.params.id)
const saving = ref(false)
const { regions, zones, districts, loadRegions, loadZones, loadDistricts } = useGeography()

const form = ref({
  name: '', email: '', phone: '', password: '', password_confirmation: '',
  role: 'field_collector', employee_status: 'active',
  region_id: '', zone_id: '', district_id: '',
})

onMounted(async () => {
  await loadRegions()
  if (isEdit.value) {
    const { data } = await api.get(`/employees/${route.params.id}`)
    const e = data.employee ?? data
    Object.assign(form.value, {
      name: e.name, email: e.email, phone: e.phone || '',
      role: e.role, employee_status: e.employee_status,
      region_id: e.region_id || '', zone_id: e.zone_id || '', district_id: e.district_id || '',
    })
    if (e.region_id) await loadZones(e.region_id)
    if (e.zone_id) await loadDistricts(e.zone_id)
  }
})

async function onRegionChange() {
  form.value.zone_id = ''
  form.value.district_id = ''
  await loadZones(form.value.region_id)
}

async function onZoneChange() {
  form.value.district_id = ''
  await loadDistricts(form.value.zone_id)
}

async function submit() {
  saving.value = true
  const payload = { ...form.value, password_confirmation: form.value.password }
  try {
    if (isEdit.value) {
      await api.put(`/employees/${route.params.id}`, payload)
    } else {
      await api.post('/employees', payload)
    }
    router.push('/employees')
  } finally {
    saving.value = false
  }
}
</script>
