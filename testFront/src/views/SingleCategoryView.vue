<template>
  <div class="min-h-screen bg-black text-white font-inter selection:bg-purple-500/30 selection:text-purple-200">
    <!-- Navbar (Simplified) -->
    <nav class="fixed top-0 w-full z-50 backdrop-blur-md bg-black/50 border-b border-white/10">
      <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
        <RouterLink to="/" class="text-2xl font-black tracking-tighter text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-400 font-outfit">
          Mishkat<span class="text-purple-500">Nour.</span>
        </RouterLink>
        <button @click="goBack" class="text-sm font-medium text-gray-400 hover:text-white transition-colors flex items-center gap-2">
           ← Back to Shop
        </button>
      </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 pt-32 pb-20">
      <!-- Loading State -->
      <div v-if="loading" class="space-y-4">
        <div class="h-40 bg-white/5 rounded-3xl animate-pulse"></div>
      </div>

      <!-- Error State -->
      <div v-else-if="error" class="flex flex-col items-center justify-center h-40 bg-white/5 rounded-3xl border border-white/5 text-center mt-10">
        <p class="text-red-400">{{ error }}</p>
      </div>

      <!-- Category Content -->
      <div v-else-if="category">
        <!-- Category Header -->
        <div class="relative bg-gradient-to-r from-purple-900/40 to-pink-900/40 border border-white/10 overflow-hidden rounded-3xl p-12 mb-16 shadow-2xl text-center">
          <div class="absolute inset-0 bg-black/40 backdrop-blur-sm"></div>
          <div class="relative z-10">
            <h1 class="text-5xl font-black font-outfit mb-4">{{ category.name }}</h1>
            <p v-if="category.description" class="text-gray-300 max-w-2xl mx-auto mb-6">{{ category.description }}</p>
            <div class="inline-flex px-4 py-2 border border-purple-500/30 bg-purple-500/10 rounded-full text-purple-300 font-bold uppercase tracking-widest text-sm">
              {{ productCount }} Items
            </div>
          </div>
        </div>

        <!-- Products Grid -->
        <div v-if="products.length > 0">
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 products-grid">
            <ProductCard
              v-for="product in products"
              :key="product.id"
              :product="product"
            />
          </div>

          <BasePagination v-if="!loading && products.length > 0" :meta="meta" @change="handlePageChange" />
        </div>

        <!-- Empty State -->
        <div v-else class="text-center py-20 bg-white/5 rounded-3xl border border-white/10">
          <p class="text-gray-400 text-lg">No products found in this category.</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { getCategoryById } from '@/services/category.service'
import { getProducts } from '@/services/product.service'
import type { Category } from '@/types/category'
import type { Product } from '@/types/product'
import ProductCard from '@/components/ProductCard.vue'
import BasePagination from '@/components/BasePagination.vue'

const route = useRoute()
const router = useRouter()
const category = ref<Category | null>(null)
const products = ref<Product[]>([])
const meta = ref<any>(null)
const loading = ref(true)
const error = ref('')

const loadProducts = async (page = 1) => {
  try {
    const productsRes = await getProducts({
      'filter[category_id]': Number(route.params.id),
      include: 'category',
      per_page: 9,
      page
    })
    products.value = productsRes.data.data
    meta.value = productsRes.data.meta
  } catch (err) {
    console.error(err)
  }
}

onMounted(async () => {
  try {
    const categoryRes = await getCategoryById(Number(route.params.id))
    category.value = categoryRes.data.data
    
    await loadProducts()
  } catch (err: any) {
    error.value = 'حدث خطأ في تحميل القسم'
    console.error(err)
  } finally {
    loading.value = false
  }
})

const handlePageChange = (page: number) => {
  loadProducts(page)
  window.scrollTo({ top: 0, behavior: 'smooth' })
}

const goBack = () => {
  router.back()
}

const productCount = computed(() => meta.value?.total || products.value.length)
</script>

<style scoped>
.font-outfit {
  font-family: 'Outfit', sans-serif;
}
.font-inter {
  font-family: 'Inter', sans-serif;
}
</style>
