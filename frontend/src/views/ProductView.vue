<template>
  <div class="container py-4 fade-in">
    <div v-if="loading" class="text-center py-5">
      <div
        class="skeleton mx-auto"
        style="width: 100%; max-width: 600px; height: 400px"
      ></div>
    </div>
    <div v-else-if="product">
      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
          <li class="breadcrumb-item">
            <router-link to="/">Главная</router-link>
          </li>
          <li class="breadcrumb-item">
            <router-link to="/catalog">Каталог</router-link>
          </li>
          <li class="breadcrumb-item">
            <router-link :to="`/catalog/${product.category?.slug}`">{{
              product.category?.name
            }}</router-link>
          </li>
          <li class="breadcrumb-item active">{{ product.name }}</li>
        </ol>
      </nav>

      <div class="row g-4 g-lg-5">
        <div class="col-md-5">
          <div
            class="card border-0 overflow-hidden"
            style="border-radius: 20px"
          >
            <div
              class="bg-light d-flex align-items-center justify-content-center"
              style="height: 400px"
            >
              <img
                v-if="activeImage"
                :src="apiBase + activeImage"
                :alt="product.name"
                style="width: 100%; height: 100%; object-fit: cover"
              />
              <Dumbbell v-else :size="96" class="text-muted" />
            </div>
          </div>
          <!-- Image gallery thumbnails -->
          <div
            v-if="product.images?.length > 1"
            class="d-flex gap-2 mt-2 flex-wrap"
          >
            <button
              v-for="(img, idx) in product.images"
              :key="img.id"
              @click="activeImage = img.image_path"
              class="btn p-0 border rounded overflow-hidden"
              :class="{
                'border-dark border-2': activeImage === img.image_path,
              }"
              style="width: 64px; height: 64px"
              :aria-label="`Фото товара ${idx + 1}`"
            >
              <img
                :src="apiBase + img.image_path"
                :alt="`${product.name} фото ${idx + 1}`"
                style="width: 100%; height: 100%; object-fit: cover"
              />
            </button>
          </div>
        </div>

        <div class="col-md-7">
          <p class="text-muted small mb-1">
            {{ product.brand?.name }} · {{ product.category?.name }}
          </p>
          <h1
            class="fw-bold mb-2"
            style="font-family: &quot;Outfit&quot;, sans-serif"
          >
            {{ product.name }}
          </h1>

          <div class="d-flex align-items-center gap-3 mb-3">
            <div class="rating" v-if="product.average_rating > 0">
              <span
                v-for="i in 5"
                :key="i"
                class="rating__star"
                :class="{
                  'rating__star--empty': i > Math.round(product.average_rating),
                }"
                >★</span
              >
              <span class="rating__value">{{ product.average_rating }}</span>
            </div>
            <span class="text-muted small"
              >{{ product.reviews?.length || 0 }} отзывов</span
            >
          </div>

          <p class="text-muted mb-4">{{ product.description }}</p>

          <!-- Variation selector -->
          <div v-if="product.variations?.length > 0" class="mb-4">
            <h6 class="fw-semibold mb-2">
              {{ product.variations[0]?.flavor ? "Вкус" : "Фасовка" }}
            </h6>
            <div class="d-flex flex-wrap gap-2">
              <button
                v-for="(v, idx) in product.variations"
                :key="v.id"
                @click="
                  selectedVariation = idx;
                  quantity = 1;
                "
                class="btn btn-sm rounded-pill px-3"
                :class="
                  selectedVariation === idx
                    ? 'btn-dark'
                    : 'btn-outline-secondary'
                "
              >
                {{ v.flavor || v.weight + " г" }}
                <span v-if="v.servings" class="text-muted ms-1"
                  >({{ v.servings }} порц.)</span
                >
              </button>
            </div>
          </div>

          <!-- КБЖУ -->
          <div
            v-if="currentVariation"
            class="card p-3 mb-4"
            style="border-radius: 16px"
          >
            <h6 class="fw-semibold mb-2">Пищевая ценность (на порцию)</h6>
            <div class="row g-2 text-center">
              <div class="col-3">
                <div class="fw-bold fs-5">
                  {{ currentVariation.calories || "—" }}
                </div>
                <div class="text-muted small">ккал</div>
              </div>
              <div class="col-3">
                <div class="fw-bold fs-5" style="color: #2ecc71">
                  {{ currentVariation.protein || "—" }}
                </div>
                <div class="text-muted small">белки, г</div>
              </div>
              <div class="col-3">
                <div class="fw-bold fs-5" style="color: #ffb800">
                  {{ currentVariation.fat || "—" }}
                </div>
                <div class="text-muted small">жиры, г</div>
              </div>
              <div class="col-3">
                <div class="fw-bold fs-5" style="color: #b388ff">
                  {{ currentVariation.carbs || "—" }}
                </div>
                <div class="text-muted small">углеводы, г</div>
              </div>
            </div>
          </div>

          <!-- Price with live recalculation -->
          <div class="d-flex align-items-center gap-3 flex-wrap mb-2">
            <div>
              <span v-if="quantity > 1" class="text-muted small d-block"
                >{{ formatPrice(currentVariation?.price) }} ₽ ×
                {{ quantity }}</span
              >
              <span class="price fs-3">{{ formatPrice(totalPrice) }} ₽</span>
            </div>
            <div class="qty-selector">
              <button
                @click="quantity > 1 && quantity--"
                class="qty-selector__btn"
              >
                −
              </button>
              <span class="qty-selector__value">{{ quantity }}</span>
              <button @click="quantity++" class="qty-selector__btn">+</button>
            </div>
            <button
              @click="addToCart"
              class="btn btn-lime btn-lg rounded-pill px-4"
              :disabled="addingToCart || currentVariation?.stock_quantity === 0"
            >
              {{ addingToCart ? "Добавление..." : "" }}
              <ShoppingCart v-if="!addingToCart" :size="18" class="me-1" />
              {{ addingToCart ? "" : "В корзину" }}
            </button>
          </div>

          <div
            v-if="
              currentVariation?.stock_quantity <= 5 &&
              currentVariation?.stock_quantity > 0
            "
            class="text-warning small"
          >
            <AlertTriangle :size="14" class="me-1" /> Осталось
            {{ currentVariation.stock_quantity }} шт.
          </div>
          <div
            v-if="currentVariation?.stock_quantity === 0"
            class="text-danger small"
          >
            Нет в наличии
          </div>
          <div
            v-if="cartMessage"
            class="alert mt-3"
            :class="cartError ? 'alert-danger' : 'alert-success'"
            style="border-radius: 12px"
          >
            {{ cartMessage }}
          </div>

          <div v-if="product.usage_instructions" class="mt-4">
            <h6 class="fw-semibold">
              <ClipboardList :size="16" class="me-1" /> Способ применения
            </h6>
            <p class="text-muted small">{{ product.usage_instructions }}</p>
          </div>
          <div v-if="product.warning" class="mt-3">
            <h6 class="fw-semibold text-warning">
              <AlertTriangle :size="16" class="me-1" /> Предупреждение
            </h6>
            <p class="text-muted small">{{ product.warning }}</p>
          </div>
        </div>
      </div>

      <!-- Reviews -->
      <section class="mt-5">
        <h3
          class="fw-bold mb-4"
          style="font-family: &quot;Outfit&quot;, sans-serif"
        >
          Отзывы ({{ product.reviews?.length || 0 }})
        </h3>
        <div v-if="product.reviews?.length" class="row g-3">
          <div
            v-for="review in product.reviews"
            :key="review.id"
            class="col-md-6"
          >
            <div class="card p-3" style="border-radius: 16px">
              <div
                class="d-flex justify-content-between align-items-start mb-2"
              >
                <div>
                  <span class="fw-semibold">{{ review.user?.name }}</span>
                  <div class="rating mt-1">
                    <span
                      v-for="i in 5"
                      :key="i"
                      class="rating__star"
                      :class="{ 'rating__star--empty': i > review.rating }"
                      >★</span
                    >
                  </div>
                </div>
                <span class="text-muted small">{{
                  formatDate(review.created_at)
                }}</span>
              </div>
              <p class="text-muted small mb-0" v-if="review.comment">
                {{ review.comment }}
              </p>
            </div>
          </div>
        </div>
        <p v-else class="text-muted">Пока нет отзывов. Будьте первым!</p>

        <div
          v-if="auth.isAuthenticated"
          class="card p-4 mt-4"
          style="border-radius: 16px"
        >
          <h6 class="fw-semibold mb-3">Оставить отзыв</h6>
          <div class="mb-3">
            <label class="form-label small">Оценка</label>
            <div class="d-flex gap-1">
              <button
                v-for="i in 5"
                :key="i"
                @click="reviewRating = i"
                class="btn btn-sm p-0 fs-4"
                style="line-height: 1"
                :aria-label="`Оценка ${i}`"
              >
                {{ i <= reviewRating ? "★" : "☆" }}
              </button>
            </div>
          </div>
          <div class="mb-3">
            <label for="review-comment" class="form-label small"
              >Комментарий</label
            >
            <textarea
              id="review-comment"
              v-model="reviewComment"
              class="form-control"
              rows="3"
              placeholder="Ваш комментарий..."
              style="border-radius: 12px"
            ></textarea>
          </div>
          <button
            @click="submitReview"
            class="btn btn-dark rounded-pill px-4"
            :disabled="submittingReview"
          >
            {{ submittingReview ? "Отправка..." : "Отправить отзыв" }}
          </button>
          <div
            v-if="reviewMessage"
            class="alert mt-2"
            :class="reviewError ? 'alert-danger' : 'alert-success'"
            style="border-radius: 12px"
          >
            {{ reviewMessage }}
          </div>
        </div>
      </section>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from "vue";
