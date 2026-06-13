<template>
  <div>
    <h4 class="mb-4">Merchant Review Queue</h4>
    <div class="card stat-card">
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead class="table-light">
            <tr>
              <th>Application ID</th>
              <th>Trade Name</th>
              <th>MSISDN</th>
              <th>Reviewing</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="m in merchants" :key="m.id">
              <td class="font-monospace small">{{ m.application_id }}</td>
              <td>{{ m.registered_trade_name }}</td>
              <td>{{ m.msisdn }}</td>
              <td>
                <span v-if="m.reviewer" class="badge bg-warning text-dark">{{ m.reviewer.name }}</span>
                <span v-else class="text-muted small">Available</span>
              </td>
              <td>
                <router-link :to="`/merchants/${m.id}/review`" class="btn btn-sm btn-primary">Review</router-link>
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

const merchants = ref([])

onMounted(async () => {
  const { data } = await api.get('/merchants/review-queue')
  merchants.value = data.data ?? data
})
</script>
