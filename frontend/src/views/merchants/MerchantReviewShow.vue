<template>
  <div v-if="merchant">
    <div class="d-flex justify-content-between mb-4">
      <div>
        <h4 class="mb-1">{{ merchant.registered_trade_name }}</h4>
        <p class="text-muted small mb-0 font-monospace">{{ merchant.application_id }}</p>
      </div>
      <span class="badge fs-6" :class="statusBadge(merchant.status)">{{ merchant.status_label }}</span>
    </div>

    <div v-if="lockMessage" class="alert alert-warning">{{ lockMessage }}</div>
    <div v-if="error" class="alert alert-danger">{{ error }}</div>

    <div class="card stat-card card-body mb-3">
      <div class="row g-3">
        <div class="col-md-6"><strong>MSISDN:</strong> {{ merchant.msisdn }}</div>
        <div class="col-md-6"><strong>TIN:</strong> {{ merchant.tin_number }}</div>
        <div class="col-md-6"><strong>Business type:</strong> {{ merchant.business_type_label }}</div>
        <div class="col-md-6"><strong>Sales rep:</strong> {{ merchant.sales_rep?.name }}</div>
        <div class="col-md-6"><strong>Region:</strong> {{ merchant.address?.region }}</div>
        <div class="col-md-6"><strong>District:</strong> {{ merchant.address?.district }}</div>
        <div class="col-md-6"><strong>Operator:</strong> {{ merchant.operator?.full_name }}</div>
        <div class="col-md-6"><strong>Bank account:</strong> {{ merchant.bank_account?.account_number }}</div>
      </div>
      <p v-if="merchant.reviewer" class="mb-0 mt-3"><strong>Reviewing:</strong> {{ merchant.reviewer.name }}</p>
    </div>

    <div v-if="hasReviewLock && canReview" class="card stat-card card-body">
      <h6>Verification Checklist</h6>
      <div v-for="item in checklistItems" :key="item.key" class="form-check mb-2">
        <input :id="item.key" v-model="checklist[item.key]" class="form-check-input" type="checkbox" />
        <label :for="item.key" class="form-check-label">{{ item.label }}</label>
      </div>
      <textarea v-model="comment" class="form-control mb-3" placeholder="Comment (required for reject/return)"></textarea>
      <div class="d-flex flex-wrap gap-2">
        <button class="btn btn-outline-primary btn-sm" :disabled="submitting" @click="verify('review')">Mark Under Review</button>
        <button class="btn btn-success btn-sm" :disabled="submitting" @click="verify('approve')">Approve</button>
        <button class="btn btn-warning btn-sm" :disabled="submitting" @click="verify('return')">Return for Correction</button>
        <button class="btn btn-danger btn-sm" :disabled="submitting" @click="verify('reject')">Reject</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import api from '@/api/client'
import { useAuthStore } from '@/stores/auth'

const route = useRoute()
const router = useRouter()
const auth = useAuthStore()
const merchant = ref(null)
const comment = ref('')
const error = ref('')
const lockMessage = ref('')
const hasReviewLock = ref(false)
const submitting = ref(false)
const checklist = ref({
  trade_license_valid: false,
  tin_certificate_verified: false,
  id_verified: false,
  passport_photos_attached: false,
  bank_account_verified: false,
  additional_company_documents_verified: false,
})

const canReview = computed(() =>
  auth.can(['admin', 'supervisor', 'data_entry_officer']) &&
  ['submitted', 'under_review', 'approved'].includes(merchant.value?.status)
)

const checklistItems = computed(() => {
  const items = [
    { key: 'trade_license_valid', label: 'Trade license valid' },
    { key: 'tin_certificate_verified', label: 'TIN certificate verified' },
    { key: 'id_verified', label: 'ID verified' },
    { key: 'passport_photos_attached', label: 'Passport photos attached' },
    { key: 'bank_account_verified', label: 'Bank account verified' },
  ]
  if (merchant.value?.requires_company_documents) {
    items.push({ key: 'additional_company_documents_verified', label: 'Company documents verified' })
  }
  return items
})

onMounted(loadMerchant)

onBeforeUnmount(async () => {
  if (hasReviewLock.value && merchant.value) {
    try {
      await api.post(`/merchants/${merchant.value.id}/release-review`)
    } catch {
      /* ignore */
    }
  }
})

async function loadMerchant() {
  error.value = ''
  lockMessage.value = ''
  const { data } = await api.get(`/merchants/${route.params.id}`)
  merchant.value = data.data ?? data
  checklist.value = { ...checklist.value, ...(merchant.value.verification_checklist || {}) }

  if (!canReview.value) return

  try {
    const claim = await api.post(`/merchants/${merchant.value.id}/claim-review`)
    merchant.value = claim.data.data ?? claim.data
    hasReviewLock.value = true
  } catch (e) {
    if (e.response?.status === 409) {
      lockMessage.value = e.response.data.message
    } else {
      error.value = e.response?.data?.message || 'Unable to claim this application for review.'
    }
  }
}

async function verify(action) {
  submitting.value = true
  error.value = ''
  try {
    await api.post(`/merchants/${merchant.value.id}/verify`, {
      action,
      comment: comment.value,
      verification_checklist: checklist.value,
    })
    hasReviewLock.value = false
    if (['approve', 'reject', 'return'].includes(action)) {
      router.push('/merchants/review')
      return
    }
    await loadMerchant()
  } catch (e) {
    error.value = e.response?.data?.message || 'Verification failed.'
  } finally {
    submitting.value = false
  }
}

function statusBadge(status) {
  return {
    draft: 'bg-secondary',
    submitted: 'bg-info',
    under_review: 'bg-warning text-dark',
    approved: 'bg-success',
    rejected: 'bg-danger',
    activated: 'bg-primary',
  }[status] || 'bg-secondary'
}
</script>
