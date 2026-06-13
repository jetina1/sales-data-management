<template>
  <div>
    <h4 class="mb-4">Submit Field Record</h4>
    <div class="card stat-card">
      <div class="card-body">
        <form @submit.prevent="submit" class="row g-3">
          <div class="col-md-6"><label class="form-label">Full Name</label><input v-model="form.full_name" class="form-control" required /></div>
          <div class="col-md-6"><label class="form-label">Phone</label><input v-model="form.phone_number" class="form-control" required /></div>
          <div class="col-md-4">
            <label class="form-label">Gender</label>
            <select v-model="form.gender" class="form-select" required>
              <option value="male">Male</option>
              <option value="female">Female</option>
              <option value="other">Other</option>
            </select>
          </div>
          <div class="col-md-4"><label class="form-label">Category</label><input v-model="form.category" class="form-control" required /></div>
          <div class="col-12"><label class="form-label">Address</label><textarea v-model="form.address" class="form-control" rows="2" required /></div>
          <div class="col-md-4">
            <label class="form-label">Region</label>
            <select v-model="form.region_id" class="form-select" required @change="onRegionChange">
              <option value="">Select</option>
              <option v-for="r in regions" :key="r.id" :value="r.id">{{ r.name }}</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Zone</label>
            <select v-model="form.zone_id" class="form-select" required @change="onZoneChange">
              <option value="">Select</option>
              <option v-for="z in zones" :key="z.id" :value="z.id">{{ z.name }}</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">District</label>
            <select v-model="form.district_id" class="form-select" required>
              <option value="">Select</option>
              <option v-for="d in districts" :key="d.id" :value="d.id">{{ d.name }}</option>
            </select>
          </div>
          <div class="col-12">
            <button type="submit" class="btn btn-primary" :disabled="saving">Submit</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '@/api/client'
import { useGeography } from '@/composables/useGeography'

const router = useRouter()
const saving = ref(false)
const { regions, zones, districts, loadRegions, loadZones, loadDistricts } = useGeography()

const form = ref({
  full_name: '', phone_number: '', gender: 'male', address: '', category: 'General',
  region_id: '', zone_id: '', district_id: '',
})

onMounted(loadRegions)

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
  try {
    await api.post('/records', form.value)
    router.push('/records')
  } finally {
    saving.value = false
  }
}
</script>
