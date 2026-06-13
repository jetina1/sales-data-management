import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const routes = [
  {
    path: '/login',
    name: 'login',
    component: () => import('@/views/LoginView.vue'),
    meta: { guest: true },
  },
  {
    path: '/',
    component: () => import('@/layouts/AppLayout.vue'),
    meta: { requiresAuth: true },
    children: [
      { path: '', redirect: '/dashboard' },
      { path: 'dashboard', name: 'dashboard', component: () => import('@/views/DashboardView.vue') },
      { path: 'search', name: 'search', component: () => import('@/views/SearchView.vue') },
      { path: 'employees', name: 'employees', component: () => import('@/views/employees/EmployeeList.vue'), meta: { roles: ['admin', 'supervisor'] } },
      { path: 'employees/create', name: 'employees.create', component: () => import('@/views/employees/EmployeeForm.vue'), meta: { roles: ['admin'] } },
      { path: 'employees/:id', name: 'employees.show', component: () => import('@/views/employees/EmployeeShow.vue'), meta: { roles: ['admin', 'supervisor'] } },
      { path: 'employees/:id/edit', name: 'employees.edit', component: () => import('@/views/employees/EmployeeForm.vue'), meta: { roles: ['admin'] } },
      { path: 'records', name: 'records', component: () => import('@/views/records/RecordList.vue') },
      { path: 'records/create', name: 'records.create', component: () => import('@/views/records/RecordForm.vue') },
      { path: 'merchants/register', name: 'merchants.register', component: () => import('@/views/merchants/MerchantRegistrationForm.vue'), meta: { roles: ['admin', 'supervisor', 'field_collector'] } },
      { path: 'merchants/drafts', name: 'merchants.drafts', component: () => import('@/views/merchants/MerchantDraftsList.vue'), meta: { roles: ['admin', 'supervisor', 'field_collector'] } },
      { path: 'merchants/review', name: 'merchants.review', component: () => import('@/views/merchants/MerchantReviewQueue.vue'), meta: { roles: ['admin', 'supervisor', 'data_entry_officer'] } },
      { path: 'merchants/:id/review', name: 'merchants.review.show', component: () => import('@/views/merchants/MerchantReviewShow.vue'), meta: { roles: ['admin', 'supervisor', 'data_entry_officer'] } },
      { path: 'merchants/:id/edit', name: 'merchants.edit', component: () => import('@/views/merchants/MerchantRegistrationForm.vue'), meta: { roles: ['admin', 'supervisor', 'field_collector'] } },
      { path: 'merchants', name: 'merchants', component: () => import('@/views/merchants/MerchantList.vue') },
      { path: 'entry-queue', name: 'entry-queue', component: () => import('@/views/data-entry/DataEntryWorkbench.vue'), meta: { roles: ['admin', 'supervisor', 'data_entry_officer'] } },
      { path: 'entry-queue/submit', name: 'entry-queue.submit', component: () => import('@/views/data-entry/CollectorDocumentSubmit.vue'), meta: { roles: ['admin', 'supervisor', 'field_collector'] } },
      { path: 'entry-queue/assign', name: 'entry-queue.assign', component: () => import('@/views/data-entry/DataEntryAssign.vue'), meta: { roles: ['admin', 'supervisor'] } },
      { path: 'entry-queue/tracking', name: 'entry-queue.tracking', component: () => import('@/views/data-entry/DataEntryTracking.vue'), meta: { roles: ['admin', 'supervisor'] } },
      { path: 'records/verification', name: 'records.verification', component: () => import('@/views/records/VerificationQueue.vue'), meta: { roles: ['admin', 'data_entry_officer'] } },
      { path: 'records/:id', name: 'records.show', component: () => import('@/views/records/RecordShow.vue') },
      { path: 'tasks', name: 'tasks', component: () => import('@/views/tasks/TaskList.vue') },
      { path: 'tasks/create', name: 'tasks.create', component: () => import('@/views/tasks/TaskForm.vue'), meta: { roles: ['admin', 'supervisor'] } },
      { path: 'tasks/:id', name: 'tasks.show', component: () => import('@/views/tasks/TaskShow.vue') },
      { path: 'documents', name: 'documents', component: () => import('@/views/documents/DocumentList.vue') },
      { path: 'documents/upload', name: 'documents.upload', component: () => import('@/views/documents/DocumentUpload.vue') },
      { path: 'imports', name: 'imports', component: () => import('@/views/imports/ImportView.vue'), meta: { roles: ['admin', 'supervisor'] } },
      { path: 'reports', name: 'reports', component: () => import('@/views/reports/ReportView.vue'), meta: { roles: ['admin', 'supervisor', 'data_entry_officer'] } },
      { path: 'notifications', name: 'notifications', component: () => import('@/views/notifications/NotificationList.vue') },
      { path: 'audit-logs', name: 'audit-logs', component: () => import('@/views/audit/AuditLogList.vue'), meta: { roles: ['admin'] } },
      { path: 'profile', name: 'profile', component: () => import('@/views/ProfileView.vue') },
    ],
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

router.beforeEach(async (to, from, next) => {
  const auth = useAuthStore()

  if (to.meta.guest) {
    if (auth.isAuthenticated) {
      const valid = await auth.ensureSession()
      if (valid) {
        return next({ name: 'dashboard' })
      }
    }
    return next()
  }

  if (to.meta.requiresAuth) {
    if (!auth.isAuthenticated) {
      return next({ name: 'login', query: to.fullPath !== '/' ? { redirect: to.fullPath } : {} })
    }

    const valid = await auth.ensureSession()
    if (!valid) {
      return next({ name: 'login', query: { reason: 'session_expired', redirect: to.fullPath } })
    }
  }

  if (to.meta.roles && !auth.can(to.meta.roles)) {
    if (auth.isDataEntry && to.name?.startsWith('merchants')) {
      return next({ name: 'merchants.review' })
    }
    if (auth.isDataEntry) {
      return next({ name: 'entry-queue' })
    }
    if (auth.isCollector) {
      return next({ name: 'entry-queue.submit' })
    }
    return next({ name: 'dashboard' })
  }

  if (to.name === 'dashboard' && auth.isDataEntry) {
    return next({ name: 'entry-queue' })
  }

  if (to.name === 'dashboard' && auth.isCollector) {
    return next({ name: 'entry-queue.submit' })
  }

  next()
})

export default router
