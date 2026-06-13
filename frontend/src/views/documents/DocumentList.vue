<template>
  <div>
    <div class="d-flex justify-content-between mb-4">
      <h4>Documents</h4>
      <router-link to="/documents/upload" class="btn btn-primary btn-sm">Upload</router-link>
    </div>
    <div class="card stat-card mb-3">
      <div class="card-body py-2">
        <form class="row g-2" @submit.prevent="load(1)">
          <div class="col-md-4"><input v-model="filters.search" class="form-control form-control-sm" placeholder="Search..." /></div>
          <div class="col-md-2"><button class="btn btn-sm btn-secondary w-100">Filter</button></div>
        </form>
      </div>
    </div>
    <div class="card stat-card">
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead class="table-light"><tr><th>Title</th><th>Region</th><th>District</th><th>Size</th><th></th></tr></thead>
          <tbody>
            <tr v-for="d in items" :key="d.id">
              <td>{{ d.title }}</td>
              <td>{{ d.region?.name || '-' }}</td>
              <td>{{ d.district?.name || '-' }}</td>
              <td>{{ formatSize(d.file_size) }}</td>
              <td>
                <button class="btn btn-sm btn-outline-success me-1" @click="download(d)">Download</button>
                <button class="btn btn-sm btn-outline-danger" @click="remove(d)">Delete</button>
              </td>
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
import { downloadFile } from '@/utils/download'
import PaginationBar from '@/components/PaginationBar.vue'

const items = ref([])
const meta = ref(null)
const links = ref({})
const filters = ref({ search: '' })

onMounted(() => load(1))

async function load(page = 1) {
  const { data } = await api.get('/documents', { params: { ...filters.value, page } })
  items.value = data.data
  meta.value = data.meta
  links.value = data.links
}

function formatSize(bytes) {
  return bytes ? `${(bytes / 1024).toFixed(1)} KB` : '-'
}

async function download(doc) {
  await downloadFile(`/documents/${doc.id}/download`, doc.file_name)
}

async function remove(doc) {
  if (!confirm('Delete this document?')) return
  await api.delete(`/documents/${doc.id}`)
  load(meta.value?.current_page || 1)
}
</script>
