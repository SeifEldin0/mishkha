<template>
  <RouterLink
    :to="{ name: 'product', params: { id: product.id } }"
    class="product-card group relative bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl overflow-hidden hover:shadow-2xl hover:shadow-purple-500/20 transition-all duration-500 flex flex-col h-full cursor-pointer"
  >
    <!-- Image Box -->
    <div class="relative h-64 w-full overflow-hidden bg-gray-900/40">
      <img
        :src="imageUrl"
        :alt="product.name"
        class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out"
        loading="lazy"
      />
      <!-- Overlay gradient -->
      <div
        class="absolute inset-0 bg-gradient-to-t from-gray-950 via-transparent opacity-80 z-10"
      ></div>

      <!-- Category Badge -->
      <div class="absolute top-4 left-4 z-20">
        <span
          v-if="product.category?.name"
          class="px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-xs font-medium text-white shadow-lg border border-white/20"
        >
          {{ product.category.name }}
        </span>
      </div>
    </div>

    <!-- Content -->
    <div
      class="p-6 flex flex-col flex-grow relative z-20 bg-gradient-to-tr from-gray-900 via-gray-900/90 to-black"
    >
      <h3
        class="text-xl font-bold text-gray-50 mb-2 font-outfit line-clamp-1 group-hover:text-purple-400 transition-colors"
      >
        {{ product.name }}
      </h3>

      <p class="text-gray-400 text-sm mb-6 flex-grow line-clamp-2">
        {{
          product.description ||
          "No description available for this luxury item."
        }}
      </p>

      <div class="flex items-center justify-between mt-auto">
        <div class="flex flex-col">
          <span class="text-xs text-gray-500 uppercase tracking-wider"
            >Price</span
          >
          <span
            class="text-2xl font-black text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-500 font-inter"
          >
            ${{ product.price }}
          </span>
        </div>

        <button
          class="w-12 h-12 rounded-full bg-white/10 hover:bg-gradient-to-r hover:from-purple-500 hover:to-pink-500 flex items-center justify-center transition-all duration-300 shadow-lg border border-white/10 group-hover:border-transparent hover:scale-110"
        >
          <svg
            class="w-5 h-5 text-white"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"
            />
          </svg>
        </button>
      </div>
    </div>
  </RouterLink>
</template>

<script setup lang="ts">
import { computed } from "vue";
import { RouterLink } from "vue-router";
import type { Product } from "@/types/product";

const props = defineProps<{
  product: Product;
}>();

const imageUrl = computed(() => {
  // Use unique placeholder based on product ID
  return `https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80&sig=${props.product.id}`;
});
</script>

<style scoped>
.font-outfit {
  font-family: "Outfit", sans-serif;
}
.font-inter {
  font-family: "Inter", sans-serif;
}
</style>
