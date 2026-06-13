<template>
  <div>
    <div v-if="success" class="card stat-card text-center py-5">
      <div class="display-4 text-success mb-3">✓</div>
      <h4>Merchant Registered Successfully</h4>
      <p class="text-muted">Application ID</p>
      <p class="fs-3 font-monospace fw-bold text-primary">{{ success.application_id }}</p>
      <p class="small text-muted">Submitted — awaiting supervisor review</p>
      <div class="d-flex gap-2 justify-content-center mt-4">
        <button class="btn btn-primary" @click="resetForm">Register Another</button>
        <router-link to="/merchants" class="btn btn-outline-secondary">View Applications</router-link>
      </div>
    </div>

    <template v-else>
      <div class="d-flex justify-content-between align-items-start mb-2">
        <div>
          <h4 class="mb-1">{{ merchantId ? 'Continue Draft' : 'Arcane Merchant Registration' }}</h4>
          <p class="text-muted small mb-0">
            {{ merchantId ? `Editing ${applicationId || 'draft'}` : 'Register a new merchant — save as draft anytime' }}
          </p>
        </div>
        <router-link to="/merchants/drafts" class="btn btn-sm btn-outline-secondary">My Drafts</router-link>
      </div>

      <div v-if="draftSaved" class="alert alert-success alert-dismissible fade show">
        <strong>Draft saved.</strong> {{ draftSaved.application_id }} — you can continue later from My Drafts.
        <button type="button" class="btn-close" @click="draftSaved = null"></button>
      </div>

      <div class="d-flex gap-1 mb-4 flex-wrap">
        <button
          v-for="(label, i) in steps"
          :key="label"
          type="button"
          class="btn btn-sm flex-fill"
          :class="i === step ? 'btn-primary' : i < step ? 'btn-outline-primary' : 'btn-outline-secondary'"
          @click="i < step && (step = i)"
        >
          {{ i + 1 }}. {{ label }}
        </button>
      </div>

      <div v-if="apiError" class="alert alert-danger">{{ apiError }}</div>

      <form novalidate @submit.prevent="step === 4 && submitApplication(true)">
        <div v-show="step === 0" class="card stat-card mb-3">
          <div class="card-body">
            <h5 class="card-title text-primary border-bottom pb-2">Business Details</h5>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Registered Trade Name *</label>
                <input v-model="form.registered_trade_name" class="form-control" />
              </div>
              <div class="col-md-6">
                <label class="form-label">Business Type *</label>
                <select v-model="form.business_type" class="form-select">
                  <option v-for="t in businessTypes" :key="t.value" :value="t.value">{{ t.label }}</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Business Sector</label>
                <select v-model="form.business_sector_id" class="form-select">
                  <option value="">Select</option>
                  <option v-for="s in sectors" :key="s.id" :value="s.id">{{ s.name }}</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Trade License Number *</label>
                <input v-model="form.trade_license_number" class="form-control" />
              </div>
              <div class="col-md-6">
                <label class="form-label">Trade License Expiry *</label>
                <input v-model="form.trade_license_expiry" type="date" class="form-control" />
              </div>
              <div class="col-md-6">
                <label class="form-label">TIN Number *</label>
                <input v-model="form.tin_number" class="form-control" />
              </div>
            </div>
            <h6 class="mt-4 mb-2">Contact (Mobile = Merchant MSISDN)</h6>
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label">Mobile Number *</label>
                <input v-model="form.msisdn" class="form-control" placeholder="0911234567" />
              </div>
              <div class="col-md-4">
                <label class="form-label">Alternative Phone</label>
                <input v-model="form.alternative_phone" class="form-control" />
              </div>
              <div class="col-md-4">
                <label class="form-label">Email</label>
                <input v-model="form.email" type="email" class="form-control" />
              </div>
            </div>
          </div>
        </div>

        <div v-show="step === 1" class="card stat-card mb-3">
          <div class="card-body">
            <h5 class="card-title text-primary border-bottom pb-2">Physical Address</h5>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Region *</label>
                <select v-model="form.address.region_id" class="form-select" @change="onRegionChange">
                  <option value="">Select</option>
                  <option v-for="r in regions" :key="r.id" :value="r.id">{{ r.name }}</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Zone / Sub-City *</label>
                <select v-model="form.address.zone_id" class="form-select" @change="onZoneChange">
                  <option value="">Select</option>
                  <option v-for="z in zones" :key="z.id" :value="z.id">{{ z.name }}</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Woreda *</label>
                <select v-model="form.address.district_id" class="form-select" @change="onDistrictChange">
                  <option value="">Select</option>
                  <option v-for="d in districts" :key="d.id" :value="d.id">{{ d.name }}</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Kebele</label>
                <select v-model="form.address.kebele_id" class="form-select">
                  <option value="">Optional</option>
                  <option v-for="k in kebeles" :key="k.id" :value="k.id">{{ k.name }}</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">House Number</label>
                <input v-model="form.address.house_number" class="form-control" />
              </div>
              <div class="col-md-6">
                <label class="form-label">Landmark</label>
                <input v-model="form.address.landmark" class="form-control" />
              </div>
            </div>
          </div>
        </div>

        <div v-show="step === 2" class="card stat-card mb-3">
          <div class="card-body">
            <h5 class="card-title text-primary border-bottom pb-2">Banking Details</h5>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">CBE Account Name *</label>
                <input v-model="form.bank_account.account_name" class="form-control" />
              </div>
              <div class="col-md-6">
                <label class="form-label">CBE Account Number *</label>
                <input v-model="form.bank_account.account_number" class="form-control" />
              </div>
              <div class="col-md-6">
                <label class="form-label">Branch *</label>
                <select v-model="form.bank_account.branch_id" class="form-select">
                  <option value="">Select branch</option>
                  <option v-for="b in branches" :key="b.id" :value="b.id">{{ b.name }}</option>
                </select>
              </div>
            </div>
          </div>
        </div>

        <div v-show="step === 3" class="card stat-card mb-3">
          <div class="card-body">
            <h5 class="card-title text-primary border-bottom pb-2">Operator Information</h5>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Full Name *</label>
                <input v-model="form.operator.full_name" class="form-control" />
              </div>
              <div class="col-md-6">
                <label class="form-label">Position *</label>
                <input v-model="form.operator.position" class="form-control" />
              </div>
              <div class="col-md-6">
                <label class="form-label">ID Type *</label>
                <select v-model="form.operator.national_id_type" class="form-select">
                  <option value="kebele_id">Kebele ID</option>
                  <option value="passport">Passport</option>
                  <option value="driver_license">Driver License</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">ID Number *</label>
                <input v-model="form.operator.id_number" class="form-control" />
              </div>
              <div class="col-md-6">
                <label class="form-label">Date of Birth *</label>
                <input v-model="form.operator.date_of_birth" type="date" class="form-control" />
              </div>
              <div class="col-md-6">
                <label class="form-label">Mobile *</label>
                <input v-model="form.operator.mobile_number" class="form-control" />
              </div>
            </div>
          </div>
        </div>

        <div v-show="step === 4" class="card stat-card mb-3">
          <div class="card-body">
            <h5 class="card-title text-primary border-bottom pb-2">Required documents</h5>
            <p class="small text-muted mb-3">Upload PDF or images (max 5MB each) as listed below.</p>

            <div class="doc-requirements-carousel mb-4">
              <button type="button" class="doc-carousel-btn" aria-label="Previous" @click="scrollRequirements(-1)">
                <i class="bi bi-chevron-left"></i>
              </button>
              <div ref="requirementsTrack" class="doc-requirements-track">
                <div
                  v-for="req in documentRequirements"
                  :key="req.id"
                  class="doc-requirement-card"
                >
                  <span class="doc-requirement-num">{{ req.id }}</span>
                  <p class="mb-0 small">{{ req.text }}</p>
                </div>
              </div>
              <button type="button" class="doc-carousel-btn" aria-label="Next" @click="scrollRequirements(1)">
                <i class="bi bi-chevron-right"></i>
              </button>
            </div>

            <div v-if="docErrors.length" class="alert alert-warning small">
              Missing: {{ docErrors.join(', ') }}
            </div>

            <div v-for="req in documentRequirements" :key="'upload-' + req.id" class="mb-4">
              <h6 class="text-secondary small fw-semibold mb-2">{{ req.id }}. {{ req.shortTitle }}</h6>

              <div v-if="req.isDeclaration" class="form-check border rounded p-3 bg-light">
                <input
                  id="lawful_business"
                  v-model="lawfulBusinessDeclared"
                  class="form-check-input"
                  type="checkbox"
                />
                <label class="form-check-label small" for="lawful_business">
                  I confirm this merchant is engaged in valid and lawful business *
                </label>
              </div>

              <div v-else class="row g-3">
                <div
                  v-for="doc in req.uploads"
                  :key="doc.type"
                  v-show="!doc.companyOnly || isCompanyType"
                  class="col-md-6"
                >
                  <label class="form-label">{{ doc.label }}</label>
                  <input
                    type="file"
                    class="form-control form-control-sm"
                    accept=".jpg,.jpeg,.png,.pdf"
                    @change="onDocChange(doc.type, $event)"
                  />
                  <small v-if="documents[doc.type]" class="text-success">{{ documents[doc.type].name }}</small>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="d-flex justify-content-between flex-wrap gap-2">
          <button type="button" class="btn btn-outline-secondary" :disabled="step === 0" @click="step--">Back</button>
          <div class="d-flex gap-2 flex-wrap">
            <button type="button" class="btn btn-outline-primary" :disabled="saving" @click="saveDraft">
              {{ saving ? 'Saving…' : 'Save as Draft' }}
            </button>
            <button v-if="step < 4" type="button" class="btn btn-primary" @click="nextStep">Next</button>
            <button v-else type="submit" class="btn btn-primary" :disabled="saving">
              {{ saving ? 'Submitting…' : 'Submit Application' }}
            </button>
          </div>
        </div>
      </form>
    </template>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import api from '@/api/client'
