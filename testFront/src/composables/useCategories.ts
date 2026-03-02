import { ref } from 'vue'
import { getCategories } from '@/services/category.service'
import type { Category } from '@/types/category'

export function useCategories() {
  const categories = ref<Category[]>([])
  const loading = ref(false)

  const fetchCategories = async () => {
    loading.value = true
    try {
      const res = await getCategories()
      categories.value = res.data.data
    } catch (error) {
      console.error('Failed to fetch categories:', error)
    } finally {
      loading.value = false
    }
  }

  return { categories, loading, fetchCategories }
}
