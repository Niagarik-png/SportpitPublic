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
                aria-label="Поиск"
              >
                <Search :size="16" />
              </button>
            </form>

            <button
              @click="$emit('toggleTheme')"
              class="theme-switch"
              :class="{ 'theme-switch--dark': theme === 'dark' }"
              :aria-label="
                theme === 'dark'
                  ? 'Включить светлую тему'
                  : 'Включить тёмную тему'
              "
            >
              <span class="theme-switch__track">
                <span class="theme-switch__icon theme-switch__icon--sun">
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="14"
                    height="14"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <circle cx="12" cy="12" r="5" />
                    <line x1="12" y1="1" x2="12" y2="3" />
                    <line x1="12" y1="21" x2="12" y2="23" />
                    <line x1="4.22" y1="4.22" x2="5.64" y2="5.64" />
                    <line x1="18.36" y1="18.36" x2="19.78" y2="19.78" />
                    <line x1="1" y1="12" x2="3" y2="12" />
                    <line x1="21" y1="12" x2="23" y2="12" />
                    <line x1="4.22" y1="19.78" x2="5.64" y2="18.36" />
                    <line x1="18.36" y1="5.64" x2="19.78" y2="4.22" />
                  </svg>
                </span>
                <span class="theme-switch__icon theme-switch__icon--moon">
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="14"
                    height="14"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
                  </svg>
                </span>
                <span class="theme-switch__thumb"></span>
              </span>
            </button>

            <router-link
              v-if="!auth.isAdmin"
              to="/cart"
              class="btn btn-sm position-relative"
              :class="
                theme === 'dark' ? 'btn-outline-light' : 'btn-outline-dark'
              "
              style="border-radius: 12px"
            >
              <ShoppingCart :size="16" class="me-1" /> Корзина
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
                  v-if="!auth.isAdmin"
                  @click.prevent="navigateTo('/profile')"
                  href="/profile"
                  class="dropdown-link d-block px-3 py-2 text-decoration-none"
                  :class="theme === 'dark' ? 'text-light' : 'text-dark'"
                >
                  <User :size="16" class="me-1" /> Профиль
                </a>
                <a
                  v-if="!auth.isAdmin"
                  @click.prevent="navigateTo('/orders')"
                  href="/orders"
                  class="dropdown-link d-block px-3 py-2 text-decoration-none"
                  :class="theme === 'dark' ? 'text-light' : 'text-dark'"
                >
                  <Package :size="16" class="me-1" /> Мои заказы
                </a>
                <a
                  v-if="auth.isAdmin"
                  @click.prevent="navigateTo('/admin')"
                  href="/admin"
                  class="dropdown-link d-block px-3 py-2 text-decoration-none"
                  :class="theme === 'dark' ? 'text-light' : 'text-dark'"
                >
                  <Settings :size="16" class="me-1" /> Админ-панель
                </a>
                <hr class="my-1" />
                <button
                  @click="logout"
                  class="dropdown-link d-block w-100 text-start px-3 py-2 border-0 bg-transparent text-danger"
                >
                  <LogOut :size="16" class="me-1" /> Выйти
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
              aria-label="Закрыть меню"
            >
              <X :size="20" />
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
              ><Home :size="18" class="me-1" /> Главная</router-link
            >
            <router-link
              @click="mobileMenuOpen = false"
              class="btn btn-lg text-start"
              to="/catalog"
              ><ClipboardList :size="18" class="me-1" /> Каталог</router-link
            >
            <router-link
              @click="mobileMenuOpen = false"
              class="btn btn-lg text-start"
              to="/about"
              ><Info :size="18" class="me-1" /> О нас</router-link
            >
            <router-link
              @click="mobileMenuOpen = false"
              class="btn btn-lg text-start"
              to="/delivery"
              ><Truck :size="18" class="me-1" /> Доставка</router-link
            >

            <hr />

            <template v-if="auth.isAuthenticated">
              <router-link
                v-if="!auth.isAdmin"
                @click="mobileMenuOpen = false"
                class="btn btn-lg text-start"
                to="/cart"
              >
                <ShoppingCart :size="18" class="me-1" /> Корзина
                <span v-if="cart.count > 0" class="badge bg-dark ms-2">{{
                  cart.count
                }}</span>
              </router-link>
              <router-link
                v-if="!auth.isAdmin"
                @click="mobileMenuOpen = false"
                class="btn btn-lg text-start"
                to="/profile"
                ><User :size="18" class="me-1" /> Профиль</router-link
              >
              <router-link
                v-if="!auth.isAdmin"
                @click="mobileMenuOpen = false"
                class="btn btn-lg text-start"
                to="/orders"
                ><Package :size="18" class="me-1" /> Мои заказы</router-link
              >
              <router-link
                v-if="auth.isAdmin"
                @click="mobileMenuOpen = false"
                class="btn btn-lg text-start"
                to="/admin"
                ><Settings :size="18" class="me-1" /> Админ-панель</router-link
              >
              <button @click="logout" class="btn btn-lg text-start text-danger">
                <LogOut :size="18" class="me-1" /> Выйти
              </button>
            </template>
            <template v-else>
              <router-link
                @click="mobileMenuOpen = false"
                class="btn btn-lg text-start"
                to="/cart"
              >
                <ShoppingCart :size="18" class="me-1" /> Корзина
                <span v-if="cart.count > 0" class="badge bg-dark ms-2">{{
                  cart.count
                }}</span>
              </router-link>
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
import {
  Search,
  ShoppingCart,
  User,
  Package,
  Settings,
  LogOut,
  Home,
  ClipboardList,
  Info,
  Truck,
  X,
} from "lucide-vue-next";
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
/* ── Theme switch toggle ── */
.theme-switch {
  position: relative;
  width: 56px;
  height: 28px;
  padding: 0;
  border: none;
  background: none;
  cursor: pointer;
  flex-shrink: 0;
}

