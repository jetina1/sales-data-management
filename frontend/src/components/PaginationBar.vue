<template>
  <nav v-if="meta?.last_page > 1" class="d-flex justify-content-between align-items-center mt-3">
    <small class="text-muted">
      Page {{ meta.current_page }} of {{ meta.last_page }} ({{ meta.total }} total)
    </small>
    <ul class="pagination pagination-sm mb-0">
      <li class="page-item" :class="{ disabled: !links.prev }">
        <button class="page-link" @click="$emit('page', meta.current_page - 1)">Prev</button>
      </li>
      <li class="page-item" :class="{ disabled: !links.next }">
        <button class="page-link" @click="$emit('page', meta.current_page + 1)">Next</button>
      </li>
    </ul>
  </nav>
</template>

<script setup>
defineProps({
  meta: { type: Object, default: null },
  links: { type: Object, default: () => ({}) },
})
defineEmits(['page'])
</script>
