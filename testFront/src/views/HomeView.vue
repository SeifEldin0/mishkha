<template>
  <div class="min-h-screen bg-black text-white font-inter overflow-x-hidden selection:bg-purple-500/30 selection:text-purple-200">
    
    <!-- Floating Navbar -->
    <nav class="fixed top-0 w-full z-50 transition-all duration-300 backdrop-blur-md bg-black/50 border-b border-white/10" id="navbar">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 h-20 flex items-center justify-between">
        <RouterLink to="/" class="text-xl sm:text-2xl font-black tracking-tighter text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-400 font-outfit logo shrink-0 mr-4">
          Mishkat<span class="text-purple-500">Nour.</span>
        </RouterLink>
        
        <div class="flex items-center gap-4 sm:gap-8 nav-links overflow-x-auto custom-scroll pb-1 sm:pb-0 w-full justify-end">
          <RouterLink to="/" class="text-xs sm:text-sm font-medium hover:text-purple-400 transition-colors whitespace-nowrap">Home</RouterLink>
          <a href="#shop" class="text-xs sm:text-sm font-medium hover:text-purple-400 transition-colors whitespace-nowrap">Shop</a>
          <!-- Auth buttons -->
          <div v-if="isAuthenticated" class="flex gap-2 sm:gap-4 items-center whitespace-nowrap">
            <span class="text-xs sm:text-sm text-gray-400 hidden sm:inline">Welcome <span class="text-white">{{ user?.name }}</span></span>
            <RouterLink v-if="isAdmin" to="/admin/products" class="text-xs sm:text-sm px-3 py-1.5 sm:px-4 sm:py-2 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full hover:shadow-[0_0_15px_rgba(168,85,247,0.5)] transition-all text-white font-bold">Dashboard</RouterLink>
            <button @click="logout" class="text-xs sm:text-sm px-3 py-1.5 sm:px-4 sm:py-2 border border-white/20 rounded-full hover:bg-white hover:text-black transition-all">Logout</button>
          </div>
          <div v-else class="flex gap-2 sm:gap-4 whitespace-nowrap">
            <RouterLink to="/login" class="text-xs sm:text-sm px-3 py-1.5 sm:px-4 sm:py-2 hover:text-purple-400 transition-colors">Login</RouterLink>
            <RouterLink to="/register" class="text-xs sm:text-sm px-4 py-1.5 sm:px-6 sm:py-2 bg-white text-black rounded-full hover:shadow-[0_0_20px_rgba(255,255,255,0.3)] transition-all font-bold">Sign Up</RouterLink>
          </div>
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative h-screen flex items-center justify-center overflow-hidden pt-20">
      <!-- Background Elements -->
      <div class="absolute inset-0 z-0">
        <div class="absolute top-1/4 left-1/4 w-[40rem] h-[40rem] bg-purple-600/20 rounded-full blur-[120px] mix-blend-screen animate-blob"></div>
        <div class="absolute top-1/3 right-1/4 w-[35rem] h-[35rem] bg-pink-600/20 rounded-full blur-[120px] mix-blend-screen animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-32 left-1/2 w-[45rem] h-[45rem] bg-blue-600/20 rounded-full blur-[120px] mix-blend-screen animate-blob animation-delay-4000"></div>
      </div>

      <div class="relative z-10 text-center max-w-5xl px-6">
        <div class="hero-badge inline-flex items-center gap-2 px-4 py-2 rounded-full border border-purple-500/30 bg-purple-500/10 backdrop-blur-md mb-8">
          <span class="flex h-2 w-2 relative">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-purple-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-2 w-2 bg-purple-500"></span>
          </span>
          <span class="text-xs font-bold uppercase tracking-widest text-purple-300">New Collection Arrived</span>
        </div>
        
        <h1 class="hero-title text-6xl md:text-8xl font-black tracking-tight font-outfit leading-tight mb-8">
          Elevate Your <br>
          <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 via-pink-500 to-purple-400 animate-gradient">Aesthetic.</span>
        </h1>
        
        <p class="hero-desc text-lg md:text-xl text-gray-400 mb-12 max-w-2xl mx-auto font-light leading-relaxed">
          Discover a curated collection of premium products designed to merge minimalist style with uncompromising quality and performance.
        </p>

        <a href="#shop" class="hero-btn inline-flex items-center justify-center px-8 py-4 text-sm font-bold uppercase tracking-widest text-white transition-all bg-gradient-to-r from-purple-600 to-pink-600 rounded-full hover:shadow-[0_0_40px_rgba(168,85,247,0.5)] hover:-translate-y-1 group">
          Explore Collection
          <svg class="w-4 h-4 ml-3 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
          </svg>
        </a>
      </div>
    </section>

    <!-- Categories Section -->
    <section class="relative z-10 max-w-[90rem] mx-auto px-6 py-20 pb-10">
      <div class="text-center mb-12">
        <h2 class="text-4xl md:text-5xl font-black font-outfit mb-4">Shop By Category</h2>
        <p class="text-gray-400">Find exactly what you're looking for</p>
      </div>
      <div class="categories-slider-container pb-12">
        <swiper
          :modules="[Pagination, Autoplay]"
          :slides-per-view="1"
          :space-between="24"
          :pagination="{ clickable: true, dynamicBullets: true }"
          :autoplay="{ delay: 3000, disableOnInteraction: false }"
          :breakpoints="{
            480: { slidesPerView: 2 },
            768: { slidesPerView: 3 },
            1024: { slidesPerView: 4 }
          }"
          class="w-full"
        >
          <swiper-slide v-for="cat in categories" :key="'slide-'+cat.id">
            <RouterLink 
              :to="{ name: 'category', params: { id: cat.id } }"
              class="group relative h-48 rounded-3xl overflow-hidden border border-white/10 flex items-center justify-center transition-all duration-500 hover:shadow-[0_0_30px_rgba(168,85,247,0.3)] hover:-translate-y-2 cursor-pointer w-full"
            >
              <!-- Background effect -->
              <div class="absolute inset-0 bg-gradient-to-br from-gray-900 to-black group-hover:from-purple-900/40 group-hover:to-pink-900/40 transition-colors duration-500"></div>
              
              <div class="relative z-10 text-center">
                <span class="block text-3xl mb-2 filter drop-shadow-[0_0_10px_rgba(255,255,255,0.3)] group-hover:scale-125 transition-transform duration-500">✨</span>
                <span class="text-lg font-bold text-white tracking-wider font-outfit">{{ cat.name }}</span>
              </div>
            </RouterLink>
          </swiper-slide>
        </swiper>
      </div>
    </section>

    <!-- Main Shop Section -->
    <section id="shop" class="relative z-10 max-w-[90rem] mx-auto px-6 py-32">
      <div class="flex flex-col lg:flex-row gap-12">
        
        <!-- Filters Sidebar -->
        <aside class="w-full lg:w-80 shrink-0 filter-section">
          <FilterPanel @filter="handleFilters" />
        </aside>

        <!-- Product Grid Container -->
        <main class="flex-1 product-section flex flex-col gap-6">
          
          <!-- Categories Bar -->
          <div class="w-full overflow-x-auto pb-4 custom-scroll">
            <div class="flex gap-4 items-center">
              <span class="text-sm font-bold uppercase tracking-widest text-gray-500 whitespace-nowrap">Quick Browse:</span>
              <button 
                @click="resetFilters" 
                class="px-4 py-2 rounded-full border border-white/10 bg-white/5 hover:bg-white/20 text-sm whitespace-nowrap transition-colors"
              >
                All
              </button>
              <RouterLink 
                v-for="cat in categories" 
                :key="cat.id" 
                :to="{ name: 'category', params: { id: cat.id } }"
                class="px-4 py-2 rounded-full border border-white/10 bg-white/5 hover:bg-white/20 text-sm whitespace-nowrap transition-colors text-white"
              >
                {{ cat.name }}
              </RouterLink>
            </div>
          </div>
          <!-- Loading State -->
          <div v-if="loading" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div v-for="i in 6" :key="i" class="h-[450px] bg-white/5 rounded-3xl animate-pulse border border-white/5"></div>
          </div>

          <!-- Empty State -->
          <div v-else-if="products.length === 0" class="flex flex-col items-center justify-center h-96 bg-white/5 rounded-3xl border border-white/5 text-center px-4">
            <svg class="w-20 h-20 text-gray-600 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            <h3 class="text-2xl font-bold font-outfit mb-2">No Products Found</h3>
            <p class="text-gray-400 max-w-md">We couldn't find any products matching your current selected filters. Try adjusting your search criteria.</p>
            <button @click="resetFilters" class="mt-6 px-6 py-2 border border-purple-500 text-purple-400 rounded-full hover:bg-purple-500 hover:text-white transition-all">
              Clear Filters
            </button>
          </div>

          <!-- Grid -->
          <div v-else>
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8 products-grid">
              <ProductCard
                v-for="product in products"
                :key="product.id"
                :product="product"
                class="stagger-card"
              />
            </div>
            
            <!-- Pagination -->
            <BasePagination v-if="!loading && products.length > 0" :meta="meta" @change="handlePageChange" />
          </div>
        </main>
      </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-white/10 bg-black py-16 mt-20 relative z-10">
      <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-8">
        <div>
          <span class="text-2xl font-black tracking-tighter text-white font-outfit">
            Mishkat<span class="text-purple-500">Nour.</span>
          </span>
          <p class="text-gray-500 text-sm mt-2">© 2026 MishkatNour E-Commerce. All rights reserved.</p>
        </div>
        <div class="flex gap-6">
          <a href="#" class="text-gray-400 hover:text-white transition-colors">Privacy Policy</a>
          <a href="#" class="text-gray-400 hover:text-white transition-colors">Terms of Service</a>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, watch } from 'vue'
