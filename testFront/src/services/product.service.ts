import api from "@/api/axios";

export const getProducts = (params: any) => api.get("/products", { params });

export const getProductById = (id: number) => api.get(`/products/${id}`);

export const createProduct = (data: any) => api.post("/products", data);

export const updateProduct = (id: number, data: any) =>
  api.put(`/products/${id}`, data);

export const deleteProduct = (id: number) => api.delete(`/products/${id}`);