import { useAuthStore } from '@/stores/auth'
import { useGeography } from '@/composables/useGeography'

const route = useRoute()
const router = useRouter()
const auth = useAuthStore()
const merchantId = ref(route.params.id ? Number(route.params.id) : null)
const applicationId = ref(null)
const steps = ['Business', 'Address', 'Banking', 'Operator', 'Documents']
const step = ref(0)
const saving = ref(false)
const apiError = ref(null)
const success = ref(null)
const draftSaved = ref(null)
const businessTypes = ref([])
const sectors = ref([])
const branches = ref([])
const documents = ref({})
const docErrors = ref([])
const lawfulBusinessDeclared = ref(false)
const requirementsTrack = ref(null)

const companyTypes = ['partnership', 'share_company', 'ngo']

const isCompanyType = computed(() => companyTypes.includes(form.value.business_type))

const documentRequirements = [
  {
    id: 1,
    shortTitle: 'License, TIN & company documents',
    text: 'Copy of renewed trade license, copy of tax identification certificate (TIN), Memorandum & Articles of Association',
    uploads: [
      { type: 'trade_license', label: 'Renewed trade license *' },
      { type: 'tin_certificate', label: 'TIN certificate *' },
      { type: 'memorandum_of_association', label: 'Memorandum of Association *', companyOnly: true },
      { type: 'articles_of_association', label: 'Articles of Association *', companyOnly: true },
    ],
  },
  {
    id: 2,
    shortTitle: 'Board resolution (if applicable)',
    text: 'Resolution of the Board of Directors to open an account and identification of those who have authority to operate the account (if applicable)',
    uploads: [
      { type: 'board_resolution', label: 'Board resolution *', companyOnly: true },
    ],
  },
  {
    id: 3,
    shortTitle: 'Authorized operator ID',
    text: 'A valid and renewed ID card of the person authorized to operate the account',
    uploads: [
      { type: 'identification_card', label: 'Authorized operator ID card *' },
    ],
  },
  {
    id: 4,
    shortTitle: 'Lawful business declaration',
    text: 'Any person who is engaged in valid and lawful business',
    isDeclaration: true,
  },
]