import gsap from 'gsap'
import { Swiper, SwiperSlide } from 'swiper/vue'
import { Pagination, Autoplay } from 'swiper/modules'
import 'swiper/css'
import 'swiper/css/pagination'
import FilterPanel from '@/components/FilterPanel.vue'
import ProductCard from '@/components/ProductCard.vue'
import BasePagination from '@/components/BasePagination.vue'
import { useProducts } from '@/composables/useProducts'
import { useCategories } from '@/composables/useCategories'
import { useAuth } from '@/composables/useAuth'

const { products, meta, loading, fetchProducts } = useProducts()
const { categories, fetchCategories } = useCategories()
const { isAuthenticated, isAdmin, user, logout, initAuth } = useAuth()

const activeFilters = ref<any>({ include: 'category', per_page: 9 })

const handleFilters = (filters: any) => {
  activeFilters.value = { ...activeFilters.value, ...filters, page: 1 }
  fetchProducts(activeFilters.value)
}

const resetFilters = () => {
  activeFilters.value = { include: 'category', per_page: 9, page: 1 }
  fetchProducts(activeFilters.value)
}

const handlePageChange = (page: number) => {
  activeFilters.value.page = page
  fetchProducts(activeFilters.value)
  window.scrollTo({ top: document.getElementById('shop')?.offsetTop || 0, behavior: 'smooth' })
}

