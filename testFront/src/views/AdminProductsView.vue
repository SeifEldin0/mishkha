<template>
  <div class="min-h-screen bg-black text-white font-inter">
    <nav class="sticky top-0 w-full z-40 backdrop-blur-md bg-black/50 border-b border-white/10 p-6 flex flex-col md:flex-row gap-4 justify-between items-center transition-all">
      <h1 class="text-2xl font-black font-outfit tracking-tighter text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-400">
        Admin <span class="text-purple-500">Dashboard</span>
      </h1>
      <div class="flex flex-wrap gap-4 items-center">
        <RouterLink to="/admin/products" class="px-4 py-2 rounded-full bg-purple-600/20 text-purple-400 font-bold border border-purple-500/30">Products</RouterLink>
        <RouterLink to="/admin/categories" class="px-4 py-2 rounded-full text-gray-400 hover:text-white hover:bg-white/5 transition-all font-medium">Categories</RouterLink>
        <RouterLink to="/" class="ml-2 px-5 py-2 bg-gradient-to-r from-gray-100 to-white text-black hover:shadow-[0_0_20px_rgba(255,255,255,0.3)] transition-all rounded-full font-bold text-sm">Return to Shop</RouterLink>
      </div>
    </nav>
    <div class="max-w-7xl mx-auto p-8">
      <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-10 gap-4">
        <div>
          <h2 class="text-4xl font-black font-outfit tracking-tight">Manage Products</h2>
          <p class="text-gray-400 mt-2">Add, update, or remove products from your catalog.</p>
        </div>
        <button @click="openCreateModal" class="px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-500 hover:to-pink-500 rounded-full font-bold transition-all shadow-[0_0_15px_rgba(168,85,247,0.4)] hover:shadow-[0_0_25px_rgba(168,85,247,0.6)] flex items-center gap-2 hover:-translate-y-1">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
          Add Product
        </button>
      </div>
      
      <!-- Table -->
      <div class="bg-gradient-to-b from-white/5 to-transparent rounded-3xl border border-white/10 overflow-hidden overflow-x-auto shadow-2xl backdrop-blur-sm">
        <table class="w-full text-left border-collapse min-w-[800px]">
          <thead>
            <tr class="bg-black/40 border-b border-white/10">
              <th class="p-5 font-bold text-sm uppercase tracking-widest text-gray-500">ID</th>
              <th class="p-5 font-bold text-sm uppercase tracking-widest text-gray-500">Name</th>
              <th class="p-5 font-bold text-sm uppercase tracking-widest text-gray-500">Price</th>
              <th class="p-5 font-bold text-sm uppercase tracking-widest text-gray-500">Category</th>
              <th class="p-5 font-bold text-sm uppercase tracking-widest text-gray-500 text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="product in products" :key="product.id" class="border-b border-white/5 hover:bg-white/10 transition-colors group">
              <td class="p-5 text-gray-400 font-mono text-sm">#{{ product.id }}</td>
              <td class="p-5">
                <span class="font-bold text-lg group-hover:text-purple-400 transition-colors">{{ product.name }}</span>
              </td>
              <td class="p-5">
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-500 font-bold">${{ product.price }}</span>
              </td>
              <td class="p-5">
                <span class="px-3 py-1 bg-white/5 border border-white/10 rounded-full text-xs font-medium tracking-wide">{{ product.category?.name || 'Uncategorized' }}</span>
              </td>
              <td class="p-5 text-right space-x-3">
                <button @click="openEditModal(product)" class="px-3 py-1.5 rounded-lg bg-blue-500/10 text-blue-400 border border-blue-500/20 hover:bg-blue-500/20 hover:text-blue-300 font-medium transition-all text-sm">Edit</button>
                <button @click="handleDelete(product.id)" class="px-3 py-1.5 rounded-lg bg-red-500/10 text-red-400 border border-red-500/20 hover:bg-red-500/20 hover:text-red-300 font-medium transition-all text-sm">Delete</button>
              </td>
            </tr>
            <tr v-if="products.length === 0">
              <td colspan="5" class="p-8 text-center text-gray-500">No products found.</td>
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
        
        <h3 class="text-3xl font-black mb-8 font-outfit tracking-tight">{{ isEditing ? 'Edit Product' : 'Add New Product' }}</h3>
        <form @submit.prevent="handleSubmit" class="space-y-6 relative z-10">
          <div>
            <label class="block text-sm font-bold text-gray-400 mb-2 uppercase tracking-wide">Product Name</label>
            <input v-model="form.name" required class="w-full bg-black/50 border border-white/10 rounded-xl px-5 py-4 outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition-all text-white placeholder-gray-600" placeholder="e.g. Luxury Watch" />
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
              <label class="block text-sm font-bold text-gray-400 mb-2 uppercase tracking-wide">Price ($)</label>
              <input type="number" step="0.01" v-model="form.price" required class="w-full bg-black/50 border border-white/10 rounded-xl px-5 py-4 outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition-all text-white placeholder-gray-600" placeholder="0.00" />
            </div>
            <div>
              <label class="block text-sm font-bold text-gray-400 mb-2 uppercase tracking-wide">Category</label>
              <select v-model="form.category_id" class="w-full bg-black/50 border border-white/10 rounded-xl px-5 py-4 outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition-all text-white appearance-none cursor-pointer">
                <option :value="null">-- Select Category --</option>
                <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
              </select>
            </div>
          </div>
          <div>
            <label class="block text-sm font-bold text-gray-400 mb-2 uppercase tracking-wide">Description</label>
            <textarea v-model="form.description" rows="4" class="w-full bg-black/50 border border-white/10 rounded-xl px-5 py-4 outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition-all text-white placeholder-gray-600 resize-none" placeholder="Describe the product..."></textarea>
          </div>
          <div class="flex gap-4 mt-10 pt-6 border-t border-white/10">
            <button type="button" @click="closeModal" class="flex-1 py-4 border border-white/10 rounded-xl hover:bg-white/5 transition-all font-bold text-gray-300">Cancel</button>
            <button type="submit" class="flex-1 py-4 bg-gradient-to-r from-purple-600 to-pink-600 rounded-xl hover:opacity-90 transition-all font-bold text-white shadow-[0_0_20px_rgba(168,85,247,0.4)]">{{ isEditing ? 'Save Changes' : 'Create Product' }}</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { getProducts, createProduct, updateProduct, deleteProduct } from '@/services/product.service'