import { useRoute } from "vue-router";
import { useHead } from "@vueuse/head";
import {
  Dumbbell,
  ShoppingCart,
  AlertTriangle,
  ClipboardList,
} from "lucide-vue-next";
import { useAuthStore } from "../stores/auth";
import { useCartStore } from "../stores/cart";
import api from "../services/api";

const route = useRoute();
const auth = useAuthStore();
const cartStore = useCartStore();

const apiBase = "http://127.0.0.1:8000";

const product = ref(null);
const loading = ref(true);
const activeImage = ref(null);
const selectedVariation = ref(0);
const quantity = ref(1);
const addingToCart = ref(false);
const cartMessage = ref("");
const cartError = ref(false);
const reviewRating = ref(5);
const reviewComment = ref("");
const submittingReview = ref(false);
const reviewMessage = ref("");
const reviewError = ref(false);

const currentVariation = computed(
  () => product.value?.variations?.[selectedVariation.value],
);

// Live price recalculation
const totalPrice = computed(() => {
  const price = Number(currentVariation.value?.price || 0);
  return price * quantity.value;
});

const formatPrice = (price) => Number(price || 0).toLocaleString("ru-RU");
const formatDate = (date) => new Date(date).toLocaleDateString("ru-RU");

const addToCart = async () => {
  addingToCart.value = true;
  cartMessage.value = "";
  try {
    const v = currentVariation.value;
    await cartStore.addToCart(v.id, quantity.value, {
      ...v,
      product: {
        name: product.value.name,
        slug: product.value.slug,
      },
    });
    cartMessage.value = "Товар добавлен в корзину!";
    cartError.value = false;
  } catch (e) {
    cartMessage.value = e.response?.data?.message || "Ошибка при добавлении";
    cartError.value = true;
  } finally {
    addingToCart.value = false;
  }
};

