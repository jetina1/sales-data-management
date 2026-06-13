import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api, { resetSessionExpiredFlag } from '@/api/client'

export const useAuthStore = defineStore('auth', () => {
  const user = ref(JSON.parse(localStorage.getItem('user') || 'null'))
  const token = ref(localStorage.getItem('token') || null)
  const sessionChecked = ref(false)

  const isAuthenticated = computed(() => !!token.value)
  const isAdmin = computed(() => user.value?.role === 'admin')
  const isSupervisor = computed(() => user.value?.role === 'supervisor')
  const isCollector = computed(() => user.value?.role === 'field_collector')
  const isDataEntry = computed(() => user.value?.role === 'data_entry_officer')

  function setSession(newToken, newUser) {
    token.value = newToken
    user.value = newUser
    sessionChecked.value = true
    localStorage.setItem('token', newToken)
    localStorage.setItem('user', JSON.stringify(newUser))
    resetSessionExpiredFlag()
  }

  function clearSession() {
    token.value = null
    user.value = null
    sessionChecked.value = false
    localStorage.removeItem('token')
    localStorage.removeItem('user')
  }

  async function login(login, password) {
    const { data } = await api.post('/login', { login, password })
    const resolvedUser = data.user?.data ?? data.user
    if (!data.token || !resolvedUser) {
      throw new Error('Invalid login response from server')
    }
    setSession(data.token, resolvedUser)
    return data
  }

  async function logout() {
    try {
      await api.post('/logout')
    } finally {
      clearSession()
    }
  }

  async function fetchUser() {
    const { data } = await api.get('/user')
    user.value = data.data ?? data
    localStorage.setItem('user', JSON.stringify(user.value))
    sessionChecked.value = true
    return user.value
  }

  async function ensureSession() {
    if (!token.value) {
      sessionChecked.value = true
      return false
    }
    if (sessionChecked.value) {
      return true
    }
    try {
      await fetchUser()
      return true
    } catch (e) {
      if (e.response?.status === 401) {
        clearSession()
      }
      return false
    }
  }

  function can(roles) {
    if (!user.value) return false
    return roles.includes(user.value.role)
  }

  return {
    user,
    token,
    sessionChecked,
    isAuthenticated,
    isAdmin,
    isSupervisor,
    isCollector,
    isDataEntry,
    login,
    logout,
    fetchUser,
    ensureSession,
    can,
    clearSession,
  }
})
