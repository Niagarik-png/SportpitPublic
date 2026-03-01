<template>
  <header>
    <nav
      class="navbar navbar-expand-lg sticky-top py-3"
      :class="
        theme === 'dark'
          ? 'navbar-dark bg-dark'
          : 'navbar-light bg-white shadow-sm'
      "
    >
      <div class="container">
        <router-link
          class="navbar-brand d-flex align-items-center gap-2"
          to="/"
        >
          <span
            class="fw-bold fs-4"
            style="font-family: &quot;Outfit&quot;, sans-serif"
          >
            <span :style="{ color: theme === 'dark' ? '#AAFF00' : '#1A1A1A' }"
              >Sport</span
            ><span class="text-secondary">pit</span>
          </span>
        </router-link>

        <button
          class="navbar-toggler border-0"
          type="button"
          @click="mobileMenuOpen = true"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Desktop nav -->
        <div class="collapse navbar-collapse">
          <ul class="navbar-nav mx-auto gap-1">
            <li class="nav-item">
              <router-link
                class="nav-link px-3"
                to="/"
                active-class="fw-semibold"
                >Главная</router-link
              >
            </li>
            <li class="nav-item">
              <router-link
                class="nav-link px-3"
                to="/catalog"
                active-class="fw-semibold"
                >Каталог</router-link
              >
            </li>
            <li class="nav-item">
              <router-link
                class="nav-link px-3"
                to="/about"
                active-class="fw-semibold"
                >О нас</router-link
              >
            </li>
          </ul>

          <div class="d-flex align-items-center gap-3">
            <form
              @submit.prevent="search"
              class="position-relative d-none d-lg-block"
            >
              <input
                v-model="searchQuery"
                type="text"
                class="form-control form-control-sm rounded-pill ps-4 pe-5"
                placeholder="Поиск товаров..."
                style="width: 220px"
              />
              <button
                type="submit"
                class="btn btn-sm position-absolute top-50 end-0 translate-middle-y me-2 p-0 border-0 bg-transparent"
              >
                🔍
              </button>
            </form>

            <button
              @click="$emit('toggleTheme')"
              class="btn btn-sm rounded-pill px-3"
              :class="
                theme === 'dark' ? 'btn-outline-light' : 'btn-outline-secondary'
              "
            >
              {{ theme === "dark" ? "☀️" : "🌙" }}
            </button>

            <router-link
              v-if="auth.isAuthenticated"
              to="/cart"
              class="btn btn-sm position-relative"
              :class="
                theme === 'dark' ? 'btn-outline-light' : 'btn-outline-dark'
              "
              style="border-radius: 12px"
            >
              🛒 Корзина
              <span v-if="cart.count > 0" class="cart-badge">{{
                cart.count
              }}</span>
            </router-link>

            <!-- User menu - FIXED: dropdown uses stopPropagation, overlay removed -->
            <div v-if="auth.isAuthenticated" class="dropdown-wrapper">
              <button
                @click.stop="dropdownOpen = !dropdownOpen"
                class="btn btn-sm"
                :class="
                  theme === 'dark' ? 'btn-outline-light' : 'btn-outline-dark'
                "
                style="border-radius: 12px"
              >
                {{ auth.userName }} ▾
              </button>
              <div
                v-if="dropdownOpen"
                class="dropdown-panel shadow-lg rounded-3"
                :class="
                  theme === 'dark'
                    ? 'bg-dark border border-secondary'
                    : 'bg-white'
                "
              >
                <a
                  @click.prevent="navigateTo('/profile')"
                  href="/profile"
                  class="dropdown-link d-block px-3 py-2 text-decoration-none"
                  :class="theme === 'dark' ? 'text-light' : 'text-dark'"
                >
                  👤 Профиль
                </a>
                <a
                  @click.prevent="navigateTo('/orders')"
                  href="/orders"
                  class="dropdown-link d-block px-3 py-2 text-decoration-none"
                  :class="theme === 'dark' ? 'text-light' : 'text-dark'"
                >
                  📦 Мои заказы
                </a>
                <a
                  v-if="auth.isAdmin"
                  @click.prevent="navigateTo('/admin')"
                  href="/admin"
                  class="dropdown-link d-block px-3 py-2 text-decoration-none"
                  :class="theme === 'dark' ? 'text-light' : 'text-dark'"
                >
                  ⚙️ Админ-панель
                </a>
                <hr class="my-1" />
                <button
                  @click="logout"
                  class="dropdown-link d-block w-100 text-start px-3 py-2 border-0 bg-transparent text-danger"
                >
                  🚪 Выйти
                </button>
              </div>
            </div>

            <template v-else>
              <router-link
                to="/login"
                class="btn btn-sm"
                :class="
                  theme === 'dark' ? 'btn-outline-light' : 'btn-outline-dark'
                "
                style="border-radius: 12px"
                >Войти</router-link
              >
              <router-link
                to="/register"
                class="btn btn-sm btn-lime"
                style="border-radius: 12px"
                >Регистрация</router-link
              >
            </template>
          </div>
        </div>
      </div>
    </nav>

    <!-- Mobile menu overlay -->
    <transition name="slide">
      <div
        v-if="mobileMenuOpen"
        class="mobile-menu-overlay"
        @click.self="mobileMenuOpen = false"
      >
        <div
          class="mobile-menu-panel"
          :class="theme === 'dark' ? 'bg-dark text-light' : 'bg-white'"
        >
          <div
            class="d-flex justify-content-between align-items-center p-3 border-bottom"
          >
            <h5
              class="fw-bold mb-0"
              style="font-family: &quot;Outfit&quot;, sans-serif"
            >
              <span :style="{ color: theme === 'dark' ? '#AAFF00' : '#1A1A1A' }"
                >Sport</span
              ><span class="text-secondary">pit</span>
            </h5>
            <button
              @click="mobileMenuOpen = false"
              class="btn btn-sm fs-5 p-0 border-0"
              :class="theme === 'dark' ? 'text-light' : ''"
            >
              &times;
            </button>
          </div>
          <div class="p-3 d-flex flex-column gap-2">
            <form @submit.prevent="search" class="mb-2">
              <input
                v-model="searchQuery"
                type="text"
                class="form-control rounded-pill"
                placeholder="Поиск товаров..."
              />
            </form>
            <router-link
              @click="mobileMenuOpen = false"
              class="btn btn-lg text-start"
              to="/"
              >🏠 Главная</router-link
            >
            <router-link
              @click="mobileMenuOpen = false"
              class="btn btn-lg text-start"
              to="/catalog"
              >📋 Каталог</router-link
            >
            <router-link
              @click="mobileMenuOpen = false"
              class="btn btn-lg text-start"
              to="/about"
              >ℹ️ О нас</router-link
            >
            <router-link
              @click="mobileMenuOpen = false"
              class="btn btn-lg text-start"
              to="/delivery"
              >🚚 Доставка</router-link
            >

            <hr />

            <template v-if="auth.isAuthenticated">
              <router-link
                @click="mobileMenuOpen = false"
                class="btn btn-lg text-start"
                to="/cart"
              >
                🛒 Корзина
                <span v-if="cart.count > 0" class="badge bg-dark ms-2">{{
                  cart.count
                }}</span>
              </router-link>
              <router-link
                @click="mobileMenuOpen = false"
                class="btn btn-lg text-start"
                to="/profile"
                >👤 Профиль</router-link
              >
              <router-link
                @click="mobileMenuOpen = false"
                class="btn btn-lg text-start"
                to="/orders"
                >📦 Мои заказы</router-link
              >
              <router-link
                v-if="auth.isAdmin"
                @click="mobileMenuOpen = false"
                class="btn btn-lg text-start"
                to="/admin"
                >⚙️ Админ-панель</router-link
              >
              <button @click="logout" class="btn btn-lg text-start text-danger">
                🚪 Выйти
              </button>
            </template>
            <template v-else>
              <router-link
                @click="mobileMenuOpen = false"
                class="btn btn-dark btn-lg rounded-pill"
                to="/login"
                >Войти</router-link
              >
              <router-link
                @click="mobileMenuOpen = false"
                class="btn btn-lime btn-lg rounded-pill"
                to="/register"
                >Регистрация</router-link
              >
            </template>
          </div>
        </div>
      </div>
    </transition>
  </header>
