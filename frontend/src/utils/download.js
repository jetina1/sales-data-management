import api from '@/api/client'

export async function downloadFile(url, filename) {
  const { data } = await api.get(url, { responseType: 'blob' })
  const blob = new Blob([data])
  const link = document.createElement('a')
  link.href = URL.createObjectURL(blob)
  link.download = filename
  link.click()
  URL.revokeObjectURL(link.href)
}

export function exportReport(format, params = {}) {
  const qs = new URLSearchParams(params).toString()
  const base = import.meta.env.VITE_API_URL || '/api'
  const token = localStorage.getItem('token')
  const url = `${base}/reports/export/${format}?${qs}`
  fetch(url, { headers: { Authorization: `Bearer ${token}`, Accept: 'application/json' } })
    .then((r) => r.blob())
    .then((blob) => {
      const ext = { excel: 'xlsx', csv: 'csv', pdf: 'pdf' }[format]
      const link = document.createElement('a')
      link.href = URL.createObjectURL(blob)
      link.download = `field-records-${new Date().toISOString().slice(0, 10)}.${ext}`
      link.click()
    })
}
