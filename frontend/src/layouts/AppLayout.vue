<template>
  <div>
    <nav class="sidebar" :class="{ show: sidebarOpen }">
      <div class="p-3 border-bottom border-secondary border-opacity-25">
        <h5 class="text-white mb-0"><i class="bi bi-geo-alt-fill me-2"></i>Arcane</h5>
        <small class="text-white-50">Merchant Registration</small>
      </div>
      <ul class="nav flex-column py-3">
        <li class="nav-item">
          <router-link class="nav-link" to="/dashboard"><i class="bi bi-speedometer2 me-2"></i>Dashboard</router-link>
        </li>
        <li v-if="auth.isCollector" class="nav-item">
          <router-link class="nav-link" to="/entry-queue/submit"><i class="bi bi-cloud-upload me-2"></i>Submit Documents</router-link>
        </li>
        <li v-if="auth.can(['admin','supervisor','data_entry_officer'])" class="nav-item">
          <router-link class="nav-link" to="/entry-queue"><i class="bi bi-keyboard me-2"></i>Data Entry Queue</router-link>
        </li>
        <li v-if="auth.can(['admin','supervisor'])" class="nav-item">
          <router-link class="nav-link" to="/entry-queue/assign"><i class="bi bi-person-plus me-2"></i>Assign Documents</router-link>
        </li>
        <li v-if="auth.can(['admin','supervisor'])" class="nav-item">
          <router-link class="nav-link" to="/entry-queue/tracking"><i class="bi bi-graph-up me-2"></i>Workflow Tracking</router-link>
        </li>
        <li v-if="auth.can(['admin','supervisor'])" class="nav-item">
          <router-link class="nav-link" to="/employees"><i class="bi bi-people me-2"></i>Employees</router-link>
        </li>
        <li v-if="!auth.isDataEntry" class="nav-item">
          <router-link class="nav-link" to="/merchants/register"><i class="bi bi-shop me-2"></i>Register Merchant</router-link>
        </li>
        <li v-if="!auth.isDataEntry" class="nav-item">
          <router-link class="nav-link" to="/merchants/drafts"><i class="bi bi-file-earmark-text me-2"></i>My Drafts</router-link>
        </li>
        <li v-if="!auth.isDataEntry" class="nav-item">
          <router-link class="nav-link" to="/merchants"><i class="bi bi-building me-2"></i>Merchants</router-link>
        </li>
        <li v-if="auth.can(['admin','supervisor'])" class="nav-item">
          <router-link class="nav-link" to="/merchants/review"><i class="bi bi-check2-circle me-2"></i>Merchant Review</router-link>
        </li>
        <li v-if="!auth.isDataEntry" class="nav-item">
          <router-link class="nav-link" to="/records"><i class="bi bi-clipboard-data me-2"></i>Field Records</router-link>
        </li>
        <li v-if="auth.isAdmin" class="nav-item">
          <router-link class="nav-link" to="/records/verification"><i class="bi bi-check2-square me-2"></i>Verification</router-link>
        </li>
        <li class="nav-item">
          <router-link class="nav-link" to="/tasks"><i class="bi bi-list-task me-2"></i>Tasks</router-link>
        </li>
        <li v-if="!auth.isDataEntry" class="nav-item">
          <router-link class="nav-link" to="/documents"><i class="bi bi-folder me-2"></i>Documents</router-link>
        </li>
        <li v-if="auth.can(['admin','supervisor'])" class="nav-item">
          <router-link class="nav-link" to="/imports"><i class="bi bi-upload me-2"></i>Bulk Import</router-link>
        </li>
        <li v-if="auth.can(['admin','supervisor','data_entry_officer'])" class="nav-item">
          <router-link class="nav-link" to="/reports"><i class="bi bi-file-earmark-bar-graph me-2"></i>Reports</router-link>
        </li>
        <li v-if="auth.isAdmin" class="nav-item">
          <router-link class="nav-link" to="/audit-logs"><i class="bi bi-journal-text me-2"></i>Audit Logs</router-link>
        </li>
        <li class="nav-item">
          <router-link class="nav-link" to="/profile"><i class="bi bi-person me-2"></i>Profile</router-link>
        </li>
      </ul>
    </nav>

    <div class="main-content">
      <div class="topbar d-flex justify-content-between align-items-center gap-3">
        <button class="btn btn-sm btn-outline-secondary d-lg-none" @click="sidebarOpen = !sidebarOpen">
          <i class="bi bi-list"></i>
        </button>
        <form class="d-none d-md-flex flex-grow-1" style="max-width:320px" @submit.prevent="goSearch">
          <div class="input-group input-group-sm">
            <input v-model="searchQ" type="text" class="form-control" placeholder="Global search..." />
            <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
          </div>
        </form>
        <div class="d-flex align-items-center gap-3 ms-auto">
          <router-link to="/notifications" class="text-secondary position-relative text-decoration-none">
            <i class="bi bi-bell fs-5"></i>
            <span v-if="unreadCount" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem">
              {{ unreadCount }}
            </span>
          </router-link>
          <div class="dropdown">
            <button class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown">
              {{ auth.user?.name }}
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><router-link class="dropdown-item" to="/profile">Profile</router-link></li>
              <li><router-link class="dropdown-item" to="/search">Search</router-link></li>
              <li><hr class="dropdown-divider" /></li>
              <li><button class="dropdown-item text-danger" @click="handleLogout">Logout</button></li>
            </ul>
          </div>
        </div>
      </div>
      <div class="p-4">
        <router-view />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import api from '@/api/client'

const auth = useAuthStore()
const router = useRouter()
const sidebarOpen = ref(false)
const searchQ = ref('')
const unreadCount = ref(0)

onMounted(async () => {
  try {
    const { data } = await api.get('/notifications/unread-count')
    unreadCount.value = data.count
  } catch {
    /* ignore */
  }
})

function goSearch() {
  if (searchQ.value.length >= 2) {
    router.push({ name: 'search', query: { q: searchQ.value } })
  }
}

async function handleLogout() {
  await auth.logout()
  router.push({ name: 'login' })
}
</script>
