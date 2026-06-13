<template>
  <div class="copy-field mb-3">
    <label class="form-label small text-muted mb-1">{{ label }}</label>
    <div class="input-group input-group-sm">
      <input
        type="text"
        class="form-control copy-field-input"
        :value="displayValue"
        readonly
        @focus="$event.target.select()"
      />
      <button
        type="button"
        class="btn btn-outline-secondary"
        :disabled="!hasValue"
        title="Copy to clipboard"
        @click="copy"
      >
        <i :class="copied ? 'bi bi-check2 text-success' : 'bi bi-clipboard'"></i>
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const props = defineProps({
  label: { type: String, required: true },
  value: { type: [String, Number], default: '' },
})

const copied = ref(false)

const displayValue = computed(() => {
  const v = props.value
  if (v === null || v === undefined || v === '') return '—'
  return String(v)
})

const hasValue = computed(() => displayValue.value !== '—')

async function copy() {
  if (!hasValue.value) return
  try {
    await navigator.clipboard.writeText(displayValue.value)
  } catch {
    /* fallback handled by readonly select on focus */
  }
  copied.value = true
  setTimeout(() => { copied.value = false }, 1200)
}
</script>

<style scoped>
.copy-field-input {
  background: #f8fafc;
  cursor: text;
  user-select: all;
}
</style>
