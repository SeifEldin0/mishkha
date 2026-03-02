<script setup lang="ts">
import type { Product } from '@/types/product'
import { RouterLink } from 'vue-router'

defineProps<{ product: Product }>()
</script>

<template>
  <RouterLink
    :to="{ name: 'product', params: { id: product.id } }"
    class="group bg-white rounded-lg shadow-lg hover:shadow-xl transition-shadow overflow-hidden hover:scale-105 duration-300 cursor-pointer block"
  >
    <!-- Image -->
    <div class="h-48 bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center group-hover:from-blue-200 group-hover:to-purple-200 transition-colors">
      <div class="text-center">
        <div class="text-5xl mb-2">📦</div>
      </div>
    </div>

    <!-- Content -->
    <div class="p-4 space-y-3">
      <!-- Name -->
      <h3 class="font-bold text-gray-900 group-hover:text-blue-600 transition-colors line-clamp-2">
        {{ product.name }}
      </h3>

      <!-- Category -->
      <div v-if="product.category" class="text-sm text-gray-600">
        <span class="inline-block px-2 py-1 bg-blue-50 text-blue-600 rounded">
          {{ product.category.name }}
        </span>
      </div>

      <!-- Price -->
      <div class="flex items-baseline gap-2 pt-2 border-t border-gray-200">
        <span class="text-2xl font-bold text-blue-600">{{ product.price }}</span>
        <span class="text-gray-600">ر.س</span>
      </div>

      <!-- Action Button -->
      <button
        class="w-full mt-2 bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700 transition-colors"
        @click.prevent
      >
        عرض التفاصيل
      </button>
    </div>
  </RouterLink>
</template>
