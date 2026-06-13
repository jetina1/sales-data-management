import axios from 'axios'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || '/api',
  headers: {
    Accept: 'application/json',
  },
})

let sessionExpiredDispatched = false

export function resetSessionExpiredFlag() {
  sessionExpiredDispatched = false
}

api.interceptors.request.use((config) => {
  const token = localStorage.getItem('token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  if (config.data instanceof FormData) {
    delete config.headers['Content-Type']
  }
  return config
})

api.interceptors.response.use(
  (response) => response,
  (error) => {
    const status = error.response?.status
    const url = error.config?.url ?? ''

    const isAuthProbe = url.includes('/user') || url.endsWith('/login')
    const message = error.response?.data?.message ?? ''

    if (
      status === 401
      && !url.includes('/login')
      && !sessionExpiredDispatched
      && (isAuthProbe || message === 'Unauthenticated.')
    ) {
      sessionExpiredDispatched = true
      window.dispatchEvent(new CustomEvent('auth:session-expired'))
    }

    return Promise.reject(error)
  }
)

export default api
