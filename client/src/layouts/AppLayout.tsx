import { Link, Outlet, useNavigate } from 'react-router-dom'
import { useAuth } from '@/hooks/useAuth'

export default function AppLayout() {
  const { user, logout } = useAuth()
  const navigate = useNavigate()

  const handleLogout = async () => {
    await logout()
    navigate('/login')
  }

  return (
    <div className="min-h-screen bg-gray-50">
      <header className="bg-cbe-purple text-white shadow">
        <div className="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">
          <Link to="/merchants/register" className="font-bold text-lg">
            Arcane
          </Link>
          <nav className="flex items-center gap-4 text-sm">
            <Link to="/merchants/register" className="hover:underline">
              Register
            </Link>
            <Link to="/merchants" className="hover:underline">
              Applications
            </Link>
            <span className="text-purple-200">{user?.name}</span>
            <button type="button" onClick={handleLogout} className="text-purple-200 hover:text-white">
              Logout
            </button>
          </nav>
        </div>
      </header>
      <main className="max-w-5xl mx-auto px-4 py-8">
        <Outlet />
      </main>
    </div>
  )
}
