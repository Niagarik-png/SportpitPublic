<template>
  <div class="fade-in">
    <!-- Hero section with bento grid (v2 style) -->
    <section class="py-4 py-lg-5">
      <div class="container">
        <div class="bento-grid">
          <div
            class="bento-card bento-card--dark bento-card--large d-flex flex-column justify-content-between"
            style="min-height: 320px"
          >
            <div>
              <span
                class="badge bg-dark border border-secondary mb-3 text-uppercase small"
                >Sportpit Store</span
              >
              <h1
                class="display-5 fw-bold mb-3"
                style="
                  font-family: &quot;Outfit&quot;, sans-serif;
                  line-height: 1.1;
                "
              >
                Спортивное<br />питание<br />
                <span style="color: #aaff00">нового уровня</span>
              </h1>
            </div>
            <router-link
              to="/catalog"
              class="btn btn-lime btn-lg rounded-pill align-self-start px-4"
            >
              <ShoppingCart :size="18" class="me-1" /> Каталог товаров
            </router-link>
          </div>

          <div
            class="bento-card bento-card--lime d-flex flex-column justify-content-between"
            style="min-height: 200px"
          >
            <span class="small fw-semibold text-uppercase"
              >Более 50 товаров</span
            >
            <div>
              <h3 class="fw-bold">Бесплатная доставка</h3>
              <p class="mb-0 small">от 5000 ₽</p>
            </div>
          </div>

          <div
            class="bento-card bento-card--violet d-flex flex-column justify-content-between"
            style="min-height: 200px"
          >
            <span class="small fw-semibold text-uppercase">Бренды</span>
            <div>
              <h3 class="fw-bold">6 мировых</h3>
              <p class="mb-0 small">производителей</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Categories scroll (v1 style) -->
    <section class="py-4">
      <div class="container">
        <h2
          class="fw-bold mb-4"
          style="font-family: &quot;Outfit&quot;, sans-serif"
        >
          Категории
        </h2>
        <div class="d-flex gap-2 flex-wrap">
          <router-link
            v-for="cat in categories"
            :key="cat.id"
            :to="`/catalog/${cat.slug}`"
            class="category-chip text-decoration-none"
          >
            {{ cat.name }}
            <span class="text-muted">({{ cat.products_count }})</span>
          </router-link>
        </div>
      </div>
    </section>

    <!-- Popular products -->
    <section class="py-4 pb-5">
      <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h2
            class="fw-bold mb-0"
            style="font-family: &quot;Outfit&quot;, sans-serif"
          >
            Популярные товары
          </h2>
          <router-link
            to="/catalog"
            class="btn btn-sm btn-outline-dark rounded-pill px-3"
          >
            Все товары →
          </router-link>
        </div>
        <div v-if="loading" class="row g-3">
          <div v-for="i in 4" :key="i" class="col-6 col-md-4 col-lg-3">
            <div class="skeleton" style="height: 320px"></div>
          </div>
        </div>
        <div v-else class="row g-3">
          <div
            v-for="product in products"
            :key="product.id"
            class="col-6 col-md-4 col-lg-3"
          >
            <ProductCard :product="product" />
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import { useHead } from "@vueuse/head";
import { ShoppingCart } from "lucide-vue-next";
import api from "../services/api";
import ProductCard from "../components/product/ProductCard.vue";

useHead({
  title: "Sportpit — Спортивное питание нового уровня",
  meta: [
    {
      name: "description",
      content:
        "Интернет-магазин спортивного питания. Протеин, BCAA, креатин от мировых брендов. Бесплатная доставка от 5 000 ₽.",
    },
  ],
  script: [
    {
      type: "application/ld+json",
      innerHTML: JSON.stringify({
        "@context": "https://schema.org",
        "@type": "WebSite",
        name: "Sportpit",
        url: "https://sportpit.ru",
        description: "Интернет-магазин спортивного питания",
        publisher: {
          "@type": "Organization",
          name: "Sportpit",
          url: "https://sportpit.ru",
        },
      }),
    },
  ],
});

const products = ref([]);
const categories = ref([]);
const loading = ref(true);

onMounted(async () => {
  try {
    const [productsRes, categoriesRes] = await Promise.all([
      api.get("/products", { params: { per_page: 8 } }),
      api.get("/categories"),
    ]);
    products.value = productsRes.data.data;
    categories.value = categoriesRes.data;
  } catch (e) {
    console.error(e);
  } finally {
    loading.value = false;
  }
});
</script>
