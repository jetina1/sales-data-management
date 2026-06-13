import { useEffect, useState } from 'react'
import { useForm } from 'react-hook-form'
import { zodResolver } from '@hookform/resolvers/zod'
import { Link, useNavigate } from 'react-router-dom'
import api from '@/api/client'
import { DocumentUpload } from '@/components/DocumentUpload'
import { FormField, FormSelect } from '@/components/FormField'
import { useGeography } from '@/hooks/useGeography'
import {
  companyBusinessTypes,
  companyDocTypes,
  defaultMerchantValues,
  mandatoryDocTypes,
  merchantFormSchema,
  type DocType,
  type MerchantFormValues,
} from '@/schemas/merchantSchema'

interface Lookup {
  id: number
  name: string
}

interface BusinessTypeOption {
  value: string
  label: string
}

const DOC_LABELS: Record<DocType, string> = {
  trade_license: 'Renewed Trade License *',
  tin_certificate: 'TIN Certificate *',
  identification_card: 'Valid Identification Card *',
  passport_photo_1: 'Passport Photo 1 *',
  passport_photo_2: 'Passport Photo 2 *',
  bank_account_proof: 'CBE Bank Account Proof *',
  memorandum_of_association: 'Memorandum of Association',
  articles_of_association: 'Articles of Association',
  official_request_letter: 'Official Request Letter',
}

const STEPS = ['Business', 'Address', 'Banking', 'Operator', 'Documents'] as const