const { regions, zones, districts, kebeles, loadRegions, loadZones, loadDistricts, loadKebeles } = useGeography()

const form = ref({
  registered_trade_name: '',
  business_type: 'sole_proprietorship',
  business_sector_id: '',
  trade_license_number: '',
  trade_license_expiry: '',
  tin_number: '',
  msisdn: '',
  alternative_phone: '',
  email: '',
  address: { region_id: '', zone_id: '', district_id: '', kebele_id: '', house_number: '', landmark: '' },
  bank_account: { account_name: '', account_number: '', branch_id: '' },
  operator: {
    full_name: '', position: '', national_id_type: 'kebele_id',
    id_number: '', date_of_birth: '', mobile_number: '',
  },
})

const requiredDocs = computed(() => {
  const docs = []
  documentRequirements.forEach((req) => {
    if (req.uploads) {
      req.uploads.forEach((u) => {
        if (!u.companyOnly || isCompanyType.value) docs.push(u)
      })
    }
  })
  return docs
})

function scrollRequirements(direction) {
  const el = requirementsTrack.value
  if (!el) return
  el.scrollBy({ left: direction * 280, behavior: 'smooth' })
}

onMounted(async () => {
  if (auth.isDataEntry) {
    router.replace({ name: 'merchants.review' })
    return
  }

  try {
    await loadRegions()
    const [opt, sec, br] = await Promise.all([
      api.get('/merchants/options'),
      api.get('/lookup/sectors'),
      api.get('/lookup/branches'),
    ])
    businessTypes.value = opt.data.business_types ?? []
    sectors.value = Array.isArray(sec.data) ? sec.data : []
    branches.value = Array.isArray(br.data) ? br.data : []

    if (merchantId.value) {
      await loadMerchant(merchantId.value)
    }
  } catch (e) {
    if (e.response?.status === 403) {
      apiError.value = e.response?.data?.message || 'You do not have permission to edit this application.'
    } else if (e.response?.status === 401) {
      apiError.value = 'Your session expired. Please sign in again.'
    } else {
      apiError.value = e.response?.data?.message
        || 'Failed to load form options. Ensure you are logged in and the API server is running (php artisan serve).'
    }
    console.error('Merchant form lookup failed', e)
  }
})

