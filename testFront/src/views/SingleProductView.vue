<template>
  <div class="min-h-screen bg-black text-white font-inter selection:bg-purple-500/30 selection:text-purple-200">
    <!-- Navbar (Simplified) -->
    <nav class="w-full z-50 backdrop-blur-md bg-black/50 border-b border-white/10">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 h-20 flex items-center justify-between">
        <RouterLink to="/" class="text-xl sm:text-2xl font-black tracking-tighter text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-400 font-outfit">
          Mishkat<span class="text-purple-500">Nour.</span>
        </RouterLink>
        <button @click="goBack" class="text-xs sm:text-sm font-medium text-gray-400 hover:text-white transition-colors flex items-center gap-1 sm:gap-2 whitespace-nowrap">
           ← Back
        </button>
      </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-20">
      <!-- Loading State -->
      <div v-if="loading" class="grid lg:grid-cols-2 gap-16">
        <div class="h-[600px] bg-white/5 rounded-3xl animate-pulse"></div>
        <div class="space-y-6 mt-10">
          <div class="h-12 bg-white/5 rounded-xl animate-pulse w-3/4"></div>
          <div class="h-8 bg-white/5 rounded-xl animate-pulse w-1/4"></div>
          <div class="h-32 bg-white/5 rounded-xl animate-pulse w-full"></div>
        </div>
      </div>

      <!-- Error State -->
      <div v-else-if="error" class="flex flex-col items-center justify-center h-96 bg-white/5 rounded-3xl border border-white/5 text-center px-4">
        <div class="text-4xl mb-4">⚠️</div>
        <p class="text-red-400">{{ error }}</p>
      </div>

      <!-- Product Content -->
      <div v-else-if="product" class="grid lg:grid-cols-2 gap-16 items-center">
        <!-- Image Box -->
        <div class="relative bg-white/5 rounded-3xl overflow-hidden shadow-2xl border border-white/10 aspect-[4/5] flex items-center justify-center">
          <img
            :src="imageUrl"
            :alt="product.name"
            class="w-full h-full object-cover"
          />
          <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
        </div>

        <!-- Info -->
        <div class="space-y-8">
          <div>
            <RouterLink 
              v-if="product.category"
              :to="{ name: 'category', params: { id: product.category.id } }"
              class="inline-flex px-4 py-1.5 bg-gradient-to-r from-purple-500/20 to-pink-500/20 border border-purple-500/30 text-purple-300 rounded-full text-xs font-bold uppercase tracking-widest mb-4 font-inter hover:bg-purple-500/40 transition-colors shadow-[0_0_15px_rgba(168,85,247,0.2)] cursor-pointer"
            >
              📂 {{ product.category.name }}
            </RouterLink>
            <div v-else class="inline-flex px-3 py-1 bg-gray-500/10 border border-gray-500/20 text-gray-400 rounded-full text-xs font-bold uppercase tracking-widest mb-4 font-inter">
              Uncategorized
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black font-outfit tracking-tight mb-4 leading-tight">{{ product.name }}</h1>
            <div class="text-3xl sm:text-4xl font-light text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-500">
              ${{ product.price }}
            </div>
          </div>

          <p class="text-lg text-gray-400 leading-relaxed font-light">
            {{ product.description || "No description available for this luxury item. Discover uncompromised aesthetics with this exclusive piece." }}
          </p>

          <div class="flex flex-col sm:flex-row gap-4 pt-8 border-t border-white/10">
            <button class="flex-1 py-4 bg-white text-black font-bold uppercase tracking-widest text-sm rounded-full hover:shadow-[0_0_30px_rgba(255,255,255,0.3)] transition-all transform hover:-translate-y-1">
              Add to Cart
            </button>
            <button class="px-8 py-4 bg-transparent border border-white/20 text-white font-bold uppercase tracking-widest text-sm rounded-full hover:bg-white/5 transition-all">
              Wishlist
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { getProductById } from '@/services/product.service'
import type { Product } from '@/types/product'

const route = useRoute()
const router = useRouter()
const product = ref<Product | null>(null)
const loading = ref(true)
const error = ref('')

const imageUrl = computed(() => {
  if (!product.value) return ''
  return `https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80&sig=${product.value.id}`
})

onMounted(async () => {
  try {
    const response = await getProductById(Number(route.params.id))
    product.value = response.data.data
  } catch (err: any) {
    error.value = 'حدث خطأ في تحميل المنتج'
    console.error(err)
  } finally {
    loading.value = false
  }
})

const goBack = () => {
  router.back()
}
</script>

<style scoped>
.font-outfit {
  font-family: 'Outfit', sans-serif;
}
.font-inter {
  font-family: 'Inter', sans-serif;
}
</style>
