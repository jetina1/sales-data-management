<template>
  <router-view />
</template>

<script setup>
import { onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const router = useRouter()

let handlingSessionExpired = false

function onSessionExpired() {
  if (handlingSessionExpired || router.currentRoute.value.name === 'login') {
    return
  }
  handlingSessionExpired = true
  auth.clearSession()
  router.replace({ name: 'login', query: { reason: 'session_expired' } }).finally(() => {
    handlingSessionExpired = false
  })
}

onMounted(() => {
  window.addEventListener('auth:session-expired', onSessionExpired)
})

onUnmounted(() => {
  window.removeEventListener('auth:session-expired', onSessionExpired)
})
</script>
