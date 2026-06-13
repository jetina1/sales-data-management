<template>
  <div>
    <h4 class="mb-4">Global Search</h4>
    <form class="mb-4" @submit.prevent="search">
      <div class="input-group input-group-lg">
        <input v-model="q" class="form-control" placeholder="Search records, employees..." autofocus />
        <button class="btn btn-primary">Search</button>
      </div>
    </form>
    <div v-if="searched" class="card stat-card">
      <div class="card-header bg-white"><strong>Records ({{ results.records.length }})</strong></div>
      <div class="list-group list-group-flush">
        <router-link
          v-for="r in results.records"
          :key="r.id"
          :to="`/records/${r.id}`"
          class="list-group-item list-group-item-action"
        >
          <span class="badge bg-primary me-2">Record</span>
          {{ r.full_name }} — {{ r.phone_number }}
          <small class="text-muted ms-2">{{ r.region?.name }}</small>
        </router-link>
        <div v-if="!results.records.length" class="list-group-item text-muted">No records</div>
      </div>
      <div v-if="results.employees.length" class="card-header bg-white border-top"><strong>Employees</strong></div>
      <div class="list-group list-group-flush">
        <router-link
          v-for="e in results.employees"
          :key="e.id"
          :to="`/employees/${e.id}`"
          class="list-group-item list-group-item-action"
        >
          <span class="badge bg-info me-2">Employee</span>
          {{ e.name }} — {{ e.email }}
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRoute } from 'vue-router'
import api from '@/api/client'

const route = useRoute()
const q = ref(route.query.q || '')
const searched = ref(false)
const results = ref({ records: [], employees: [] })

if (q.value.length >= 2) search()

async function search() {
  if (q.value.length < 2) return
  const { data } = await api.get('/search', { params: { q: q.value } })
  results.value = data
  searched.value = true
}
</script>
