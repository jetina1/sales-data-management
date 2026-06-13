import { Navigate, Route, Routes } from 'react-router-dom'
import { useAuth } from '@/hooks/useAuth'
import AppLayout from '@/layouts/AppLayout'
import LoginPage from '@/pages/LoginPage'
import MerchantListPage from '@/pages/MerchantListPage'
import MerchantRegistrationPage from '@/pages/MerchantRegistrationPage'

function PrivateRoute({ children }: { children: React.ReactNode }) {
  const { isAuthenticated, loading } = useAuth()
  if (loading) return <div className="p-8 text-center text-gray-500">Loading…</div>
  if (!isAuthenticated) return <Navigate to="/login" replace />
  return <>{children}</>
}

export default function App() {
  return (
    <Routes>
      <Route path="/login" element={<LoginPage />} />
      <Route
        path="/"
        element={
          <PrivateRoute>
            <AppLayout />
          </PrivateRoute>
        }
      >
        <Route index element={<Navigate to="/merchants/register" replace />} />
        <Route path="merchants/register" element={<MerchantRegistrationPage />} />
        <Route path="merchants" element={<MerchantListPage />} />
      </Route>
    </Routes>
  )
}