const submitReview = async () => {
  submittingReview.value = true;
  reviewMessage.value = "";
  try {
    const response = await api.post("/reviews", {
      product_id: product.value.id,
      rating: reviewRating.value,
      comment: reviewComment.value,
    });
    product.value.reviews.push(response.data);
    reviewComment.value = "";
    reviewMessage.value = "Отзыв отправлен на модерацию!";
    reviewError.value = false;
  } catch (e) {
    reviewMessage.value = e.response?.data?.message || "Ошибка";
    reviewError.value = true;
  } finally {
    submittingReview.value = false;
  }
};

// Dynamic useHead — updates when product loads
const headTitle = computed(() =>
  product.value ? `${product.value.name} — Sportpit` : "Товар — Sportpit",
);
const headDescription = computed(
  () =>
    product.value?.description ||
    "Спортивное питание в интернет-магазине Sportpit",
);
const productSchema = computed(() => {
  if (!product.value) return null;
  const schema = {
    "@context": "https://schema.org",
    "@type": "Product",
    name: product.value.name,
    description: product.value.description,
    brand: {
      "@type": "Brand",
      name: product.value.brand?.name,
    },
    category: product.value.category?.name,
  };
  if (currentVariation.value) {
    schema.offers = {
      "@type": "Offer",
      price: currentVariation.value.price,
      priceCurrency: "RUB",
      availability:
        currentVariation.value.stock_quantity > 0
          ? "https://schema.org/InStock"
          : "https://schema.org/OutOfStock",
    };
  }
  if (product.value.average_rating > 0) {
    schema.aggregateRating = {
      "@type": "AggregateRating",
      ratingValue: product.value.average_rating,
      reviewCount: product.value.reviews?.length || 0,
    };
  }
  return schema;
});

useHead({
  title: headTitle,
  meta: [{ name: "description", content: headDescription }],
  script: computed(() =>
    productSchema.value
      ? [
          {
            type: "application/ld+json",
            innerHTML: JSON.stringify(productSchema.value),
          },
        ]
      : [],
  ),
});

onMounted(async () => {
  try {
    const response = await api.get(`/products/${route.params.slug}`);
    product.value = response.data;
    const mainImg =
      product.value.main_image?.image_path ||
      product.value.images?.find((i) => i.is_main)?.image_path ||
      product.value.images?.[0]?.image_path;
    activeImage.value = mainImg || null;
  } catch (e) {
    console.error(e);
  } finally {
    loading.value = false;
  }
});
</script>
