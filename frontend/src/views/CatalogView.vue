<template>
  <div class="container py-4 fade-in">
    <nav aria-label="breadcrumb" class="mb-3">
      <ol class="breadcrumb small">
        <li class="breadcrumb-item">
          <router-link to="/">Главная</router-link>
        </li>
        <li class="breadcrumb-item active">{{ categoryName || "Каталог" }}</li>
      </ol>
    </nav>

    <div
      class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2"
    >
      <h1
        class="fw-bold mb-0"
        style="font-family: &quot;Outfit&quot;, sans-serif"
      >
        {{ categoryName || "Каталог" }}
      </h1>
      <div class="d-flex gap-2 align-items-center">
        <select
          v-model="store.filters.sort"
          @change="loadProducts"
          class="form-select form-select-sm rounded-pill"
          style="width: 180px"
        >
          <option value="popular">Популярные</option>
          <option value="newest">Новинки</option>
          <option value="price_asc">Цена ↑</option>
          <option value="price_desc">Цена ↓</option>
        </select>
        <button
          class="btn btn-sm btn-outline-secondary rounded-pill d-lg-none"
          @click="showFilters = !showFilters"
        >
          {{ showFilters ? "Скрыть" : "Фильтры" }}
        </button>
      </div>
    </div>

    <div class="row g-4">
      <!-- Sidebar filters -->
      <div class="col-lg-3" :class="{ 'd-none d-lg-block': !showFilters }">
        <!-- Price filter FIRST -->
        <div class="card p-3 mb-3" style="border-radius: 16px">
          <h6 class="fw-semibold mb-3">Цена, ₽</h6>
          <div class="d-flex gap-2">
            <input
              v-model="store.filters.min_price"
              @change="loadProducts"
              type="number"
              class="form-control form-control-sm"
              placeholder="От"
              aria-label="Цена от"
            />
            <input
              v-model="store.filters.max_price"
              @change="loadProducts"
              type="number"
              class="form-control form-control-sm"
              placeholder="До"
              aria-label="Цена до"
            />
          </div>
        </div>

        <div class="card p-3 mb-3" style="border-radius: 16px">
          <h6 class="fw-semibold mb-3">Категории</h6>
          <div class="d-flex flex-column gap-1">
            <button
              @click="filterCategory(null)"
              class="btn btn-sm text-start"
              :class="!store.filters.category ? 'fw-bold' : ''"
            >
              Все
            </button>
            <button
              v-for="cat in store.categories"
              :key="cat.id"
              @click="filterCategory(cat.slug)"
              class="btn btn-sm text-start"
              :class="store.filters.category === cat.slug ? 'fw-bold' : ''"
            >
              {{ cat.name }} ({{ cat.products_count }})
            </button>
          </div>
        </div>

        <div class="card p-3 mb-3" style="border-radius: 16px">
          <h6 class="fw-semibold mb-3">Бренд</h6>
          <div class="d-flex flex-column gap-1">
            <button
              @click="filterBrand(null)"
              class="btn btn-sm text-start"
              :class="!store.filters.brand ? 'fw-bold' : ''"
            >
              Все
            </button>
            <button
              v-for="brand in store.brands"
              :key="brand.id"
              @click="filterBrand(brand.slug)"
              class="btn btn-sm text-start"
              :class="store.filters.brand === brand.slug ? 'fw-bold' : ''"
            >
              {{ brand.name }}
            </button>
          </div>
        </div>
      </div>

      <!-- Products grid -->
      <div class="col-lg-9">
        <div v-if="store.loading" class="row g-3">
          <div v-for="i in 6" :key="i" class="col-6 col-md-4">
            <div class="skeleton" style="height: 320px"></div>
          </div>
        </div>
        <div v-else-if="store.products.length === 0" class="text-center py-5">
          <p class="text-muted fs-5">Товары не найдены</p>
          <button
            @click="resetFilters"
            class="btn btn-outline-dark rounded-pill"
          >
            Сбросить фильтры
          </button>
        </div>
        <div v-else class="row g-3">
          <div
            v-for="product in store.products"
            :key="product.id"
            class="col-6 col-md-4"
          >
            <ProductCard :product="product" />
          </div>
        </div>

        <nav
          v-if="store.pagination && store.pagination.lastPage > 1"
          class="mt-4"
        >
          <ul class="pagination justify-content-center">
            <li
              v-for="page in store.pagination.lastPage"
              :key="page"
              class="page-item"
              :class="{ active: page === store.pagination.currentPage }"
            >
              <button
                @click="loadProducts(page)"
                class="page-link rounded-pill mx-1"
              >
                {{ page }}
              </button>
            </li>
          </ul>
        </nav>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useHead } from "@vueuse/head";
import { useProductStore } from "../stores/products";
import ProductCard from "../components/product/ProductCard.vue";

useHead({
  title: "Каталог — Sportpit",
  meta: [
    {
      name: "description",
      content:
        "Каталог спортивного питания: протеин, BCAA, креатин, гейнер. Фильтрация по бренду и цене.",
    },
  ],
  script: [
    {
      type: "application/ld+json",
      innerHTML: JSON.stringify({
        "@context": "https://schema.org",
        "@type": "CollectionPage",
        name: "Каталог спортивного питания",
        description: "Каталог товаров интернет-магазина Sportpit",
        url: "https://sportpit.ru/catalog",
      }),
    },
  ],
});

const store = useProductStore();
const route = useRoute();
const router = useRouter();
const showFilters = ref(false);

const categoryName = computed(() => {
  if (!store.filters.category) return null;
  const cat = store.categories.find((c) => c.slug === store.filters.category);
  return cat?.name || store.filters.category;
});

const loadProducts = (page = 1) => store.fetchProducts(page);

const filterCategory = (slug) => {
  store.setFilter("category", slug);
  slug ? router.push(`/catalog/${slug}`) : router.push("/catalog");
  loadProducts();
};
const filterBrand = (slug) => {
  store.setFilter("brand", slug);
  loadProducts();
};
const resetFilters = () => {
  store.resetFilters();
  router.push("/catalog");
  loadProducts();
};

onMounted(async () => {
  await Promise.all([store.fetchCategories(), store.fetchBrands()]);
  if (route.params.category) store.setFilter("category", route.params.category);
  if (route.query.search) store.setFilter("search", route.query.search);
  loadProducts();
});

watch(
  () => route.params.category,
  (newCat) => {
    store.setFilter("category", newCat || null);
    loadProducts();
  },
);
</script>