</template>

<script setup>
import { ref, watch, onMounted, onUnmounted } from "vue";
import { useRouter, useRoute } from "vue-router";
import { useAuthStore } from "../../stores/auth";
import { useCartStore } from "../../stores/cart";

defineProps(["theme"]);
defineEmits(["toggleTheme"]);

const auth = useAuthStore();
const cart = useCartStore();
const router = useRouter();
const route = useRoute();
const searchQuery = ref("");
const dropdownOpen = ref(false);
const mobileMenuOpen = ref(false);

const navigateTo = (path) => {
  dropdownOpen.value = false;
  router.push(path);
};

const search = () => {
  if (searchQuery.value.trim()) {
    router.push({ name: "catalog", query: { search: searchQuery.value } });
    searchQuery.value = "";
    mobileMenuOpen.value = false;
  }
};

const logout = async () => {
  dropdownOpen.value = false;
  mobileMenuOpen.value = false;
  await auth.logout();
  cart.clearCartLocal();
  router.push("/");
};

// Close dropdown on click outside
const handleClickOutside = () => {
  dropdownOpen.value = false;
};

onMounted(() => document.addEventListener("click", handleClickOutside));
onUnmounted(() => document.removeEventListener("click", handleClickOutside));

watch(
  () => route.path,
  () => {
    dropdownOpen.value = false;
  },
);
</script>

<style scoped>
.dropdown-wrapper {
  position: relative;
}

.dropdown-panel {
  position: absolute;
  right: 0;
  top: 100%;
  margin-top: 8px;
  min-width: 190px;
  z-index: 1060;
  padding: 8px 0;
}

.dropdown-link {
  cursor: pointer;
}
.dropdown-link:hover {
  background-color: rgba(0, 0, 0, 0.05);
}
[data-theme="dark"] .dropdown-link:hover {
  background-color: rgba(255, 255, 255, 0.1);
}

.mobile-menu-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  z-index: 1060;
}

.mobile-menu-panel {
  position: fixed;
  top: 0;
  right: 0;
  bottom: 0;
  width: 300px;
  max-width: 85vw;
  overflow-y: auto;
  box-shadow: -4px 0 24px rgba(0, 0, 0, 0.15);
}

.slide-enter-active,
.slide-leave-active {
  transition: opacity 0.3s;
}
.slide-enter-active .mobile-menu-panel,
.slide-leave-active .mobile-menu-panel {
  transition: transform 0.3s ease;
}
.slide-enter-from {
  opacity: 0;
}
.slide-enter-from .mobile-menu-panel {
  transform: translateX(100%);
}
.slide-leave-to {
  opacity: 0;
}
.slide-leave-to .mobile-menu-panel {
  transform: translateX(100%);
}
</style>
