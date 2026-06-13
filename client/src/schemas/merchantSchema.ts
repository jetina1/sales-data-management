import { z } from 'zod'

const phoneRegex = /^(\+251|0)?9\d{8}$/

export const merchantFormSchema = z.object({
  registered_trade_name: z.string().min(2, 'Trade name is required'),
  business_type: z.enum([
    'sole_proprietorship',
    'partnership',
    'share_company',
    'ngo',
    'cooperative',
    'other',
  ]),
  business_sector_id: z.coerce.number().optional().nullable(),
  trade_license_number: z.string().min(1, 'Trade license number is required'),
  trade_license_expiry: z.string().min(1, 'Expiry date is required'),
  tin_number: z.string().min(5, 'TIN number is required'),
  msisdn: z.string().regex(phoneRegex, 'Enter valid Ethiopian mobile (e.g. 0911234567)'),
  alternative_phone: z.string().optional().or(z.literal('')),
  email: z.string().email('Invalid email').optional().or(z.literal('')),

  address: z.object({
    region_id: z.coerce.number().min(1, 'Region is required'),
    zone_id: z.coerce.number().min(1, 'Zone is required'),
    district_id: z.coerce.number().min(1, 'Woreda is required'),
    kebele_id: z.coerce.number().optional().nullable(),
    house_number: z.string().optional(),
    landmark: z.string().optional(),
  }),

  bank_account: z.object({
    account_name: z.string().min(2, 'Account name is required'),
    account_number: z.string().min(10, 'Account number is required'),
    branch_id: z.coerce.number().min(1, 'Branch is required'),
  }),

  operator: z.object({
    full_name: z.string().min(2, 'Operator name is required'),
    position: z.string().min(1, 'Position is required'),
    national_id_type: z.enum(['kebele_id', 'passport', 'driver_license']),
    id_number: z.string().min(1, 'ID number is required'),
    date_of_birth: z.string().min(1, 'Date of birth is required'),
    mobile_number: z.string().regex(phoneRegex, 'Enter valid mobile number'),
  }),
})

export type MerchantFormValues = z.infer<typeof merchantFormSchema>

export const defaultMerchantValues: MerchantFormValues = {
  registered_trade_name: '',
  business_type: 'sole_proprietorship',
  business_sector_id: null,
  trade_license_number: '',
  trade_license_expiry: '',
  tin_number: '',
  msisdn: '',
  alternative_phone: '',
  email: '',
  address: {
    region_id: 0,
    zone_id: 0,
    district_id: 0,
    kebele_id: null,
    house_number: '',
    landmark: '',
  },
  bank_account: {
    account_name: '',
    account_number: '',
    branch_id: 0,
  },
  operator: {
    full_name: '',
    position: '',
    national_id_type: 'kebele_id',
    id_number: '',
    date_of_birth: '',
    mobile_number: '',
  },
}

export const companyBusinessTypes = ['partnership', 'share_company', 'ngo']

export const mandatoryDocTypes = [
  'trade_license',
  'tin_certificate',
  'identification_card',
] as const

export const companyDocTypes = [
  'memorandum_of_association',
  'articles_of_association',
  'board_resolution',
] as const

export const optionalDocTypes = [
  'passport_photo_1',
  'passport_photo_2',
  'bank_account_proof',
  'official_request_letter',
] as const

export type DocType =
  | (typeof mandatoryDocTypes)[number]
  | (typeof companyDocTypes)[number]
  | (typeof optionalDocTypes)[number]
