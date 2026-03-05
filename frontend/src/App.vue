<template>
  <div :data-theme="theme">
    <AppHeader @toggle-theme="toggleTheme" :theme="theme" />
    <main class="min-vh-100">
      <router-view v-slot="{ Component }">
        <transition name="fade" mode="out-in">
          <component :is="Component" />
        </transition>
      </router-view>
    </main>
    <AppFooter />
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import AppHeader from "./components/layout/AppHeader.vue";
import AppFooter from "./components/layout/AppFooter.vue";
import { useAuthStore } from "./stores/auth";
import { useCartStore } from "./stores/cart";

const theme = ref(localStorage.getItem("theme") || "light");

const toggleTheme = () => {
  theme.value = theme.value === "light" ? "dark" : "light";
  localStorage.setItem("theme", theme.value);
};

onMounted(async () => {
  const authStore = useAuthStore();
  const cartStore = useCartStore();

  if (authStore.isAuthenticated) {
    await authStore.fetchUser();
    if (!authStore.isAdmin) {
      await cartStore.fetchCart();
    }
  } else {
    // Load guest cart from localStorage
    await cartStore.fetchCart();
  }
});
</script>

<style>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
