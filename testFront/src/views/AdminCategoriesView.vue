<template>
  <div class="min-h-screen bg-black text-white font-inter">
    <nav class="sticky top-0 w-full z-40 backdrop-blur-md bg-black/50 border-b border-white/10 p-6 flex flex-col md:flex-row gap-4 justify-between items-center transition-all">
      <h1 class="text-2xl font-black font-outfit tracking-tighter text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-400">
        Admin <span class="text-purple-500">Dashboard</span>
      </h1>
      <div class="flex flex-wrap gap-4 items-center">
        <RouterLink to="/admin/products" class="px-4 py-2 rounded-full text-gray-400 hover:text-white hover:bg-white/5 transition-all font-medium">Products</RouterLink>
        <RouterLink to="/admin/categories" class="px-4 py-2 rounded-full bg-purple-600/20 text-purple-400 font-bold border border-purple-500/30">Categories</RouterLink>
        <RouterLink to="/" class="ml-2 px-5 py-2 bg-gradient-to-r from-gray-100 to-white text-black hover:shadow-[0_0_20px_rgba(255,255,255,0.3)] transition-all rounded-full font-bold text-sm">Return to Shop</RouterLink>
      </div>
    </nav>
    <div class="max-w-7xl mx-auto p-8">
      <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-10 gap-4">
        <div>
          <h2 class="text-4xl font-black font-outfit tracking-tight">Manage Categories</h2>
          <p class="text-gray-400 mt-2">Organize your store by adding and updating product categories.</p>
        </div>
        <button @click="openCreateModal" class="px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-500 hover:to-pink-500 rounded-full font-bold transition-all shadow-[0_0_15px_rgba(168,85,247,0.4)] hover:shadow-[0_0_25px_rgba(168,85,247,0.6)] flex items-center gap-2 hover:-translate-y-1">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
          Add Category
        </button>
      </div>
      
      <!-- Table -->
      <div class="bg-gradient-to-b from-white/5 to-transparent rounded-3xl border border-white/10 overflow-hidden overflow-x-auto shadow-2xl backdrop-blur-sm">
        <table class="w-full text-left border-collapse min-w-[700px]">
          <thead>
            <tr class="bg-black/40 border-b border-white/10">
              <th class="p-5 font-bold text-sm uppercase tracking-widest text-gray-500">ID</th>
              <th class="p-5 font-bold text-sm uppercase tracking-widest text-gray-500">Name</th>
              <th class="p-5 font-bold text-sm uppercase tracking-widest text-gray-500">Description</th>
              <th class="p-5 font-bold text-sm uppercase tracking-widest text-gray-500 text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="category in categories" :key="category.id" class="border-b border-white/5 hover:bg-white/10 transition-colors group">
              <td class="p-5 text-gray-400 font-mono text-sm">#{{ category.id }}</td>
              <td class="p-5">
                <span class="font-bold text-lg group-hover:text-purple-400 transition-colors">{{ category.name }}</span>
              </td>
              <td class="p-5 text-gray-400 max-w-[300px] truncate">{{ category.description || 'No description provided' }}</td>
              <td class="p-5 text-right space-x-3">
                <button @click="openEditModal(category)" class="px-3 py-1.5 rounded-lg bg-blue-500/10 text-blue-400 border border-blue-500/20 hover:bg-blue-500/20 hover:text-blue-300 font-medium transition-all text-sm">Edit</button>
                <button @click="handleDelete(category.id)" class="px-3 py-1.5 rounded-lg bg-red-500/10 text-red-400 border border-red-500/20 hover:bg-red-500/20 hover:text-red-300 font-medium transition-all text-sm">Delete</button>
              </td>
            </tr>
            <tr v-if="categories.length === 0">
              <td colspan="4" class="p-8 text-center text-gray-500">No categories found.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal (Add/Edit) -->
    <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-md px-4 py-8 overflow-y-auto">
      <div class="bg-gray-900 border border-white/10 p-8 sm:p-10 rounded-3xl w-full max-w-xl shadow-[0_0_50px_rgba(0,0,0,0.5)] relative my-auto">
        <!-- Decorative blob -->
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-purple-600/30 rounded-full blur-[50px] pointer-events-none"></div>

        <h3 class="text-3xl font-black mb-8 font-outfit tracking-tight">{{ isEditing ? 'Edit Category' : 'Add New Category' }}</h3>
        <form @submit.prevent="handleSubmit" class="space-y-6 relative z-10">
          <div>
            <label class="block text-sm font-bold text-gray-400 mb-2 uppercase tracking-wide">Category Name</label>
            <input v-model="form.name" required class="w-full bg-black/50 border border-white/10 rounded-xl px-5 py-4 outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition-all text-white placeholder-gray-600" placeholder="e.g. Electronics" />
          </div>
          <div>
            <label class="block text-sm font-bold text-gray-400 mb-2 uppercase tracking-wide">Description</label>
            <textarea v-model="form.description" rows="4" class="w-full bg-black/50 border border-white/10 rounded-xl px-5 py-4 outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition-all text-white placeholder-gray-600 resize-none" placeholder="Describe this category..."></textarea>
          </div>
          <div class="flex gap-4 mt-10 pt-6 border-t border-white/10">
            <button type="button" @click="closeModal" class="flex-1 py-4 border border-white/10 rounded-xl hover:bg-white/5 transition-all font-bold text-gray-300">Cancel</button>
            <button type="submit" class="flex-1 py-4 bg-gradient-to-r from-purple-600 to-pink-600 rounded-xl hover:opacity-90 transition-all font-bold text-white shadow-[0_0_20px_rgba(168,85,247,0.4)]">{{ isEditing ? 'Save Changes' : 'Create Category' }}</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { getCategories, createCategory, updateCategory, deleteCategory } from '@/services/category.service'
import type { Category } from '@/types/category'

const categories = ref<Category[]>([])

const isModalOpen = ref(false)
const isEditing = ref(false)
const editId = ref<number | null>(null)
const form = ref({
  name: '',
  description: ''
})

const loadCategories = async () => {
  const res = await getCategories()
  categories.value = res.data.data
}

onMounted(() => {
  loadCategories()
})

const openCreateModal = () => {
  isEditing.value = false
  editId.value = null
  form.value = { name: '', description: '' }
  isModalOpen.value = true
}

const openEditModal = (category: Category) => {
  isEditing.value = true
  editId.value = category.id
  form.value = {
    name: category.name,
    description: category.description || ''
  }
  isModalOpen.value = true
}

const closeModal = () => {
  isModalOpen.value = false
}

const handleSubmit = async () => {
  try {
    if (isEditing.value && editId.value) {
      await updateCategory(editId.value, form.value)
    } else {
      await createCategory(form.value)
    }
    closeModal()
    loadCategories()
  } catch (err) {
    alert('Error saving category.')
  }
}

const handleDelete = async (id: number) => {
  if (confirm('Are you sure you want to delete this category?')) {
    try {
      await deleteCategory(id)
      loadCategories()
    } catch (err) {
      alert('Error deleting category.')
    }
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