import { useCategories } from '@/composables/useCategories'
import type { Product } from '@/types/product'

const products = ref<Product[]>([])
const { categories, fetchCategories } = useCategories()

const isModalOpen = ref(false)
const isEditing = ref(false)
const editId = ref<number | null>(null)
const form = ref({
  name: '',
  price: 0,
  category_id: null as number | null,
  description: ''
})

const loadProducts = async () => {
  const res = await getProducts({ include: 'category' })
  products.value = res.data.data
}

onMounted(() => {
  loadProducts()
  fetchCategories()
})

const openCreateModal = () => {
  isEditing.value = false
  editId.value = null
  form.value = { name: '', price: 0, category_id: null, description: '' }
  isModalOpen.value = true
}

const openEditModal = (product: Product) => {
  isEditing.value = true
  editId.value = product.id
  form.value = {
    name: product.name,
    price: product.price,
    category_id: product.category_id || null,
    description: product.description || ''
  }
  isModalOpen.value = true
}

const closeModal = () => {
  isModalOpen.value = false
}

const handleSubmit = async () => {
  try {
    if (isEditing.value && editId.value) {
      await updateProduct(editId.value, form.value)
    } else {
      await createProduct(form.value)
    }
    closeModal()
    loadProducts()
  } catch (err) {
    alert('Error saving product.')
  }
}

const handleDelete = async (id: number) => {
  if (confirm('Are you sure you want to delete this product?')) {
    try {
      await deleteProduct(id)
      loadProducts()
    } catch (err) {
      alert('Error deleting product.')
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
