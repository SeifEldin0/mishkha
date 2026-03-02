<script setup lang="ts">
import { defineEmits, ref } from 'vue'

const emit = defineEmits(['filter'])

const categoryId = ref<number | null>(null)
const minPrice = ref<number | null>(null)
const maxPrice = ref<number | null>(null)

const applyFilters = () => {
  const filters: any = { include: 'category' }

  if (categoryId.value)
    filters['filter[category_id]'] = categoryId.value

  if (minPrice.value)
    filters['filter[min_price]'] = minPrice.value

  if (maxPrice.value)
    filters['filter[max_price]'] = maxPrice.value

  emit('filter', filters)
}
</script>

<template>
  <div class="bg-white p-4 rounded-lg shadow-sm flex gap-4">
    <input type="number" v-model="minPrice" placeholder="Min"
           class="border p-2 rounded w-32"/>
    <input type="number" v-model="maxPrice" placeholder="Max"
           class="border p-2 rounded w-32"/>
    <button @click="applyFilters"
            class="bg-black text-white px-4 rounded">
      Apply
    </button>
  </div>
</template>