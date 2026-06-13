<template>
  <div>
    <div class="d-flex justify-content-between mb-4">
      <h4>My Profile</h4>
      <button v-if="!editing && user?.can_update_profile" class="btn btn-outline-primary btn-sm" @click="startEdit">Edit</button>
      <span v-else-if="user && !user.can_update_profile" class="text-muted small align-self-center">
        Contact an administrator to update your profile.
      </span>
    </div>
    <AlertMessage :message="success" @close="success = ''" />
    <div class="card stat-card card-body">
      <template v-if="!editing && user">
        <p><strong>Username:</strong> {{ user.username }}</p>
        <p><strong>Name:</strong> {{ user.name }}</p>
        <p><strong>Email:</strong> {{ user.email }}</p>
        <p><strong>Phone:</strong> {{ user.phone || '-' }}</p>
        <p><strong>Role:</strong> {{ user.role_label }}</p>
        <p><strong>Region:</strong> {{ user.region?.name || '-' }}</p>
        <p><strong>Zone:</strong> {{ user.zone?.name || '-' }}</p>
        <p><strong>District:</strong> {{ user.district?.name || '-' }}</p>
      </template>
      <form v-else @submit.prevent="save" class="row g-3">
        <div class="col-md-6"><label class="form-label">Name</label><input v-model="form.name" class="form-control" required /></div>
        <div class="col-md-6"><label class="form-label">Email</label><input v-model="form.email" type="email" class="form-control" required /></div>
        <div class="col-md-6"><label class="form-label">Phone</label><input v-model="form.phone" class="form-control" /></div>
        <div class="col-md-6"><label class="form-label">New Password</label><input v-model="form.password" type="password" class="form-control" /></div>
        <div class="col-12">
          <button type="submit" class="btn btn-primary" :disabled="saving">Save</button>
          <button type="button" class="btn btn-light ms-2" @click="editing = false">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '@/api/client'
import { useAuthStore } from '@/stores/auth'
import AlertMessage from '@/components/AlertMessage.vue'

const auth = useAuthStore()
const user = ref(null)
const editing = ref(false)
const saving = ref(false)
const success = ref('')
const form = ref({ name: '', email: '', phone: '', password: '' })

onMounted(load)

async function load() {
  const { data } = await api.get('/profile')
  user.value = data.data ?? data
  auth.user = user.value
  localStorage.setItem('user', JSON.stringify(user.value))
}

function startEdit() {
  form.value = {
    name: user.value.name,
    email: user.value.email,
    phone: user.value.phone || '',
    password: '',
  }
  editing.value = true
}

async function save() {
  saving.value = true
  const payload = { ...form.value, password_confirmation: form.value.password || undefined }
  if (!payload.password) delete payload.password
  try {
    const { data } = await api.put('/profile', payload)
    user.value = data.data ?? data
    auth.user = user.value
    localStorage.setItem('user', JSON.stringify(user.value))
    success.value = 'Profile updated'
    editing.value = false
  } finally {
    saving.value = false
  }
}
</script>
