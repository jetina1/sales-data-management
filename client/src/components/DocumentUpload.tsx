import { useRef } from 'react'
import type { DocType } from '@/schemas/merchantSchema'

const ACCEPT = '.jpg,.jpeg,.png,.pdf'
const MAX_MB = 5

interface Props {
  docType: DocType
  label: string
  file?: File | null
  onChange: (file: File | null) => void
  error?: string
}

export function DocumentUpload({ docType, label, file, onChange, error }: Props) {
  const inputRef = useRef<HTMLInputElement>(null)

  const handleFile = (f: File | undefined) => {
    if (!f) return onChange(null)
    const allowed = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf']
    if (!allowed.includes(f.type)) {
      alert('Only JPG, PNG, and PDF files are allowed')
      return
    }
    if (f.size > MAX_MB * 1024 * 1024) {
      alert(`File must be under ${MAX_MB}MB`)
      return
    }
    onChange(f)
  }

  return (
    <div className="rounded-lg border border-dashed border-gray-300 p-4">
      <p className="text-sm font-medium text-gray-800">{label}</p>
      <p className="text-xs text-gray-500 mb-2">PDF or image, max {MAX_MB}MB</p>
      <input
        ref={inputRef}
        type="file"
        accept={ACCEPT}
        className="hidden"
        id={`doc-${docType}`}
        onChange={(e) => handleFile(e.target.files?.[0])}
      />
      <div className="flex flex-wrap items-center gap-2">
        <button
          type="button"
          className="btn-secondary text-xs"
          onClick={() => inputRef.current?.click()}
        >
          {file ? 'Replace file' : 'Choose file'}
        </button>
        {file && (
          <>
            <span className="text-xs text-gray-600 truncate max-w-[180px]">{file.name}</span>
            {file.type.startsWith('image/') && (
              <img
                src={URL.createObjectURL(file)}
                alt="Preview"
                className="h-12 w-12 rounded object-cover border"
              />
            )}
            <button type="button" className="text-xs text-red-600" onClick={() => onChange(null)}>
              Remove
            </button>
          </>
        )}
      </div>
      {error && <p className="form-error">{error}</p>}
    </div>
  )
}