async function loadMerchant(id) {
  const { data } = await api.get(`/merchants/${id}`)
  const m = data.data ?? data
  applicationId.value = m.application_id
  form.value = {
    registered_trade_name: m.registered_trade_name || '',
    business_type: m.business_type || 'sole_proprietorship',
    business_sector_id: m.business_sector_id || '',
    trade_license_number: m.trade_license_number === '—' ? '' : m.trade_license_number,
    trade_license_expiry: m.trade_license_expiry || '',
    tin_number: m.tin_number === '—' ? '' : m.tin_number,
    msisdn: m.msisdn === '—' ? '' : m.msisdn,
    alternative_phone: m.alternative_phone || '',
    email: m.email || '',
    address: {
      region_id: m.address?.region_id || '',
      zone_id: m.address?.zone_id || '',
      district_id: m.address?.district_id || '',
      kebele_id: m.address?.kebele_id || '',
      house_number: m.address?.house_number || '',
      landmark: m.address?.landmark || '',
    },
    bank_account: {
      account_name: m.bank_account?.account_name || '',
      account_number: m.bank_account?.account_number || '',
      branch_id: m.bank_account?.branch_id || '',
    },
    operator: {
      full_name: m.operator?.full_name || '',
      position: m.operator?.position || '',
      national_id_type: m.operator?.national_id_type || 'kebele_id',
      id_number: m.operator?.id_number || '',
      date_of_birth: m.operator?.date_of_birth || '',
      mobile_number: m.operator?.mobile_number === '—' ? '' : (m.operator?.mobile_number || ''),
    },
  }
  lawfulBusinessDeclared.value = !!m.lawful_business_declared
  if (m.address?.region_id) await loadZones(m.address.region_id)
  if (m.address?.zone_id) await loadDistricts(m.address.zone_id)
  if (m.address?.district_id) await loadKebeles(m.address.district_id)
}

async function onRegionChange() {
  form.value.address.zone_id = ''
  form.value.address.district_id = ''
  form.value.address.kebele_id = ''
  try {
    await loadZones(form.value.address.region_id)
  } catch (e) {
    apiError.value = e.response?.data?.message || 'Failed to load zones. Check your connection and try again.'
  }
}

