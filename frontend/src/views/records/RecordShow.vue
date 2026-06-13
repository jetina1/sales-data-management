<template>
  <div v-if="record">
    <div class="d-flex justify-content-between mb-4">
      <h4>{{ record.full_name }}</h4>
      <span class="badge bg-secondary fs-6">{{ record.status_label }}</span>
    </div>

    <div v-if="lockMessage" class="alert alert-warning">{{ lockMessage }}</div>
    <div v-if="error" class="alert alert-danger">{{ error }}</div>

    <div class="card stat-card card-body mb-3">
      <p><strong>Phone:</strong> {{ record.phone_number }}</p>
      <p><strong>Address:</strong> {{ record.address }}</p>
      <p><strong>Region:</strong> {{ record.region?.name }} / {{ record.district?.name }}</p>
      <p v-if="record.reviewer"><strong>Reviewing:</strong> {{ record.reviewer.name }}</p>
      <p v-if="record.verification_comment"><strong>Comment:</strong> {{ record.verification_comment }}</p>
    </div>

    <div v-if="canVerify && hasReviewLock" class="card stat-card card-body">
      <h6>Verification</h6>
      <textarea v-model="comment" class="form-control mb-2" placeholder="Comment"></textarea>
      <button class="btn btn-success me-2" :disabled="submitting" @click="verify('approve')">Approve</button>
      <button class="btn btn-danger" :disabled="submitting" @click="verify('reject')">Reject</button>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'
import { useRoute } from 'vue-router'
import api from '@/api/client'
import { useAuthStore } from '@/stores/auth'

const route = useRoute()
const auth = useAuthStore()
const record = ref(null)
const comment = ref('')
const error = ref('')
const lockMessage = ref('')
const hasReviewLock = ref(false)
const submitting = ref(false)

const canVerify = computed(() =>
  auth.can(['admin', 'data_entry_officer']) &&
  ['pending', 'under_review'].includes(record.value?.status)
)

onMounted(() => {
  loadRecord().catch(() => {})
})

onBeforeUnmount(async () => {
  if (hasReviewLock.value && record.value) {
    try {
      await api.post(`/records/${record.value.id}/release-review`)
    } catch {
      /* ignore */
    }
  }
})

async function loadRecord() {
  error.value = ''
  lockMessage.value = ''
  try {
    const { data } = await api.get(`/records/${route.params.id}`)
    record.value = data.data ?? data
  } catch (e) {
    if (e.response?.status === 401) {
      return
    }
    error.value = e.response?.data?.message || 'Failed to load this record.'
    return
  }

  if (!canVerify.value) return

  try {
    const claim = await api.post(`/records/${record.value.id}/claim-review`)
    record.value = claim.data.data ?? claim.data
    hasReviewLock.value = true
  } catch (e) {
    if (e.response?.status === 401) {
      return
    }
    if (e.response?.status === 409) {
      lockMessage.value = e.response.data.message
      if (e.response.data.reviewer_name) {
        lockMessage.value += ` (${e.response.data.reviewer_name})`
      }
    } else {
      error.value = e.response?.data?.message || 'Unable to claim this record for review.'
    }
  }
}

async function verify(action) {
  submitting.value = true
  error.value = ''
  try {
    await api.post(`/records/${record.value.id}/verify`, {
      action,
      verification_comment: comment.value,
    })
    hasReviewLock.value = false
    await loadRecord()
  } catch (e) {
    error.value = e.response?.data?.message || 'Verification failed.'
  } finally {
    submitting.value = false
  }
}
</script>
