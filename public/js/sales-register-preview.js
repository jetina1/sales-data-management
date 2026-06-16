(() => {
  const firstNameInput = document.getElementById('first_name')
  const phoneInput = document.getElementById('phone')
  const roleInput = document.getElementById('role')
  const usernameField = document.getElementById('generated-username')
  const passwordField = document.getElementById('generated-password')
  const usernamePreview = document.getElementById('preview-username')
  const passwordPreview = document.getElementById('preview-password')
  const usernameRule = document.getElementById('username-rule')

  if (!firstNameInput || !phoneInput) {
    return
  }

  function firstNameKey(value) {
    const letters = (value || '').replace(/[^A-Za-z]/g, '')
    return (letters || 'STAFF').toUpperCase()
  }

  function phoneSuffix(value) {
    const digits = (value || '').replace(/\D+/g, '')
    if (!digits) {
      return '00'
    }
    return digits.slice(-2)
  }

  function generatedUsername() {
    const key = firstNameKey(firstNameInput.value)
    const isAdmin = roleInput?.value === 'admin'

    if (!firstNameInput.value.trim() || !roleInput?.value) {
      return '—'
    }

    return isAdmin ? `${key}AR` : `${key}${phoneSuffix(phoneInput.value)}`
  }

  function generatedPassword() {
    if (!firstNameInput.value.trim()) {
      return '—'
    }

    return `${firstNameKey(firstNameInput.value)}1234`
  }

  function setReadonlyValue(field, value) {
    if (field) {
      field.value = value
    }
  }

  function setPreviewText(element, value) {
    if (element) {
      element.textContent = value
    }
  }

  function updatePreview() {
    const username = generatedUsername()
    const password = generatedPassword()
    const isAdmin = roleInput?.value === 'admin'

    setReadonlyValue(usernameField, username)
    setReadonlyValue(passwordField, password)
    setPreviewText(usernamePreview, username)
    setPreviewText(passwordPreview, password)

    if (usernameRule) {
      usernameRule.textContent = isAdmin
        ? 'Admin username = first name in capitals + AR'
        : 'Sales / area sales manager / data entry username = first name in capitals + last 2 phone digits'
    }
  }

  firstNameInput.addEventListener('input', updatePreview)
  phoneInput.addEventListener('input', updatePreview)
  roleInput?.addEventListener('change', updatePreview)
  updatePreview()
})()
