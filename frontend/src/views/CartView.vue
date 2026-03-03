<template>
  <div class="container py-4 fade-in">
    <h1
      class="fw-bold mb-4"
      style="font-family: &quot;Outfit&quot;, sans-serif"
    >
      <ShoppingCart :size="28" class="me-2" /> Корзина
    </h1>

    <div v-if="cart.loading" class="text-center py-5">
      <div class="spinner-border text-dark" role="status"></div>
    </div>

    <div v-else-if="cart.items.length === 0" class="text-center py-5">
      <p class="fs-1 mb-3"><ShoppingCart :size="48" class="text-muted" /></p>
      <h4 class="fw-semibold mb-2">Корзина пуста</h4>
      <p class="text-muted mb-4">Добавьте товары из каталога</p>
      <router-link to="/catalog" class="btn btn-dark rounded-pill px-4"
        >Перейти в каталог</router-link
      >
    </div>

    <div v-else class="row g-4">
      <div class="col-lg-8">
        <div
          v-for="item in cart.items"
          :key="item.id"
          class="card p-3 mb-3"
          style="border-radius: 16px"
        >
          <div class="d-flex gap-3 align-items-center">
            <div
              class="bg-light rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
              style="width: 80px; height: 80px"
            >
              <Dumbbell :size="32" class="text-muted" />
            </div>
            <div class="flex-grow-1">
              <router-link
                :to="`/product/${item.variation?.product?.slug}`"
                class="text-decoration-none text-body"
              >
                <h6 class="fw-semibold mb-1">
                  {{ item.variation?.product?.name }}
                </h6>
              </router-link>
              <p class="text-muted small mb-1">
                {{ item.variation?.flavor || "" }}
                {{
                  item.variation?.weight ? `• ${item.variation.weight} г` : ""
                }}
              </p>
              <span class="fw-bold"
                >{{ formatPrice(item.variation?.price) }} ₽</span
              >
            </div>
            <div class="d-flex flex-column align-items-end gap-2">
              <div class="qty-selector">
                <button
                  @click="updateQty(item.id, item.quantity - 1)"
                  class="qty-selector__btn"
                  :disabled="item.quantity <= 1"
                >
                  −
                </button>
                <span class="qty-selector__value">{{ item.quantity }}</span>
                <button
                  @click="updateQty(item.id, item.quantity + 1)"
                  class="qty-selector__btn"
                >
                  +
                </button>
              </div>
              <button
                @click="removeItem(item.id)"
                class="btn btn-sm text-danger p-0"
              >
                ✕ Удалить
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div
          class="card p-4 sticky-top"
          style="border-radius: 16px; top: 100px"
        >
          <h5 class="fw-bold mb-3">Итого</h5>
          <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">Товары ({{ cart.count }})</span>
            <span class="fw-semibold">{{ formatPrice(cart.total) }} ₽</span>
          </div>
          <hr />
          <div class="d-flex justify-content-between mb-4">
            <span class="fw-bold fs-5">К оплате</span>
            <span class="fw-bold fs-5" style="color: #aaff00"
              >{{ formatPrice(cart.total) }} ₽</span
            >
          </div>
          <router-link
            to="/checkout"
            class="btn btn-lime btn-lg w-100 rounded-pill"
          >
            Оформить заказ
          </router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from "vue";
import { useHead } from "@vueuse/head";
import { ShoppingCart, Dumbbell } from "lucide-vue-next";
import { useCartStore } from "../stores/cart";

useHead({
  title: "Корзина — Sportpit",
  meta: [
    {
      name: "description",
      content: "Ваша корзина покупок в интернет-магазине Sportpit.",
    },
  ],
});

const cart = useCartStore();

const formatPrice = (price) => Number(price || 0).toLocaleString("ru-RU");

const updateQty = async (cartItemId, newQty) => {
  if (newQty < 1) return;
  try {
    await cart.updateQuantity(cartItemId, newQty);
  } catch (e) {
    alert(e.response?.data?.message || "Ошибка");
  }
};

const removeItem = async (cartItemId) => {
  await cart.removeItem(cartItemId);
};

onMounted(() => {
  cart.fetchCart();
});
</script>