.theme-switch__track {
  display: flex;
  align-items: center;
  justify-content: space-between;
  width: 100%;
  height: 100%;
  padding: 0 5px;
  border-radius: 999px;
  background: linear-gradient(135deg, #89cff0, #ffd700);
  position: relative;
  transition: background 0.4s ease;
  box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.15);
}

.theme-switch--dark .theme-switch__track {
  background: linear-gradient(135deg, #1a1a3e, #4a3f75);
  box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.4);
}

.theme-switch__thumb {
  position: absolute;
  top: 3px;
  left: 3px;
  width: 22px;
  height: 22px;
  border-radius: 50%;
  background: #fff;
  box-shadow: 0 1px 4px rgba(0, 0, 0, 0.25);
  transition: transform 0.4s cubic-bezier(0.68, -0.15, 0.32, 1.15);
}

.theme-switch--dark .theme-switch__thumb {
  transform: translateX(28px);
  background: #e8e0f0;
}

.theme-switch__icon {
  font-size: 13px;
  line-height: 1;
  z-index: 1;
  transition:
    opacity 0.3s ease,
    transform 0.4s ease;
}

.theme-switch__icon--sun {
  opacity: 1;
  transform: rotate(0deg);
}

.theme-switch--dark .theme-switch__icon--sun {
  opacity: 0;
  transform: rotate(-90deg);
}

.theme-switch__icon--moon {
  opacity: 0;
  transform: rotate(90deg);
}

.theme-switch--dark .theme-switch__icon--moon {
  opacity: 1;
  transform: rotate(0deg);
}

.theme-switch:hover .theme-switch__thumb {
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
}

.theme-switch:active .theme-switch__thumb {
  width: 26px;
}

.theme-switch--dark:active .theme-switch__thumb {
  transform: translateX(24px);
}

/* ── Dropdown ── */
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
