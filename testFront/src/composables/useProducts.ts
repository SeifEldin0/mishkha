import { ref } from "vue";
import { getProducts } from "@/services/product.service";
import type { Product } from "@/types/product";

export function useProducts() {
  const products = ref<Product[]>([]);
  const meta = ref<any>(null);
  const loading = ref(false);

  const fetchProducts = async (filters: any = {}) => {
    loading.value = true;
    try {
      const res = await getProducts(filters);
      products.value = res.data.data;
      meta.value = res.data.meta;
    } finally {
      loading.value = false;
    }
  };

  return { products, meta, loading, fetchProducts };
}