export default function MerchantRegistrationPage() {
  const navigate = useNavigate()
  const [step, setStep] = useState(0)
  const [sectors, setSectors] = useState<Lookup[]>([])
  const [branches, setBranches] = useState<Lookup[]>([])
  const [businessTypes, setBusinessTypes] = useState<BusinessTypeOption[]>([])
  const [documents, setDocuments] = useState<Partial<Record<DocType, File>>>({})
  const [docErrors, setDocErrors] = useState<string[]>([])
  const [apiError, setApiError] = useState<string | null>(null)
  const [success, setSuccess] = useState<{ application_id: string } | null>(null)

  const { regions, zones, districts, kebeles, loadRegions, loadZones, loadDistricts, loadKebeles } =
    useGeography()

  const {
    register,
    handleSubmit,
    watch,
    setValue,
    trigger,
    formState: { errors, isSubmitting },
  } = useForm<MerchantFormValues>({
    resolver: zodResolver(merchantFormSchema),
    defaultValues: defaultMerchantValues,
  })

  const businessType = watch('business_type')
  const regionId = watch('address.region_id')
  const zoneId = watch('address.zone_id')
  const districtId = watch('address.district_id')
  const needsCompanyDocs = companyBusinessTypes.includes(businessType)

  useEffect(() => {
    const loadLookups = async () => {
      try {
        await loadRegions()
        const [sectorsRes, branchesRes, optionsRes] = await Promise.all([
          api.get('/lookup/sectors'),
          api.get('/lookup/branches'),
          api.get('/merchants/options'),
        ])
        setSectors(sectorsRes.data)
        setBranches(branchesRes.data)
        setBusinessTypes(optionsRes.data.business_types ?? [])
      } catch (e) {
        setApiError(extractError(e))
      }
    }
    loadLookups()
  }, [loadRegions])

  useEffect(() => {
    if (regionId) loadZones(Number(regionId))
  }, [regionId, loadZones])

  useEffect(() => {
    if (zoneId) loadDistricts(Number(zoneId))
  }, [zoneId, loadDistricts])

  useEffect(() => {
    if (districtId) loadKebeles(Number(districtId))
  }, [districtId, loadKebeles])

  const validateDocuments = (): boolean => {
    const missing: string[] = []
    const required: DocType[] = [
      ...mandatoryDocTypes,
      ...(needsCompanyDocs ? companyDocTypes : []),
    ]
    for (const type of required) {
      if (!documents[type]) missing.push(DOC_LABELS[type])
    }
    setDocErrors(missing)
    return missing.length === 0
  }

  const buildFormData = (data: MerchantFormValues, submit: boolean) => {
    const fd = new FormData()
    fd.append('registered_trade_name', data.registered_trade_name)
    fd.append('business_type', data.business_type)
    if (data.business_sector_id) fd.append('business_sector_id', String(data.business_sector_id))
    fd.append('trade_license_number', data.trade_license_number)
    fd.append('trade_license_expiry', data.trade_license_expiry)
    fd.append('tin_number', data.tin_number)
    fd.append('msisdn', data.msisdn)
    if (data.alternative_phone) fd.append('alternative_phone', data.alternative_phone)
    if (data.email) fd.append('email', data.email)

    Object.entries(data.address).forEach(([k, v]) => {
      if (v != null && v !== '' && v !== 0) fd.append(`address[${k}]`, String(v))
    })
    Object.entries(data.bank_account).forEach(([k, v]) => {
      fd.append(`bank_account[${k}]`, String(v))
    })
    Object.entries(data.operator).forEach(([k, v]) => {
      fd.append(`operator[${k}]`, String(v))
    })

    Object.entries(documents).forEach(([type, file]) => {
      if (file) fd.append(`documents[${type}]`, file)
    })

    if (submit) fd.append('submit', '1')
    return fd
  }

  const stepFields: string[][] = [
    ['registered_trade_name', 'business_type', 'trade_license_number', 'trade_license_expiry', 'tin_number', 'msisdn', 'email'],
    ['address.region_id', 'address.zone_id', 'address.district_id'],
    ['bank_account.account_name', 'bank_account.account_number', 'bank_account.branch_id'],
    ['operator.full_name', 'operator.position', 'operator.national_id_type', 'operator.id_number', 'operator.date_of_birth', 'operator.mobile_number'],
  ]

  const nextStep = async () => {
    setApiError(null)
    const fields = stepFields[step]
    const valid = await trigger(fields as Parameters<typeof trigger>[0])
    if (!valid) {
      setApiError('Please complete all required fields on this step before continuing.')
      return
    }
    setStep((s) => Math.min(s + 1, STEPS.length - 1))
  }

  const onSaveDraft = handleSubmit(async (data) => {
    setApiError(null)
    try {
      const fd = buildFormData(data, false)
      const { data: res } = await api.post('/merchants', fd, {
        headers: { 'Content-Type': 'multipart/form-data' },
      })
      navigate(`/merchants/${res.data?.id ?? res.id}`)
    } catch (e: unknown) {
      setApiError(extractError(e))
    }
  })

  const onSubmit = handleSubmit(async (data) => {
    setApiError(null)
    if (!validateDocuments()) {
      setStep(4)
      return
    }
    try {
      const fd = buildFormData(data, true)
      const { data: res } = await api.post('/merchants', fd, {
        headers: { 'Content-Type': 'multipart/form-data' },
      })
      const merchant = res.data ?? res
      setSuccess({ application_id: merchant.application_id })
    } catch (e: unknown) {
      setApiError(extractError(e))
    }
  })

  if (success) {
    return (
      <div className="max-w-lg mx-auto section-card text-center mt-12">
        <div className="text-5xl mb-4">✓</div>
        <h2 className="text-xl font-bold text-cbe-purple">Merchant Registered Successfully</h2>
        <p className="text-gray-600 mt-2">Application ID</p>
        <p className="text-2xl font-mono font-bold text-cbe-gold mt-1">{success.application_id}</p>
        <p className="text-sm text-gray-500 mt-4">Status: Submitted — awaiting supervisor review</p>
        <div className="flex gap-3 justify-center mt-6">
          <Link to="/merchants/register" className="btn-primary" onClick={() => window.location.reload()}>
            Register Another
          </Link>
          <Link to="/merchants" className="btn-secondary">
            View Applications
          </Link>
        </div>
      </div>
    )
  }

  return (
    <div className="max-w-4xl mx-auto">
      <div className="mb-6">
        <h1 className="text-2xl font-bold text-cbe-dark">Arcane Merchant Registration</h1>
        <p className="text-gray-600 text-sm mt-1">Complete all sections to register a new merchant</p>
      </div>

      <div className="flex gap-1 mb-6 overflow-x-auto">
        {STEPS.map((label, i) => (
          <button
            key={label}
            type="button"
            onClick={() => i < step && setStep(i)}
            className={`flex-1 min-w-[80px] py-2 text-xs font-medium rounded-lg transition ${
              i === step
                ? 'bg-cbe-purple text-white'
                : i < step
                  ? 'bg-purple-100 text-cbe-purple'
                  : 'bg-gray-100 text-gray-500'
            }`}
          >
            {i + 1}. {label}
          </button>
        ))}
      </div>

      {apiError && (
        <div className="mb-4 rounded-lg bg-red-50 border border-red-200 p-3 text-sm text-red-700">
          {apiError}
        </div>
      )}

      <form noValidate onSubmit={onSubmit}>
        {step === 0 && (
          <div className="section-card space-y-4">
            <h2 className="text-lg font-semibold text-cbe-purple border-b pb-2">Business Details</h2>
            <div className="grid md:grid-cols-2 gap-4">
              <FormField
                label="Registered Trade Name *"
                {...register('registered_trade_name')}
                error={errors.registered_trade_name?.message}
              />
              <FormSelect
                label="Business Type *"
                {...register('business_type')}
                error={errors.business_type?.message}
              >
                {businessTypes.map((t) => (
                  <option key={t.value} value={t.value}>
                    {t.label}
                  </option>
                ))}
              </FormSelect>
              <FormSelect label="Business Sector" {...register('business_sector_id')}>
                <option value="">Select sector</option>
                {sectors.map((s) => (
                  <option key={s.id} value={s.id}>
                    {s.name}
                  </option>
                ))}
              </FormSelect>
              <FormField
                label="Trade License Number *"
                {...register('trade_license_number')}
                error={errors.trade_license_number?.message}
              />
              <FormField
                label="Trade License Expiry *"
                type="date"
                {...register('trade_license_expiry')}
                error={errors.trade_license_expiry?.message}
              />
              <FormField
                label="TIN Number *"
                {...register('tin_number')}
                error={errors.tin_number?.message}
              />
            </div>
            <h3 className="font-medium text-gray-800 pt-2">Contact Information</h3>
            <p className="text-xs text-gray-500">Mobile number becomes Merchant MSISDN</p>
            <div className="grid md:grid-cols-3 gap-4">
              <FormField
                label="Mobile Number (MSISDN) *"
                placeholder="0911234567"
                {...register('msisdn')}
                error={errors.msisdn?.message}
              />
              <FormField
                label="Alternative Phone"
                {...register('alternative_phone')}
              />
              <FormField
                label="Email Address"
                type="email"
                {...register('email')}
                error={errors.email?.message}
              />
            </div>
          </div>
        )}

        {step === 1 && (
          <div className="section-card space-y-4">
            <h2 className="text-lg font-semibold text-cbe-purple border-b pb-2">Physical Address</h2>
            <div className="grid md:grid-cols-2 gap-4">
              <FormSelect
                label="Region *"
                {...register('address.region_id', {
                  onChange: (e) => {
                    setValue('address.zone_id', 0)
                    setValue('address.district_id', 0)
                    setValue('address.kebele_id', null)
                    loadZones(Number(e.target.value))
                  },
                })}
                error={errors.address?.region_id?.message}
              >
                <option value={0}>Select region</option>
                {regions.map((r) => (
                  <option key={r.id} value={r.id}>
                    {r.name}
                  </option>
                ))}
              </FormSelect>
              <FormSelect
                label="Zone / Sub-City *"
                {...register('address.zone_id', {
                  onChange: (e) => {
                    setValue('address.district_id', 0)
                    setValue('address.kebele_id', null)
                    loadDistricts(Number(e.target.value))
                  },
                })}
                error={errors.address?.zone_id?.message}
              >
                <option value={0}>Select zone</option>
                {zones.map((z) => (
                  <option key={z.id} value={z.id}>
                    {z.name}
                  </option>
                ))}
              </FormSelect>
              <FormSelect
                label="Woreda *"
                {...register('address.district_id', {
                  onChange: (e) => {
                    setValue('address.kebele_id', null)
                    loadKebeles(Number(e.target.value))
                  },
                })}
                error={errors.address?.district_id?.message}
              >
                <option value={0}>Select woreda</option>
                {districts.map((d) => (
                  <option key={d.id} value={d.id}>
                    {d.name}
                  </option>
                ))}
              </FormSelect>
              <FormSelect label="Kebele" {...register('address.kebele_id')}>
                <option value="">Optional</option>
                {kebeles.map((k) => (
                  <option key={k.id} value={k.id}>
                    {k.name}
                  </option>
                ))}
              </FormSelect>
              <FormField label="House Number" {...register('address.house_number')} />
              <FormField label="Landmark" {...register('address.landmark')} />
            </div>
          </div>
        )}

        {step === 2 && (
          <div className="section-card space-y-4">
            <h2 className="text-lg font-semibold text-cbe-purple border-b pb-2">Banking Details</h2>
            <div className="grid md:grid-cols-2 gap-4">
              <FormField
                label="CBE Account Name *"
                {...register('bank_account.account_name')}
                error={errors.bank_account?.account_name?.message}
              />
              <FormField
                label="CBE Account Number *"
                {...register('bank_account.account_number')}
                error={errors.bank_account?.account_number?.message}
              />
              <FormSelect
                label="Branch Name *"
                {...register('bank_account.branch_id')}
                error={errors.bank_account?.branch_id?.message}
              >
                <option value={0}>Select branch</option>
                {branches.map((b) => (
                  <option key={b.id} value={b.id}>
                    {b.name}
                  </option>
                ))}
              </FormSelect>
            </div>
          </div>
        )}

        {step === 3 && (
          <div className="section-card space-y-4">
            <h2 className="text-lg font-semibold text-cbe-purple border-b pb-2">Operator Information</h2>
            <div className="grid md:grid-cols-2 gap-4">
              <FormField
                label="Full Name *"
                {...register('operator.full_name')}
                error={errors.operator?.full_name?.message}
              />
              <FormField
                label="Position *"
                {...register('operator.position')}
                error={errors.operator?.position?.message}
              />
              <FormSelect
                label="National ID Type *"
                {...register('operator.national_id_type')}
                error={errors.operator?.national_id_type?.message}
              >
                <option value="kebele_id">Kebele ID</option>
                <option value="passport">Passport</option>
                <option value="driver_license">Driver License</option>
              </FormSelect>
              <FormField
                label="ID Number *"
                {...register('operator.id_number')}
                error={errors.operator?.id_number?.message}
              />
              <FormField
                label="Date of Birth *"
                type="date"
                {...register('operator.date_of_birth')}
                error={errors.operator?.date_of_birth?.message}
              />
              <FormField
                label="Mobile Number *"
                {...register('operator.mobile_number')}
                error={errors.operator?.mobile_number?.message}
              />
            </div>
          </div>
        )}

        {step === 4 && (
          <div className="section-card space-y-4">
            <h2 className="text-lg font-semibold text-cbe-purple border-b pb-2">Document Upload</h2>
            <p className="text-sm text-gray-600">Upload mandatory documents. PDF or images up to 5MB.</p>
            {docErrors.length > 0 && (
              <div className="rounded-lg bg-amber-50 border border-amber-200 p-3 text-sm">
                <p className="font-medium">Missing documents:</p>
                <ul className="list-disc ml-4 mt-1">
                  {docErrors.map((d) => (
                    <li key={d}>{d}</li>
                  ))}
                </ul>
              </div>
            )}
            <div className="grid md:grid-cols-2 gap-4">
              {mandatoryDocTypes.map((type) => (
                <DocumentUpload
                  key={type}
                  docType={type}
                  label={DOC_LABELS[type]}
                  file={documents[type]}
                  onChange={(f) => setDocuments((prev) => ({ ...prev, [type]: f ?? undefined }))}
                />
              ))}
            </div>
            {needsCompanyDocs && (
              <>
                <h3 className="font-medium text-gray-800 pt-2">
                  Additional documents (Share Company / Partnership / NGO)
                </h3>
                <div className="grid md:grid-cols-2 gap-4">
                  {companyDocTypes.map((type) => (
                    <DocumentUpload
                      key={type}
                      docType={type}
                      label={DOC_LABELS[type] + ' *'}
                      file={documents[type]}
                      onChange={(f) => setDocuments((prev) => ({ ...prev, [type]: f ?? undefined }))}
                    />
                  ))}
                </div>
              </>
            )}
          </div>
        )}

        <div className="flex justify-between mt-6">
          <button
            type="button"
            className="btn-secondary"
            disabled={step === 0}
            onClick={() => setStep((s) => s - 1)}
          >
            Back
          </button>
          <div className="flex gap-2">
            {step < STEPS.length - 1 ? (
              <button type="button" className="btn-primary" onClick={nextStep}>
                Next
              </button>
            ) : (
              <>
                <button type="button" className="btn-secondary" disabled={isSubmitting} onClick={onSaveDraft}>
                  Save as Draft
                </button>
                <button type="submit" className="btn-primary" disabled={isSubmitting}>
                  {isSubmitting ? 'Submitting…' : 'Submit Application'}
                </button>
              </>
            )}
          </div>
        </div>
      </form>
    </div>
  )
}

function extractError(e: unknown): string {
  if (typeof e === 'object' && e !== null && 'response' in e) {
    const res = (e as { response?: { data?: { message?: string; errors?: Record<string, string[]> } } }).response
    if (res?.data?.message) return res.data.message
    if (res?.data?.errors) {
      return Object.values(res.data.errors).flat().join(' ')
    }
  }
  return 'Registration failed. Please check your entries and try again.'
}
