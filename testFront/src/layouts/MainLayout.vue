<script setup lang="ts">
import { RouterLink, useRoute } from 'vue-router'
import { useAuth } from '@/composables/useAuth'
import { onMounted } from 'vue'

const route = useRoute()
const { user, isAuthenticated, isAdmin, logout, initAuth } = useAuth()

onMounted(async () => {
  await initAuth()
})

const isActive = (path: string) => {
  return route.path.startsWith(path)
}

const handleLogout = async () => {
  if (confirm('هل أنت متأكد من تسجيل الخروج؟')) {
    await logout()
  }
}
</script>

<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Navigation Bar -->
    <nav class="sticky top-0 z-40 bg-white border-b border-gray-200 shadow-sm backdrop-blur-sm bg-white/95">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <!-- Logo -->
          <RouterLink to="/" class="flex items-center gap-3 font-bold text-2xl text-blue-600 hover:text-blue-700 transition">
            <span class="text-3xl">🛍️</span>
            <span class="hidden sm:inline">meshkaah</span>
          </RouterLink>

          <!-- Navigation Links -->
          <div class="flex items-center gap-1 sm:gap-4">
            <!-- Store Link - Available to all -->
            <RouterLink
              to="/"
              class="px-3 sm:px-4 py-2 rounded-lg font-medium transition flex items-center gap-2"
              :class="isActive('/') && !route.path.includes('admin') ? 'text-blue-600 bg-blue-50' : 'text-gray-600 hover:text-gray-900'"
            >
              <span class="text-lg sm:hidden">🏪</span>
              <span class="hidden sm:inline">home</span>
            </RouterLink>

            <!-- Admin Links - Only visible to admin users -->
            <template v-if="isAdmin">
              <RouterLink
                to="/admin/products"
                class="px-3 sm:px-4 py-2 rounded-lg font-medium transition flex items-center gap-2"
                :class="isActive('/admin/products') ? 'text-blue-600 bg-blue-50' : 'text-gray-600 hover:text-gray-900'"
              >
                <span class="text-lg sm:hidden">📦</span>
                <span class="hidden sm:inline">products</span>
              </RouterLink>
              <RouterLink
                to="/admin/categories"
                class="px-3 sm:px-4 py-2 rounded-lg font-medium transition flex items-center gap-2"
                :class="isActive('/admin/categories') ? 'text-blue-600 bg-blue-50' : 'text-gray-600 hover:text-gray-900'"
              >
                <span class="text-lg sm:hidden">📂</span>
                <span class="hidden sm:inline">categories</span>
              </RouterLink>
            </template>
          </div>

          <!-- Right side actions -->
          <div class="flex items-center gap-2">
            <!-- User is authenticated -->
            <div v-if="isAuthenticated" class="flex items-center gap-2">
              <!-- User info -->
              <div class="hidden md:flex items-center gap-2 px-3 py-1.5 bg-gray-100 rounded-lg">
                <span class="text-sm text-gray-600">{{ user?.name }}</span>
                <span v-if="isAdmin" class="text-xs bg-blue-600 text-white px-2 py-0.5 rounded-full">Admin</span>
              </div>
              
              <!-- Logout button -->
              <button 
                @click="handleLogout"
                class="px-3 sm:px-4 py-2 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition font-medium text-sm flex items-center gap-2"
              >
                <span class="hidden sm:inline">logout</span>
                <span>🚪</span>
              </button>
            </div>

            <!-- User is NOT authenticated -->
            <div v-else class="flex items-center gap-2">
              <RouterLink 
                to="/login"
                class="px-3 sm:px-4 py-2 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition font-medium text-sm flex items-center gap-2"
              >
                <span class="hidden sm:inline">login</span>
                <span>🔑</span>
              </RouterLink>
              <RouterLink 
                to="/register"
                class="px-3 sm:px-4 py-2 rounded-lg bg-gradient-to-r from-blue-600 to-purple-600 text-white hover:from-blue-700 hover:to-purple-700 transition font-medium text-sm flex items-center gap-2"
              >
                <span class="hidden sm:inline">register</span>
                <span>✨</span>
              </RouterLink>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
      <slot />
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-gray-800 to-gray-900 text-white mt-16 py-12">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
          <div>
            <h3 class="font-bold text-white mb-4 flex items-center gap-2">
              <span class="text-2xl">🛍️</span>
              meshkaah
            </h3>
            <p class="text-gray-300">متجر صغير عصري لأفضل المنتجات بأسعار تنافسية</p>
          </div>
          <div>
            <h4 class="font-semibold text-white mb-4">روابط سريعة</h4>  
            <ul class="space-y-2 text-gray-300">
              <li><RouterLink to="/" class="hover:text-white transition">🏪 المتجر</RouterLink></li>
              <li v-if="isAdmin"><RouterLink to="/admin/products" class="hover:text-white transition">📦 إدارة المنتجات</RouterLink></li>
              <li v-if="isAdmin"><RouterLink to="/admin/categories" class="hover:text-white transition">📂 إدارة الأقسام</RouterLink></li>
            </ul>
          </div>
          <div>
            <h4 class="font-semibold text-white mb-4">التواصل</h4>
            <ul class="space-y-2 text-gray-300">
              <li>📧 [EMAIL_ADDRESS]</li>
              <li>📞 +966 50 123 4567</li>
              <li>📍 الرياض، المملكة العربية السعودية</li>
            </ul>
          </div>
        </div>
        <div class="border-t border-gray-700 pt-8 text-center text-gray-400">
          <p>© 2026 meshkaah. جميع الحقوق محفوظة. صُنع بـ ❤️</p>
        </div>
      </div>
    </footer>
  </div>
</template>
