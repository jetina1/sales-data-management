import { InputHTMLAttributes } from 'react'

interface Props extends InputHTMLAttributes<HTMLInputElement> {
  label: string
  error?: string
}

export function FormField({ label, error, className = '', ...props }: Props) {
  return (
    <div>
      <label className="form-label">{label}</label>
      <input className={`form-input ${className}`} {...props} />
      {error && <p className="form-error">{error}</p>}
    </div>
  )
}

export function FormSelect({
  label,
  error,
  children,
  className = '',
  ...props
}: React.SelectHTMLAttributes<HTMLSelectElement> & { label: string; error?: string }) {
  return (
    <div>
      <label className="form-label">{label}</label>
      <select className={`form-input ${className}`} {...props}>
        {children}
      </select>
      {error && <p className="form-error">{error}</p>}
    </div>
  )
}
