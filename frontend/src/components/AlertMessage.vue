<template>
  <div v-if="message" class="alert alert-dismissible fade show" :class="`alert-${type}`">
    {{ message }}
    <button type="button" class="btn-close" @click="$emit('close')"></button>
  </div>
</template>

<script setup>
defineProps({
  message: { type: String, default: '' },
  type: { type: String, default: 'success' },
})
defineEmits(['close'])
</script>
