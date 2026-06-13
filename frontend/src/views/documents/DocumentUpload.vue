<template>
  <div>
    <h4 class="mb-4">Upload Document</h4>
    <AlertMessage :message="error" type="danger" @close="error = ''" />
    <div class="card stat-card card-body">
      <form @submit.prevent="submit" class="row g-3">
        <div class="col-md-6"><label class="form-label">Title</label><input v-model="form.title" class="form-control" required /></div>
        <div class="col-md-6"><label class="form-label">File</label><input type="file" class="form-control" required @change="onFile" accept=".pdf,.doc,.docx,.xlsx,.jpg,.jpeg,.png" /></div>
        <div class="col-12"><label class="form-label">Description</label><textarea v-model="form.description" class="form-control" rows="2" /></div>
        <div class="col-md-4">
          <label class="form-label">Region</label>
          <select v-model="form.region_id" class="form-select" @change="onRegionChange">
            <option value="">None</option>
            <option v-for="r in regions" :key="r.id" :value="r.id">{{ r.name }}</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">District</label>
          <select v-model="form.district_id" class="form-select">
            <option value="">None</option>
            <option v-for="d in districts" :key="d.id" :value="d.id">{{ d.name }}</option>
          </select>
        </div>
        <div class="col-12">
          <button type="submit" class="btn btn-primary" :disabled="saving">{{ saving ? 'Uploading...' : 'Upload' }}</button>
          <router-link to="/documents" class="btn btn-light ms-2">Cancel</router-link>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '@/api/client'
import { useGeography } from '@/composables/useGeography'
import AlertMessage from '@/components/AlertMessage.vue'

const router = useRouter()
const saving = ref(false)
const error = ref('')
const file = ref(null)
const { regions, districts, loadRegions, loadZones, loadDistricts } = useGeography()
const form = ref({ title: '', description: '', region_id: '', district_id: '' })

onMounted(loadRegions)

function onFile(e) {
  file.value = e.target.files[0]
}

async function onRegionChange() {
  form.value.district_id = ''
  if (!form.value.region_id) return
  const { data: zones } = await api.get(`/geography/regions/${form.value.region_id}/zones`)
  if (zones[0]) await loadDistricts(zones[0].id)
}

async function submit() {
  saving.value = true
  error.value = ''
  const fd = new FormData()
  fd.append('title', form.value.title)
  fd.append('file', file.value)
  if (form.value.description) fd.append('description', form.value.description)
  if (form.value.region_id) fd.append('region_id', form.value.region_id)
  if (form.value.district_id) fd.append('district_id', form.value.district_id)
  try {
    await api.post('/documents', fd, { headers: { 'Content-Type': 'multipart/form-data' } })
    router.push('/documents')
  } catch (e) {
    error.value = e.response?.data?.message || 'Upload failed'
  } finally {
    saving.value = false
  }
}
</script>