onMounted(() => {
  initAuth()
  
  // Initial load request
  fetchProducts(activeFilters.value)
  fetchCategories()

  // GSAP Animations setup
  const tl = gsap.timeline({ defaults: { ease: 'power4.out', duration: 1.2 } })

  // Navbar animation
  tl.fromTo('.logo', { y: -20, opacity: 0 }, { y: 0, opacity: 1, duration: 0.8 }, 0.2)
  tl.fromTo('.nav-links > *', { y: -20, opacity: 0 }, { y: 0, opacity: 1, stagger: 0.1, duration: 0.8 }, 0.3)

  // Hero section timeline
  tl.fromTo('.hero-badge', { y: 30, opacity: 0 }, { y: 0, opacity: 1 }, 0.5)
  tl.fromTo('.hero-title', { y: 50, opacity: 0 }, { y: 0, opacity: 1 }, 0.7)
  tl.fromTo('.hero-desc', { y: 30, opacity: 0 }, { y: 0, opacity: 1 }, 0.9)
  tl.fromTo('.hero-btn', { scale: 0.9, opacity: 0 }, { scale: 1, opacity: 1, ease: 'back.out(1.5)' }, 1.1)
  
  // Slide in filters from left
  gsap.fromTo('.filter-section', 
    { x: -50, opacity: 0 }, 
    { x: 0, opacity: 1, duration: 1, ease: 'power3.out', delay: 1.5 }
  )
})

// Animate product cards whenever products array changes
// Wait for DOM update
watch(() => products.value, () => {
  setTimeout(() => {
    gsap.fromTo('.stagger-card', 
      { y: 50, opacity: 0 }, 
      { y: 0, opacity: 1, duration: 0.8, stagger: 0.1, ease: 'power3.out' }
    )
  }, 100)
}, { deep: true })

</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@300;400;500;700;900&display=swap');

html {
  scroll-behavior: smooth;
}

body {
  background-color: black;
  color: white;
}

.font-outfit {
  font-family: 'Outfit', sans-serif;
}
.font-inter {
  font-family: 'Inter', sans-serif;
}

/* Base custom animations */
@keyframes blob {
  0% { transform: translate(0px, 0px) scale(1); }
  33% { transform: translate(30px, -50px) scale(1.1); }
  66% { transform: translate(-20px, 20px) scale(0.9); }
  100% { transform: translate(0px, 0px) scale(1); }
}
.animate-blob {
  animation: blob 7s infinite;
}
.animation-delay-2000 {
  animation-delay: 2s;
}
.animation-delay-4000 {
  animation-delay: 4s;
}

.animate-gradient {
  background-size: 200%;
  -webkit-animation: gradient 5s ease infinite;
  animation: gradient 5s ease infinite;
}
@keyframes gradient {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}

/* Swiper overrides for luxury theme */
.swiper-pagination-bullet {
  background: rgba(255, 255, 255, 0.3) !important;
  transition: all 0.3s ease;
}
.swiper-pagination-bullet-active {
  background: #a855f7 !important;
  width: 24px !important;
  border-radius: 12px !important;
}
</style>
