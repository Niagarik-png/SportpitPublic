import { createRouter, createWebHistory } from "vue-router";

const routes = [
  {
    path: "/",
    name: "home",
    component: () => import("../views/HomeView.vue"),
    meta: { title: "Sportpit — Спортивное питание" },
  },
  {
    path: "/catalog",
    name: "catalog",
    component: () => import("../views/CatalogView.vue"),
    meta: { title: "Каталог — Sportpit" },
  },
  {
    path: "/catalog/:category",
    name: "catalog-category",
    component: () => import("../views/CatalogView.vue"),
    meta: { title: "Каталог — Sportpit" },
  },
  {
    path: "/product/:slug",
    name: "product",
    component: () => import("../views/ProductView.vue"),
    meta: { title: "Товар — Sportpit" },
  },
  {
    path: "/cart",
    name: "cart",
    component: () => import("../views/CartView.vue"),
    meta: { title: "Корзина — Sportpit" },
  },
  {
    path: "/checkout",
    name: "checkout",
    component: () => import("../views/CheckoutView.vue"),
    meta: { title: "Оформление заказа — Sportpit", requiresAuth: true },
  },
  {
    path: "/orders",
    name: "orders",
    component: () => import("../views/OrdersView.vue"),
    meta: { title: "Мои заказы — Sportpit", requiresAuth: true },
  },
  {
    path: "/profile",
    name: "profile",
    component: () => import("../views/ProfileView.vue"),
    meta: { title: "Личный кабинет — Sportpit", requiresAuth: true },
  },
  {
    path: "/login",
    name: "login",
    component: () => import("../views/LoginView.vue"),
    meta: { title: "Вход — Sportpit" },
  },
  {
    path: "/register",
    name: "register",
    component: () => import("../views/RegisterView.vue"),
    meta: { title: "Регистрация — Sportpit" },
  },
  {
    path: "/about",
    name: "about",
    component: () => import("../views/AboutView.vue"),
    meta: { title: "О нас — Sportpit" },
  },
  {
    path: "/delivery",
    name: "delivery",
    component: () => import("../views/DeliveryView.vue"),
    meta: { title: "Доставка — Sportpit" },
  },
  {
    path: "/payment",
    name: "payment",
    component: () => import("../views/PaymentView.vue"),
    meta: { title: "Оплата — Sportpit" },
  },
  {
    path: "/contacts",
    name: "contacts",
    component: () => import("../views/ContactsView.vue"),
    meta: { title: "Контакты — Sportpit" },
  },
  {
    path: "/admin",
    name: "admin",
    component: () => import("../views/admin/AdminView.vue"),
    meta: {
      title: "Админ-панель — Sportpit",
      requiresAuth: true,
      requiresAdmin: true,
    },
  },
  {
    path: "/:pathMatch(.*)*",
    name: "not-found",
    component: () => import("../views/NotFoundView.vue"),
    meta: { title: "404 — Sportpit" },
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior() {
    return { top: 0 };
  },
});

router.beforeEach((to, from, next) => {
  document.title = to.meta.title || "Sportpit";

  if (to.meta.requiresAuth) {
    const token = localStorage.getItem("token");
    if (!token) {
      next({ name: "login", query: { redirect: to.fullPath } });
      return;
    }
  }

  if (to.meta.requiresAdmin) {
    const user = JSON.parse(localStorage.getItem("user") || "null");
    if (!user || user.role?.name !== "admin") {
      next({ name: "home" });
      return;
    }
  }

  // Admin cannot access client-only pages
  const clientOnlyPages = ["cart", "checkout", "orders", "profile"];
  if (clientOnlyPages.includes(to.name)) {
    const user = JSON.parse(localStorage.getItem("user") || "null");
    if (user && user.role?.name === "admin") {
      next({ name: "admin" });
      return;
    }
  }

  next();
});

export default router;
