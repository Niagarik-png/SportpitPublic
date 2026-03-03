<template>
  <div class="container py-4 fade-in">
    <h1
      class="fw-bold mb-4"
      style="font-family: &quot;Outfit&quot;, sans-serif"
    >
      <Package :size="28" class="me-2" /> Мои заказы
    </h1>

    <div v-if="loading" class="text-center py-5">
      <div class="spinner-border text-dark" role="status"></div>
    </div>

    <div v-else-if="orders.length === 0" class="text-center py-5">
      <p class="fs-1 mb-3"><Package :size="48" class="text-muted" /></p>
      <h4 class="fw-semibold">Заказов пока нет</h4>
      <router-link to="/catalog" class="btn btn-dark rounded-pill px-4 mt-3"
        >Перейти в каталог</router-link
      >
    </div>

    <div v-else class="d-flex flex-column gap-3">
      <div
        v-for="order in orders"
        :key="order.id"
        class="card p-4"
        style="border-radius: 16px"
      >
        <div
          class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3"
        >
          <div>
            <h6 class="fw-bold mb-1">Заказ #{{ order.id }}</h6>
            <span class="text-muted small">{{
              formatDate(order.created_at)
            }}</span>
          </div>
          <div class="text-end">
            <span
              class="badge rounded-pill px-3 py-2"
              :class="statusClass(order.status?.name)"
            >
              {{ order.status?.name }}
            </span>
          </div>
        </div>

        <div
          v-for="item in order.items"
          :key="item.id"
          class="d-flex justify-content-between mb-2"
        >
          <span class="text-muted small"
            >{{ item.variation?.product?.name }} × {{ item.quantity }}</span
          >
          <span class="small"
            >{{ formatPrice(item.price_at_purchase * item.quantity) }} ₽</span
          >
        </div>

        <hr />
        <div
          class="d-flex justify-content-between align-items-center flex-wrap gap-2"
        >
          <div class="text-muted small">
            <span v-if="order.delivery"
              ><Truck :size="14" class="me-1" />{{
                deliveryLabel(order.delivery.delivery_method)
              }}</span
            >
            <span v-if="order.delivery?.tracking_number" class="ms-2">
              Трек: <strong>{{ order.delivery.tracking_number }}</strong>
            </span>
          </div>
          <span class="fw-bold fs-5"
            >{{ formatPrice(order.total_price) }} ₽</span
          >
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import { useHead } from "@vueuse/head";
import { Package, Truck } from "lucide-vue-next";
import api from "../services/api";

useHead({
  title: "Мои заказы — Sportpit",
  meta: [
    {
      name: "description",
      content: "История ваших заказов в интернет-магазине Sportpit.",
    },
  ],
});

const orders = ref([]);
const loading = ref(true);

const formatPrice = (price) => Number(price || 0).toLocaleString("ru-RU");
const formatDate = (date) =>
  new Date(date).toLocaleDateString("ru-RU", {
    day: "numeric",
    month: "long",
    year: "numeric",
  });

const statusClass = (status) => {
  const map = {
    Новый: "bg-primary text-white",
    "В обработке": "bg-warning text-dark",
    Отправлен: "bg-info text-dark",
    Доставлен: "bg-success text-dark",
    Отменён: "bg-danger text-white",
  };
  return map[status] || "bg-secondary";
};

const deliveryLabel = (method) => {
  const map = {
    economy: "Эконом",
    regular: "Стандарт",
    cargo: "Карго",
    express: "Экспресс",
  };
  return map[method] || method;
};

onMounted(async () => {
  try {
    const response = await api.get("/orders");
    orders.value = response.data.data;
  } catch (e) {
    console.error(e);
  } finally {
    loading.value = false;
  }
});
</script>
