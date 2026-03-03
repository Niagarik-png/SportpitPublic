<template>
  <router-link
    :to="`/product/${product.slug}`"
    class="card product-card h-100 text-decoration-none"
  >
    <div class="position-relative">
      <div
        class="product-card__img d-flex align-items-center justify-content-center bg-light"
        style="height: 200px"
      >
        <img
          v-if="mainImage"
          :src="apiBase + mainImage"
          alt=""
          style="width: 100%; height: 100%; object-fit: cover"
        />
        <Dumbbell v-else :size="48" class="text-muted" />
      </div>
      <span v-if="flavorCount > 1" class="product-card__badge">
        {{ flavorCount }} {{ declenseFlavor(flavorCount) }}
      </span>
    </div>
    <div class="card-body p-3">
      <p class="text-muted small mb-1">{{ product.brand?.name }}</p>
      <h6
        class="card-title fw-semibold mb-2 text-body"
        style="line-height: 1.3"
      >
        {{ product.name }}
      </h6>
      <div class="d-flex align-items-center gap-2 mb-2">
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
        <span v-if="product.reviews_count" class="text-muted small"
          >({{ product.reviews_count }})</span
        >
      </div>
      <p class="price fw-bold fs-5 mb-0">
        от {{ formatPrice(product.min_price) }} ₽
      </p>
    </div>
  </router-link>
</template>

<script setup>
import { computed } from "vue";
import { Dumbbell } from "lucide-vue-next";

const apiBase = "http://127.0.0.1:8000";

const props = defineProps({
  product: { type: Object, required: true },
});

const mainImage = computed(() => {
  const main =
    props.product.main_image?.image_path ||
    props.product.images?.find((i) => i.is_main)?.image_path;
  return main || props.product.images?.[0]?.image_path || null;
});

const flavorCount = computed(() => {
  const flavors = props.product.variations?.filter((v) => v.flavor);
  return flavors?.length || 0;
});

const declenseFlavor = (n) => {
  const mod100 = n % 100;
  const mod10 = n % 10;
  if (mod100 >= 11 && mod100 <= 14) return "вкусов";
  if (mod10 === 1) return "вкус";
  if (mod10 >= 2 && mod10 <= 4) return "вкуса";
  return "вкусов";
};

const formatPrice = (price) => Number(price).toLocaleString("ru-RU");
</script>
