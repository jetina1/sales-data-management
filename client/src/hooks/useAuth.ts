import { useCallback, useEffect, useState } from 'react'
import api from '@/api/client'

export interface AuthUser {
  id: number
  name: string
  email: string
  role: string
}

export function useAuth() {
  const [user, setUser] = useState<AuthUser | null>(null)
  const [loading, setLoading] = useState(true)

  const fetchUser = useCallback(async () => {
    const token = localStorage.getItem('auth_token')
    if (!token) {
      setLoading(false)
      return
    }
    try {
      const { data } = await api.get('/user')
      const u = data.data ?? data
      setUser({ id: u.id, name: u.name, email: u.email, role: u.role })
    } catch {
      localStorage.removeItem('auth_token')
      setUser(null)
    } finally {
      setLoading(false)
    }
  }, [])

  useEffect(() => {
    fetchUser()
  }, [fetchUser])

  const login = async (email: string, password: string) => {
    const { data } = await api.post('/login', { email, password })
    localStorage.setItem('auth_token', data.token)
    const u = data.user?.data ?? data.user
    setUser({ id: u.id, name: u.name, email: u.email, role: u.role })
    return u
  }

  const logout = async () => {
    try {
      await api.post('/logout')
    } finally {
      localStorage.removeItem('auth_token')
      setUser(null)
    }
  }

  const isCollector = user?.role === 'field_collector'

  return { user, loading, login, logout, isCollector, isAuthenticated: !!user }
}
