(() => {
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content
  const indicator = document.getElementById('draft-save-indicator')
  const forms = document.querySelectorAll('[data-registration-form]')

  if (!forms.length || !csrf) {
    return
  }

  forms.forEach((form) => {
    const draftInput = form.querySelector('[data-draft-id]')
    const submitButton = form.querySelector('[data-submit-button]')
    const draftUrl = form.dataset.draftUrl
    let dirty = false
    let saving = false
    let timer = null

    const defaults = snapshot(form)

    const markDirty = () => {
      if (form.dataset.submitting === '1') {
        return
      }
      dirty = hasChanges(form, defaults)
    }

    form.addEventListener('input', markDirty)
    form.addEventListener('change', markDirty)

    form.addEventListener('submit', () => {
      form.dataset.submitting = '1'
      dirty = false
    })

    const scheduleSave = () => {
      if (!dirty || saving || form.dataset.submitting === '1') {
        return
      }

      clearTimeout(timer)
      timer = setTimeout(saveDraft, 1500)
    }

    form.addEventListener('input', scheduleSave)
    form.addEventListener('change', scheduleSave)

    const saveDraft = async ({ useBeacon = false } = {}) => {
      if (!dirty || saving || form.dataset.submitting === '1' || !hasChanges(form, defaults)) {
        return
      }

      const payload = new FormData(form)
      payload.append('autosave', '1')

      if (useBeacon && navigator.sendBeacon) {
        payload.append('_token', csrf)
        navigator.sendBeacon(draftUrl, payload)
        dirty = false
        return
      }

      saving = true

      try {
        const response = await fetch(draftUrl, {
          method: 'POST',
          headers: {
            Accept: 'application/json',
            'X-CSRF-TOKEN': csrf,
            'X-Requested-With': 'XMLHttpRequest',
          },
          body: payload,
          credentials: 'same-origin',
        })

        if (!response.ok) {
          return
        }

        const data = await response.json()
        if (data.id && draftInput) {
          draftInput.value = data.id
        }

        dirty = false
        Object.assign(defaults, snapshot(form))

        if (indicator) {
          indicator.classList.remove('d-none')
        }
      } catch (error) {
        // Ignore network errors during background save.
      } finally {
        saving = false
      }
    }

    document.addEventListener('visibilitychange', () => {
      if (document.visibilityState === 'hidden') {
        saveDraft({ useBeacon: true })
      }
    })

    window.addEventListener('pagehide', () => {
      saveDraft({ useBeacon: true })
    })

    if (submitButton) {
      submitButton.addEventListener('click', () => {
        form.dataset.submitting = '1'
      })
    }
  })

  function snapshot(form) {
    const values = {}
    form.querySelectorAll('input, select, textarea').forEach((field) => {
      if (!field.name || field.type === 'file' || field.type === 'hidden') {
        return
      }
      values[field.name] = field.value
    })
    return values
  }

  function hasChanges(form, defaults) {
    let changed = false

    form.querySelectorAll('input, select, textarea').forEach((field) => {
      if (!field.name || field.type === 'hidden') {
        return
      }

      if (field.type === 'file') {
        if (field.files?.length) {
          changed = true
        }
        return
      }

      const baseline = defaults[field.name] ?? ''
      if ((field.value ?? '') !== baseline) {
        changed = true
      }
    })

    return changed
  }
})()
