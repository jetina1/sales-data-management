<template>
  <div>
    <h4 class="mb-4">Create Task</h4>
    <div class="card stat-card card-body">
      <form @submit.prevent="submit" class="row g-3">
        <div class="col-12"><label class="form-label">Title</label><input v-model="form.title" class="form-control" required /></div>
        <div class="col-12"><label class="form-label">Description</label><textarea v-model="form.description" class="form-control" rows="3" /></div>
        <div class="col-md-4"><label class="form-label">Due Date</label><input v-model="form.due_date" type="date" class="form-control" required /></div>
        <div class="col-md-4">
          <label class="form-label">Priority</label>
          <select v-model="form.priority" class="form-select">
            <option value="low">Low</option>
            <option value="medium">Medium</option>
            <option value="high">High</option>
            <option value="urgent">Urgent</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Assign To</label>
          <select v-model="form.assigned_to" class="form-select" required>
            <option v-for="e in assignees" :key="e.id" :value="e.id">{{ e.name }}</option>
          </select>
        </div>
        <div class="col-12"><button type="submit" class="btn btn-primary">Create</button></div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '@/api/client'

const router = useRouter()
const assignees = ref([])
const form = ref({ title: '', description: '', due_date: '', priority: 'medium', assigned_to: '' })

onMounted(async () => {
  const { data } = await api.get('/tasks/assignees')
  assignees.value = data
  if (data.length) form.value.assigned_to = data[0].id
})

async function submit() {
  await api.post('/tasks', form.value)
  router.push('/tasks')
}
</script>
