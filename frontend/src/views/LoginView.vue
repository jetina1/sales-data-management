<template>
  <div class="min-vh-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #1e3a5f, #2563eb)">
    <div class="card shadow-lg border-0" style="width: 400px; border-radius: 1rem">
      <div class="card-body p-4">
        <div class="text-center mb-4">
          <i class="bi bi-geo-alt-fill text-primary fs-1"></i>
          <h4 class="mt-2">Arcane</h4>
          <p class="text-muted small">Merchant Registration System</p>
        </div>
        <div v-if="error" class="alert alert-danger py-2">{{ error }}</div>
        <div v-if="sessionExpired" class="alert alert-warning py-2">
          Your session expired. Please sign in again.
        </div>
        <form @submit.prevent="submit">
          <div class="mb-3">
            <label class="form-label">Username or phone</label>
            <input v-model="login" type="text" class="form-control" required autofocus placeholder="Username or phone number" />
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input v-model="password" type="password" class="form-control" required />
          </div>
          <button type="submit" class="btn btn-primary w-100" :disabled="loading">
            {{ loading ? 'Signing in...' : 'Sign In' }}
          </button>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const route = useRoute()
const router = useRouter()
const sessionExpired = computed(() => route.query.reason === 'session_expired')
const login = ref('')
const password = ref('')
const error = ref('')
const loading = ref(false)

async function submit() {
  error.value = ''
  loading.value = true
  try {
    await auth.login(login.value, password.value)
    const redirect = typeof route.query.redirect === 'string' ? route.query.redirect : null
    if (redirect && redirect.startsWith('/') && !redirect.startsWith('//')) {
      router.replace(redirect)
    } else if (auth.isDataEntry) {
      router.replace({ name: 'entry-queue' })
    } else if (auth.isCollector) {
      router.replace({ name: 'entry-queue.submit' })
    } else {
      router.replace({ name: 'dashboard' })
    }
  } catch (e) {
    if (!e.response) {
      error.value = 'Cannot reach the API. Start Laravel: php artisan serve (port 8000) and Vue: cd frontend && npm run dev (port 5173). Use http://localhost:5173/login'
    } else if (e.response.status === 422) {
      error.value = e.response.data?.errors?.login?.[0] || 'Invalid username, phone, or password.'
    } else {
      error.value = e.response.data?.message || `Login failed (${e.response.status})`
    }
  } finally {
    loading.value = false
  }
}
</script>