async function onZoneChange() {
  form.value.address.district_id = ''
  form.value.address.kebele_id = ''
  try {
    await loadDistricts(form.value.address.zone_id)
  } catch (e) {
    apiError.value = e.response?.data?.message || 'Failed to load woredas. Check your connection and try again.'
  }
}

async function onDistrictChange() {
  form.value.address.kebele_id = ''
  try {
    await loadKebeles(form.value.address.district_id)
  } catch (e) {
    apiError.value = e.response?.data?.message || 'Failed to load kebeles. Check your connection and try again.'
  }
}

function onDocChange(type, e) {
  const file = e.target.files?.[0]
  if (file) documents.value[type] = file
}

const phonePattern = /^(\+251|0)?9\d{8}$/

function validateCurrentStep() {
  apiError.value = null
  const f = form.value

  if (step.value === 0) {
    if (!f.registered_trade_name?.trim()) return fail('Registered trade name is required.')
    if (!f.trade_license_number?.trim()) return fail('Trade license number is required.')
    if (!f.trade_license_expiry) return fail('Trade license expiry date is required.')
    if (!f.tin_number?.trim()) return fail('TIN number is required.')
    if (!f.msisdn?.trim()) return fail('Mobile number (MSISDN) is required.')
    if (!phonePattern.test(f.msisdn.trim())) return fail('Enter a valid mobile number (e.g. 0911234567).')
    if (f.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(f.email)) return fail('Enter a valid email address.')
  }

  if (step.value === 1) {
    if (!f.address.region_id) return fail('Please select a region.')
    if (!f.address.zone_id) return fail('Please select a zone.')
    if (!f.address.district_id) return fail('Please select a woreda.')
  }

  if (step.value === 2) {
    if (!f.bank_account.account_name?.trim()) return fail('CBE account name is required.')
    if (!f.bank_account.account_number?.trim()) return fail('CBE account number is required.')
    if (!f.bank_account.branch_id) return fail('Please select a branch.')
  }

  if (step.value === 3) {
    if (!f.operator.full_name?.trim()) return fail('Operator full name is required.')
    if (!f.operator.position?.trim()) return fail('Operator position is required.')
    if (!f.operator.id_number?.trim()) return fail('Operator ID number is required.')
    if (!f.operator.date_of_birth) return fail('Operator date of birth is required.')
    if (!f.operator.mobile_number?.trim()) return fail('Operator mobile number is required.')
    if (!phonePattern.test(f.operator.mobile_number.trim())) return fail('Enter a valid operator mobile number.')
  }

  return true
}

function fail(message) {
  apiError.value = message
  return false
}

function nextStep() {
  if (!validateCurrentStep()) return
  if (step.value < 4) step.value++
}

function validateDocs() {
  const missing = requiredDocs.value
    .filter((d) => !documents.value[d.type])
    .map((d) => d.label)

  if (!lawfulBusinessDeclared.value) {
    missing.push('Lawful business declaration')
  }

  docErrors.value = missing
  return missing.length === 0
}

function buildFormData({ submit = false, draft = false } = {}) {
  const fd = new FormData()
  const f = form.value
  fd.append('registered_trade_name', f.registered_trade_name?.trim() || 'Untitled Draft')
  fd.append('business_type', f.business_type)
  if (f.business_sector_id) fd.append('business_sector_id', f.business_sector_id)
  if (f.trade_license_number) fd.append('trade_license_number', f.trade_license_number)
  if (f.trade_license_expiry) fd.append('trade_license_expiry', f.trade_license_expiry)
  if (f.tin_number) fd.append('tin_number', f.tin_number)
  if (f.msisdn) fd.append('msisdn', f.msisdn)
  if (f.alternative_phone) fd.append('alternative_phone', f.alternative_phone)
  if (f.email) fd.append('email', f.email)
  Object.entries(f.address).forEach(([k, v]) => { if (v) fd.append(`address[${k}]`, v) })
  Object.entries(f.bank_account).forEach(([k, v]) => { if (v) fd.append(`bank_account[${k}]`, v) })
  Object.entries(f.operator).forEach(([k, v]) => { if (v) fd.append(`operator[${k}]`, v) })
  Object.entries(documents.value).forEach(([type, file]) => fd.append(`documents[${type}]`, file))
  if (lawfulBusinessDeclared.value) fd.append('lawful_business_declared', '1')
  if (draft) fd.append('save_draft', '1')
  if (submit) fd.append('submit', '1')
  return fd
}

