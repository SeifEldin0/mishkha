import { createRouter, createWebHistory } from "vue-router";
import HomeView from "@/views/HomeView.vue";
import SingleProductView from "@/views/SingleProductView.vue";
import SingleCategoryView from "@/views/SingleCategoryView.vue";
import AdminProductsView from "@/views/AdminProductsView.vue";
import AdminCategoriesView from "@/views/AdminCategoriesView.vue";
import LoginView from "@/views/LoginView.vue";
import RegisterView from "@/views/RegisterView.vue";
import { authService } from "@/services/auth.service";

const routes = [
  {
    path: "/",
    component: HomeView,
    name: "home",
    meta: { title: "mishkatnour" },
  },
  {
    path: "/product/:id",
    component: SingleProductView,
    name: "product",
    meta: { title: "product" },
  },
  {
    path: "/category/:id",
    component: SingleCategoryView,
    name: "category",
    meta: { title: "category" },
  },
  {
    path: "/login",
    component: LoginView,
    name: "login",
    meta: { title: "login", guest: true },
  },
  {
    path: "/register",
    component: RegisterView,
    name: "register",
    meta: { title: "register", guest: true },
  },
  {
    path: "/admin/products",
    component: AdminProductsView,
    name: "adminProducts",
    meta: { title: "adminProducts", requiresAuth: true, requiresAdmin: true },
  },
  {
    path: "/admin/categories",
    component: AdminCategoriesView,
    name: "adminCategories",
    meta: { title: "adminCategories", requiresAuth: true, requiresAdmin: true },
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

// Navigation guards
router.beforeEach(async (to, _from, next) => {
  // Set page title
  document.title = (to.meta.title as string) || "mishkatnour";

  const isAuthenticated = authService.isAuthenticated();
  const token = authService.getToken();

  // If route requires authentication
  if (to.meta.requiresAuth && !isAuthenticated) {
    return next({ name: "login", query: { redirect: to.fullPath } });
  }

  // If route requires admin and user is authenticated
  if (to.meta.requiresAdmin && isAuthenticated) {
    try {
      // Get user info to check if admin
      authService.setToken(token!);
      const user = await authService.getUser();

      if (user.role !== "admin") {
        alert("غير مصرح لك بالوصول إلى هذه الصفحة");
        return next({ name: "home" });
      }
    } catch (error) {
      authService.removeToken();
      return next({ name: "login" });
    }
  }

  // If user is authenticated and tries to access guest pages (login/register)
  if (to.meta.guest && isAuthenticated) {
    return next({ name: "home" });
  }

  next();
});

export default router;
