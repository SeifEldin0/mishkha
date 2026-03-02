<template>
  <div class="filter-panel bg-white/5 backdrop-blur-3xl border border-white/10 rounded-3xl p-6 lg:w-80 flex flex-col gap-6 shadow-2xl sticky top-24">
    <h2 class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-purple-400 to-pink-500 font-outfit">Filters</h2>
    
    <!-- Category Filter -->
    <div class="space-y-3">
      <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-widest">Categories</h3>
      <div v-if="loadingCategories" class="flex items-center gap-2">
        <div class="w-4 h-4 border-2 border-purple-500 border-t-transparent rounded-full animate-spin"></div>
        <span class="text-xs text-gray-500">Loading...</span>
      </div>
      <div v-else class="flex flex-col gap-2">
        <label class="flex items-center gap-3 cursor-pointer group">
          <input
            type="radio"
            name="category"
            :value="null"
            v-model="filters.category_id"
            class="text-purple-500 focus:ring-purple-500 bg-gray-900 border-gray-600 form-radio focus:ring-offset-gray-900 transition-all duration-300"
          />
          <span class="text-gray-300 group-hover:text-white transition-colors">All Categories</span>
        </label>
        <label
          v-for="cat in categories"
          :key="cat.id"
          class="flex items-center gap-3 cursor-pointer group"
        >
          <input
            type="radio"
            name="category"
            :value="cat.id"
            v-model="filters.category_id"
            class="text-purple-500 focus:ring-purple-500 bg-gray-900 border-gray-600 form-radio focus:ring-offset-gray-900 transition-all duration-300"
          />
          <span class="text-gray-300 group-hover:text-white transition-colors">{{ cat.name }}</span>
        </label>
      </div>
    </div>

    <hr class="border-white/10" />

    <!-- Price Filter -->
    <div class="space-y-3">
      <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-widest">Price Range</h3>
      <div class="flex flex-col gap-4">
        <div class="relative">
          <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">$</span>
          <input
            type="number"
            v-model="filters.min_price"
            placeholder="Min Price"
            class="w-full bg-gray-900/50 border border-white/10 rounded-xl pl-8 pr-4 py-2 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all font-inter"
          />
        </div>
        <div class="relative">
          <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">$</span>
          <input
            type="number"
            v-model="filters.max_price"
            placeholder="Max Price"
            class="w-full bg-gray-900/50 border border-white/10 rounded-xl pl-8 pr-4 py-2 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all font-inter"
          />
        </div>
      </div>
    </div>

    <hr class="border-white/10" />

    <!-- Sort Selector -->
    <div class="space-y-3">
      <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-widest">Sort By</h3>
      <select
        v-model="filters.sort"
        class="w-full bg-gray-900/50 border border-white/10 rounded-xl px-4 py-3 text-white appearance-none focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all cursor-pointer font-inter"
      >
        <option value="">Default Sorting</option>
        <option value="-price">Price: High to Low</option>
        <option value="price">Price: Low to High</option>
        <option value="-created_at">Newest Arrivals</option>
      </select>
    </div>

    <!-- Apply Button -->
    <button
      @click="applyFilters"
      class="mt-4 w-full py-3 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-500 hover:to-pink-500 text-white rounded-xl font-bold font-inter shadow-[0_0_20px_rgba(168,85,247,0.4)] hover:shadow-[0_0_30px_rgba(236,72,153,0.6)] hover:-translate-y-1 transition-all duration-300"
    >
      Apply Filters
    </button>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useCategories } from '@/composables/useCategories'

const { categories, fetchCategories, loading: loadingCategories } = useCategories()

const filters = ref({
  category_id: null as number | null,
  min_price: null as number | null,
  max_price: null as number | null,
  sort: ''
})

const emit = defineEmits<{
  (e: 'filter', val: any): void
}>()

const applyFilters = () => {
  const output: any = {
    include: 'category' // Ensure category is always included in fetches
  }

  if (filters.value.category_id) {
    output['filter[category_id]'] = filters.value.category_id
  }
  if (filters.value.min_price !== null) {
    output['filter[min_price]'] = filters.value.min_price
  }
  if (filters.value.max_price !== null) {
    output['filter[max_price]'] = filters.value.max_price
  }
  if (filters.value.sort) {
    output['sort'] = filters.value.sort
  }

  emit('filter', output)
}

onMounted(() => {
  fetchCategories()
})
</script>

<style scoped>
.font-outfit {
  font-family: 'Outfit', sans-serif;
}
.font-inter {
  font-family: 'Inter', sans-serif;
}

/* Custom scrollbar for webkit */
::-webkit-scrollbar {
  width: 8px;
}
::-webkit-scrollbar-track {
  background: rgba(255, 255, 255, 0.05);
}
::-webkit-scrollbar-thumb {
  background: rgba(168, 85, 247, 0.5);
  border-radius: 4px;
}
::-webkit-scrollbar-thumb:hover {
  background: rgba(236, 72, 153, 0.8);
}
</style>
