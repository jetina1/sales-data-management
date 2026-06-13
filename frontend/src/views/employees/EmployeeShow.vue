<template>
  <div v-if="data">
    <h4 class="mb-4">{{ data.employee.name }}</h4>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card stat-card card-body">
          <p><strong>Email:</strong> {{ data.employee.email }}</p>
          <p><strong>Role:</strong> {{ data.employee.role_label }}</p>
          <p><strong>Region:</strong> {{ data.employee.region?.name || '-' }}</p>
        </div>
      </div>
      <div class="col-md-8">
        <div class="row g-2 mb-3">
          <div v-for="(val, key) in data.stats" :key="key" class="col-4 col-md-2">
            <div class="card stat-card text-center p-2">
              <small class="text-muted">{{ key.replace('_', ' ') }}</small>
              <div class="fw-bold">{{ val }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import api from '@/api/client'

const route = useRoute()
const data = ref(null)

onMounted(async () => {
  const { data: res } = await api.get(`/employees/${route.params.id}`)
  data.value = res
})
</script>
