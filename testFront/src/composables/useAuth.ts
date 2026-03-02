import { ref, computed } from 'vue'
import { authService, type User, type LoginCredentials, type RegisterData } from '@/services/auth.service'
import { useRouter } from 'vue-router'

const user = ref<User | null>(null)
const loading = ref(false)
const error = ref<string | null>(null)

export function useAuth() {
  const router = useRouter()

  const isAuthenticated = computed(() => !!user.value)
  const isAdmin = computed(() => user.value?.role === 'admin')

  // Initialize authentication on app load
  const initAuth = async () => {
    const token = authService.getToken()
    if (token) {
      try {
        authService.setToken(token)
        user.value = await authService.getUser()
      } catch (err) {
        authService.removeToken()
        user.value = null
      }
    }
  }

  const login = async (credentials: LoginCredentials) => {
    loading.value = true
    error.value = null
    try {
      const response = await authService.login(credentials)
      authService.setToken(response.token)
      user.value = response.user
      router.push('/')
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'فشل تسجيل الدخول'
      throw err
    } finally {
      loading.value = false
    }
  }

  const register = async (data: RegisterData) => {
    loading.value = true
    error.value = null
    try {
      const response = await authService.register(data)
      authService.setToken(response.token)
      user.value = response.user
      router.push('/')
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'فشل التسجيل'
      throw err
    } finally {
      loading.value = false
    }
  }

  const logout = async () => {
    try {
      await authService.logout()
    } catch (err) {
      console.error('Logout error:', err)
    } finally {
      authService.removeToken()
      user.value = null
      router.push('/login')
    }
  }

  // Legacy methods for backward compatibility
  const handleLogin = login
  const handleLogout = logout
  const fetchUser = initAuth

  return {
    user,
    loading,
    error,
    isAuthenticated,
    isAdmin,
    initAuth,
    login,
    register,
    logout,
    // Legacy exports
    handleLogin,
    handleLogout,
    fetchUser
  }
}