async function saveDraft() {
  if (!form.value.registered_trade_name?.trim()) {
    apiError.value = 'Enter a trade name before saving (minimum required for a draft).'
    step.value = 0
    return
  }
  saving.value = true
  apiError.value = null
  try {
    const fd = buildFormData({ draft: true })
    if (merchantId.value) {
      fd.append('_method', 'PUT')
    }
    const { data } = merchantId.value
      ? await api.post(`/merchants/${merchantId.value}`, fd)
      : await api.post('/merchants', fd)
    const m = data.data ?? data
    merchantId.value = m.id
    applicationId.value = m.application_id
    draftSaved.value = { application_id: m.application_id }
    if (!route.params.id) {
      router.replace({ name: 'merchants.edit', params: { id: m.id } })
    }
  } catch (e) {
    apiError.value = e.response?.data?.message
      || Object.values(e.response?.data?.errors || {}).flat().join(' ')
      || 'Failed to save draft'
  } finally {
    saving.value = false
  }
}

async function submitApplication(submit) {
  if (submit && !validateDocs()) return
  if (submit) {
    for (let s = 0; s <= 3; s++) {
      const prev = step.value
      step.value = s
      if (!validateCurrentStep()) {
        return
      }
      step.value = prev
    }
  }
  saving.value = true
  apiError.value = null
  try {
    const fd = buildFormData({ submit: true })
    if (merchantId.value) {
      fd.append('_method', 'PUT')
    }
    const { data } = merchantId.value
      ? await api.post(`/merchants/${merchantId.value}`, fd)
      : await api.post('/merchants', fd)
    const m = data.data ?? data
    if (submit) {
      success.value = { application_id: m.application_id }
    } else {
      router.push('/merchants/drafts')
    }
  } catch (e) {
    apiError.value = e.response?.data?.message
      || Object.values(e.response?.data?.errors || {}).flat().join(' ')
      || 'Registration failed'
  } finally {
    saving.value = false
  }
}

function resetForm() {
  success.value = null
  step.value = 0
  documents.value = {}
  lawfulBusinessDeclared.value = false
  form.value = {
    registered_trade_name: '', business_type: 'sole_proprietorship', business_sector_id: '',
    trade_license_number: '', trade_license_expiry: '', tin_number: '', msisdn: '',
    alternative_phone: '', email: '',
    address: { region_id: '', zone_id: '', district_id: '', kebele_id: '', house_number: '', landmark: '' },
    bank_account: { account_name: '', account_number: '', branch_id: '' },
    operator: { full_name: '', position: '', national_id_type: 'kebele_id', id_number: '', date_of_birth: '', mobile_number: '' },
  }
}
</script>

<style scoped>
.doc-requirements-carousel {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.doc-requirements-track {
  display: flex;
  gap: 0.75rem;
  overflow-x: auto;
  scroll-snap-type: x mandatory;
  flex: 1;
  padding: 0.25rem 0;
  scrollbar-width: thin;
}

.doc-requirement-card {
  flex: 0 0 260px;
  scroll-snap-align: start;
  background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%);
  border: 1px solid #f9a8d4;
  border-radius: 0.75rem;
  padding: 1rem 1.1rem;
  min-height: 100px;
}

.doc-requirement-num {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 1.5rem;
  height: 1.5rem;
  border-radius: 50%;
  background: #7c3aed;
  color: #fff;
  font-size: 0.75rem;
  font-weight: 700;
  margin-bottom: 0.5rem;
}

.doc-carousel-btn {
  flex-shrink: 0;
  width: 2.25rem;
  height: 2.25rem;
  border-radius: 50%;
  border: none;
  background: #7c3aed;
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
}
</style>
