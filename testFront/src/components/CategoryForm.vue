<script setup lang="ts">
import { ref, watch } from 'vue'
import type { Category } from '@/types/category'
import { createCategory, updateCategory } from '@/services/category.service'

interface Props {
  category?: Category | null
}

const props = withDefaults(defineProps<Props>(), {
  category: null,
})

const emit = defineEmits(['submit', 'close'])

const formData = ref({
  name: '',
  description: '',
})

const loading = ref(false)
const error = ref('')

// Set form data when category is provided
watch(() => props.category, (newCategory) => {
  if (newCategory) {
    formData.value = {
      name: newCategory.name || '',
      description: newCategory.description || '',
    }
  }
}, { immediate: true })

const handleSubmit = async () => {
  error.value = ''

  // Validation
  if (!formData.value.name.trim()) {
    error.value = 'اسم القسم مطلوب'
    return
  }

  loading.value = true
  try {
    if (props.category?.id) {
      await updateCategory(props.category.id, formData.value)
    } else {
      await createCategory(formData.value)
    }
    emit('submit')
  } catch (err: any) {
    error.value = err.response?.data?.message || 'حدث خطأ'
  } finally {
    loading.value = false
  }
}

const handleClose = () => {
  emit('close')
}
</script>

<template>
  <div class="p-8 space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
      <h2 class="text-2xl font-bold text-gray-900">
        {{ category ? 'تعديل القسم' : 'إضافة قسم جديد' }}
      </h2>
      <button
        @click="handleClose"
        class="text-gray-500 hover:text-gray-700 text-2xl"
      >
        ✕
      </button>
    </div>

    <!-- Error Message -->
    <div v-if="error" class="bg-red-50 border border-red-200 rounded-lg p-4 text-red-700">
      {{ error }}
    </div>

    <!-- Form -->
    <form @submit.prevent="handleSubmit" class="space-y-5">
      <!-- Name -->
      <div>
        <label class="block text-sm font-semibold text-gray-900 mb-2">
          اسم القسم
        </label>
        <input
          v-model="formData.name"
          type="text"
          placeholder="أدخل اسم القسم"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
          required
        />
      </div>

      <!-- Description -->
      <div>
        <label class="block text-sm font-semibold text-gray-900 mb-2">
          الوصف
        </label>
        <textarea
          v-model="formData.description"
          placeholder="أدخل وصف القسم"
          rows="4"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
        ></textarea>
      </div>

      <!-- Actions -->
      <div class="flex gap-4 pt-6 border-t border-gray-200">
        <button
          type="submit"
          :disabled="loading"
          class="flex-1 bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
        >
          {{ loading ? 'جاري الحفظ...' : (category ? 'تحديث' : 'إضافة') }}
        </button>
        <button
          type="button"
          @click="handleClose"
          class="px-6 py-2 border border-gray-300 rounded-lg font-semibold hover:bg-gray-50 transition-colors"
        >
          إلغاء
        </button>
      </div>
    </form>
  </div>
</template>
