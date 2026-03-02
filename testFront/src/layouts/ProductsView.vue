<script setup lang="ts">
import { useProducts } from '@/composables/useProducts'
import FiltersPanel from '@/components/FiltersPanel.vue'
import ProductCard from '@/components/ProductCard.vue'

const { products, fetchProducts } = useProducts()

fetchProducts()

const applyFilter = (filters: any) => {
  fetchProducts(filters)
}
</script>

<template>
  <div>
    <FiltersPanel @filter="applyFilter" />

    <div class="grid grid-cols-3 gap-6 mt-6">
      <ProductCard
        v-for="product in products"
        :key="product.id"
        :product="product"
      />
    </div>
  </div>
</template>