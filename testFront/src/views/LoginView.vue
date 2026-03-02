<template>
  <div class="min-h-screen flex items-center justify-center bg-black py-12 px-4 sm:px-6 lg:px-8 font-inter selection:bg-purple-500/30 selection:text-purple-200">
    <div class="max-w-md w-full relative z-10">
      <!-- Background Elements -->
      <div class="absolute inset-0 z-0 pointer-events-none">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[30rem] h-[30rem] bg-purple-600/20 rounded-full blur-[100px] mix-blend-screen"></div>
      </div>

      <!-- Logo & Header -->
      <div class="text-center mb-10 relative z-10">
        <RouterLink to="/" class="inline-block text-4xl font-black tracking-tighter text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-400 font-outfit mb-6">
          Mishkat<span class="text-purple-500">Nour.</span>
        </RouterLink>
        <h2 class="text-3xl font-bold text-white mb-2 font-outfit">Welcome Back</h2>
        <p class="text-gray-400">Sign in to access your luxury account</p>
      </div>

      <!-- Login Form -->
      <div class="bg-white/5 rounded-3xl shadow-2xl p-8 sm:p-10 border border-white/10 backdrop-blur-xl relative z-10">
        <form @submit.prevent="handleSubmit" class="space-y-6">
          <!-- Email -->
          <div>
            <label for="email" class="block text-sm font-medium text-gray-400 mb-2">
              Email Address
            </label>
            <div class="relative">
              <input
                id="email"
                v-model="credentials.email"
                type="email"
                required
                class="block w-full px-4 py-3 bg-gray-900/50 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                placeholder="example@email.com"
              />
            </div>
          </div>

          <!-- Password -->
          <div>
            <label for="password" class="block text-sm font-medium text-gray-400 mb-2">
              Password
            </label>
            <div class="relative">
              <input
                id="password"
                v-model="credentials.password"
                type="password"
                required
                class="block w-full px-4 py-3 bg-gray-900/50 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                placeholder="••••••••"
              />
            </div>
          </div>

          <!-- Error Message -->
          <div v-if="error" class="bg-red-500/10 border border-red-500/50 text-red-400 px-4 py-3 rounded-xl text-sm text-center">
            {{ error }}
          </div>

          <!-- Submit Button -->
          <button
            type="submit"
            :disabled="loading"
            class="w-full flex items-center justify-center py-4 px-4 border border-transparent rounded-xl shadow-[0_0_20px_rgba(168,85,247,0.4)] text-white bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-500 hover:to-pink-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-black focus:ring-purple-500 transition font-bold disabled:opacity-50 disabled:cursor-not-allowed transform hover:-translate-y-1 duration-300 uppercase tracking-widest text-sm"
          >
            <span v-if="!loading">Sign In</span>
            <span v-else class="flex items-center gap-2">
              <div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
              Signing In...
            </span>
          </button>
        </form>

        <!-- Register Link -->
        <div class="mt-8 text-center pt-6 border-t border-white/10">
          <p class="text-sm text-gray-400">
            Don't have an account?
            <RouterLink to="/register" class="font-bold text-white hover:text-purple-400 transition-colors">
              Create Account
            </RouterLink>
          </p>
        </div>

        <!-- Test Accounts Info -->
        <div class="mt-6 p-4 bg-purple-500/5 rounded-xl border border-purple-500/10">
          <p class="text-xs font-bold text-gray-400 mb-2 uppercase tracking-wide">Demo Accounts:</p>
          <div class="space-y-2 text-xs text-gray-400">
            <p><span class="text-white font-medium">User:</span> user@example.com / password</p>
            <p><span class="text-purple-400 font-medium">Admin:</span> admin@example.com / password</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { RouterLink } from 'vue-router'
import { useAuth } from '@/composables/useAuth'

const { login, loading, error } = useAuth()

const credentials = ref({
  email: '',
  password: ''
})

const handleSubmit = async () => {
  try {
    await login(credentials.value)
  } catch (err) {
    console.error('Login failed:', err)
  }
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