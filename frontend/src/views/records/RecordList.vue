<template>
  <div>
    <div class="d-flex justify-content-between mb-4">
      <h4>Field Records</h4>
      <router-link to="/records/create" class="btn btn-primary btn-sm">New Record</router-link>
    </div>
    <div class="card stat-card mb-3">
      <div class="card-body py-2">
        <form class="row g-2 align-items-end" @submit.prevent="load(1)">
          <div class="col-md-3"><input v-model="filters.search" class="form-control form-control-sm" placeholder="Search" /></div>
          <div class="col-md-2">
            <select v-model="filters.status" class="form-select form-select-sm">
              <option value="">All status</option>
              <option value="pending">Pending</option>
              <option value="under_review">Under Review</option>
              <option value="approved">Approved</option>
              <option value="rejected">Rejected</option>
            </select>
          </div>
          <div class="col-md-2"><input v-model="filters.date_from" type="date" class="form-control form-control-sm" /></div>
          <div class="col-md-2"><input v-model="filters.date_to" type="date" class="form-control form-control-sm" /></div>
          <div class="col-md-1"><button class="btn btn-sm btn-secondary w-100">Go</button></div>
        </form>
      </div>
    </div>
    <div class="card stat-card">
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead class="table-light">
            <tr><th>Name</th><th>Phone</th><th>Region</th><th>Status</th><th>Date</th><th></th></tr>
          </thead>
          <tbody>
            <tr v-for="r in items" :key="r.id">
              <td>{{ r.full_name }}</td>
              <td>{{ r.phone_number }}</td>
              <td>{{ r.region?.name }}</td>
              <td><span class="badge bg-secondary">{{ r.status_label }}</span></td>
              <td>{{ formatDate(r.created_at) }}</td>
              <td><router-link :to="`/records/${r.id}`" class="btn btn-sm btn-outline-primary">View</router-link></td>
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
import PaginationBar from '@/components/PaginationBar.vue'

const items = ref([])
const meta = ref(null)
const links = ref({})
const filters = ref({ search: '', status: '', date_from: '', date_to: '' })

onMounted(() => load(1))

async function load(page = 1) {
  const params = { page, ...filters.value }
  Object.keys(params).forEach((k) => { if (!params[k]) delete params[k] })
  const { data } = await api.get('/records', { params })
  items.value = data.data
  meta.value = data.meta
  links.value = data.links
}

function formatDate(d) {
  return d ? new Date(d).toLocaleDateString() : ''
}
</script>
