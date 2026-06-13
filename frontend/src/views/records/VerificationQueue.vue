<template>
  <div>
    <h4 class="mb-4">Verification Queue</h4>
    <div class="card stat-card">
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead class="table-light">
            <tr>
              <th>Name</th>
              <th>Phone</th>
              <th>Collector</th>
              <th>Reviewing</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="r in records" :key="r.id">
              <td>{{ r.full_name }}</td>
              <td>{{ r.phone_number }}</td>
              <td>{{ r.collector?.name }}</td>
              <td>
                <span v-if="r.reviewer" class="badge bg-warning text-dark">{{ r.reviewer.name }}</span>
                <span v-else class="text-muted small">Available</span>
              </td>
              <td>
                <router-link :to="`/records/${r.id}`" class="btn btn-sm btn-primary">Review</router-link>
              </td>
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

const records = ref([])

onMounted(async () => {
  const { data } = await api.get('/records/verification')
  records.value = data.data ?? data
})
</script>
