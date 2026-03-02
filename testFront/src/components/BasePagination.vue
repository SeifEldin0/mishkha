<script setup lang="ts">
defineProps<{ meta: any }>()
defineEmits(['change'])
</script>

<template>
  <div v-if="meta && meta.last_page > 1" class="flex justify-center gap-2 mt-12 w-full">
    <button
      v-for="page in meta.last_page"
      :key="page"
      @click="$emit('change', page)"
      :class="[
        'w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-all shadow-lg border',
        meta.current_page === page 
          ? 'bg-gradient-to-r from-purple-500 to-pink-500 text-white border-transparent' 
          : 'bg-white/5 border-white/10 text-gray-400 hover:text-white hover:bg-white/10'
      ]"
    >
      {{ page }}
    </button>
  </div>
</template>