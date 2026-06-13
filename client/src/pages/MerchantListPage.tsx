import { useEffect, useState } from 'react'
import { Link } from 'react-router-dom'
import api from '@/api/client'

interface MerchantRow {
  id: number
  application_id: string
  registered_trade_name: string
  status: string
  status_label: string
  msisdn: string
  created_at: string
}

export default function MerchantListPage() {
  const [merchants, setMerchants] = useState<MerchantRow[]>([])
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    api
      .get('/merchants')
      .then((r) => {
        const data = r.data.data ?? r.data
        setMerchants(Array.isArray(data) ? data : data.data ?? [])
      })
      .finally(() => setLoading(false))
  }, [])

  const statusColor: Record<string, string> = {
    draft: 'bg-gray-100 text-gray-700',
    submitted: 'bg-blue-100 text-blue-800',
    under_review: 'bg-yellow-100 text-yellow-800',
    approved: 'bg-green-100 text-green-800',
    rejected: 'bg-red-100 text-red-800',
    activated: 'bg-purple-100 text-purple-800',
  }

  return (
    <div>
      <div className="flex justify-between items-center mb-6">
        <h1 className="text-2xl font-bold text-cbe-dark">My Merchant Applications</h1>
        <Link to="/merchants/register" className="btn-primary">
          + New Registration
        </Link>
      </div>
      {loading ? (
        <p className="text-gray-500">Loading…</p>
      ) : merchants.length === 0 ? (
        <div className="section-card text-center py-12">
          <p className="text-gray-600">No applications yet.</p>
          <Link to="/merchants/register" className="btn-primary inline-block mt-4">
            Register First Merchant
          </Link>
        </div>
      ) : (
        <div className="section-card overflow-x-auto">
          <table className="w-full text-sm">
            <thead>
              <tr className="border-b text-left text-gray-500">
                <th className="pb-3 pr-4">Application ID</th>
                <th className="pb-3 pr-4">Trade Name</th>
                <th className="pb-3 pr-4">MSISDN</th>
                <th className="pb-3 pr-4">Status</th>
                <th className="pb-3">Date</th>
              </tr>
            </thead>
            <tbody>
              {merchants.map((m) => (
                <tr key={m.id} className="border-b border-gray-100 hover:bg-gray-50">
                  <td className="py-3 pr-4 font-mono text-xs">{m.application_id}</td>
                  <td className="py-3 pr-4">{m.registered_trade_name}</td>
                  <td className="py-3 pr-4">{m.msisdn}</td>
                  <td className="py-3 pr-4">
                    <span className={`px-2 py-0.5 rounded-full text-xs ${statusColor[m.status] ?? ''}`}>
                      {m.status_label ?? m.status}
                    </span>
                  </td>
                  <td className="py-3 text-gray-500">
                    {new Date(m.created_at).toLocaleDateString()}
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      )}
    </div>
  )
}
