<template>
  <div class="container py-4 fade-in" style="max-width: 720px">
    <h1
      class="fw-bold mb-4"
      style="font-family: &quot;Outfit&quot;, sans-serif"
    >
      Оформление заказа
    </h1>

    <form @submit.prevent="submitOrder" novalidate>
      <!-- Address split into separate fields -->
      <div class="card p-4 mb-3" style="border-radius: 16px">
        <h5 class="fw-semibold mb-3">
          <MapPin :size="18" class="me-1" /> Адрес доставки
        </h5>
        <div class="row g-3">
          <div class="col-md-6">
            <label for="checkout-city" class="form-label small fw-semibold"
              >Город <span class="text-danger">*</span></label
            >
            <select
              id="checkout-city"
              v-model="address.city"
              @blur="v.city = true"
              class="form-select"
              :class="{ 'is-invalid': v.city && !address.city }"
              style="border-radius: 12px"
            >
              <option value="">Выберите город</option>
              <option v-for="c in cities" :key="c" :value="c">{{ c }}</option>
            </select>
            <div v-if="v.city && !address.city" class="invalid-feedback">
              Выберите город
            </div>
          </div>
          <div class="col-md-6">
            <label for="checkout-street" class="form-label small fw-semibold"
              >Улица <span class="text-danger">*</span></label
            >
            <input
              id="checkout-street"
              v-model="address.street"
              @blur="v.street = true"
              type="text"
              class="form-control"
              :class="{ 'is-invalid': v.street && !address.street.trim() }"
              placeholder="ул. Спортивная"
              style="border-radius: 12px"
            />
            <div
              v-if="v.street && !address.street.trim()"
              class="invalid-feedback"
            >
              Введите улицу
            </div>
          </div>
          <div class="col-4">
            <label for="checkout-house" class="form-label small fw-semibold"
              >Дом <span class="text-danger">*</span></label
            >
            <input
              id="checkout-house"
              v-model="address.house"
              @blur="v.house = true"
              type="text"
              class="form-control"
              :class="{ 'is-invalid': v.house && !address.house.trim() }"
              placeholder="12"
              style="border-radius: 12px"
            />
            <div
              v-if="v.house && !address.house.trim()"
              class="invalid-feedback"
            >
              Введите номер дома
            </div>
          </div>
          <div class="col-4">
            <label for="checkout-apartment" class="form-label small fw-semibold"
              >Квартира</label
            >
            <input
              id="checkout-apartment"
              v-model="address.apartment"
              type="text"
              class="form-control"
              placeholder="42"
              style="border-radius: 12px"
            />
          </div>
          <div class="col-4">
            <label for="checkout-zip" class="form-label small fw-semibold"
              >Индекс</label
            >
            <input
              id="checkout-zip"
              v-model="address.zip"
              v-maska="zipMaskOptions"
              @blur="v.zip = true"
              type="text"
              class="form-control"
              :class="{
                'is-invalid': v.zip && address.zip && address.zip.length < 6,
              }"
              placeholder="101000"
              style="border-radius: 12px"
            />
            <div
              v-if="v.zip && address.zip && address.zip.length < 6"
              class="invalid-feedback"
            >
              Индекс — 6 цифр
            </div>
          </div>
        </div>
      </div>

      <!-- Delivery method -->
      <div class="card p-4 mb-3" style="border-radius: 16px">
        <h5 class="fw-semibold mb-3">
          <Truck :size="18" class="me-1" /> Способ доставки
        </h5>

        <div
          v-if="isFreeDelivery"
          class="alert alert-success mb-3"
          style="border-radius: 12px"
        >
          <PartyPopper :size="16" class="me-1" /> Бесплатная доставка! Сумма
          заказа превышает 5 000 ₽
        </div>

        <div class="d-flex flex-column gap-2">
          <label
            v-for="method in deliveryMethods"
            :key="method.value"
            class="d-flex align-items-center gap-3 p-3 rounded-3 border"
            :class="{ 'border-dark border-2': deliveryMethod === method.value }"
            style="border-radius: 12px !important; cursor: pointer"
          >
            <input
              v-model="deliveryMethod"
              :value="method.value"
              type="radio"
              class="form-check-input"
            />
            <div class="flex-grow-1">
              <span class="fw-semibold">{{ method.label }}</span>
              <small class="text-muted d-block">{{ method.description }}</small>
            </div>
            <span class="fw-bold">
              <template v-if="isFreeDelivery">
                <s class="text-muted me-1">{{ method.price }} ₽</s> 0 ₽
              </template>
              <template v-else>{{ method.price }} ₽</template>
            </span>
          </label>
        </div>
      </div>

      <!-- Order summary -->
      <div class="card p-4 mb-4" style="border-radius: 16px">
        <h5 class="fw-semibold mb-3">
          <ClipboardList :size="18" class="me-1" /> Ваш заказ
        </h5>
        <div
          v-for="item in cart.items"
          :key="item.id"
          class="d-flex justify-content-between mb-2"
        >
          <span class="text-muted small"
            >{{ item.variation?.product?.name }} × {{ item.quantity }}</span
          >
          <span class="small fw-semibold"
            >{{ formatPrice(item.variation?.price * item.quantity) }} ₽</span
          >
        </div>
        <hr />
        <div class="d-flex justify-content-between mb-1">
          <span class="text-muted">Товары</span>
          <span>{{ formatPrice(cart.total) }} ₽</span>
        </div>
        <div class="d-flex justify-content-between mb-2">
          <span class="text-muted">Доставка</span>
          <span :class="isFreeDelivery ? 'text-success fw-semibold' : ''">
            {{ isFreeDelivery ? "Бесплатно" : deliveryCost + " ₽" }}
          </span>
        </div>
        <hr />
        <div class="d-flex justify-content-between">
          <span class="fw-bold fs-5">Итого</span>
          <span class="fw-bold fs-5" style="color: #aaff00"
            >{{ formatPrice(orderTotal) }} ₽</span
          >
        </div>
      </div>

      <button
        type="submit"
        class="btn btn-lime btn-lg w-100 rounded-pill"
        :disabled="submitting || !isFormValid"
      >
        {{ submitting ? "Оформление..." : "" }}
        <CheckCircle v-if="!submitting" :size="18" class="me-1" />
        {{ submitting ? "" : "Подтвердить заказ" }}
      </button>

      <div
        v-if="errorMessage"
        class="alert alert-danger mt-3"
        style="border-radius: 12px"
      >
        {{ errorMessage }}
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from "vue";
import { useRouter } from "vue-router";
import { useHead } from "@vueuse/head";
import { vMaska } from "maska/vue";
import {
  MapPin,
  Truck,
  PartyPopper,
  ClipboardList,
  CheckCircle,
} from "lucide-vue-next";
import { useCartStore } from "../stores/cart";
import api from "../services/api";

useHead({
  title: "Оформление заказа — Sportpit",
  meta: [
    {
      name: "description",
      content:
        "Оформление заказа в интернет-магазине Sportpit. Выберите способ доставки и подтвердите заказ.",
    },
  ],
});

const router = useRouter();
const cart = useCartStore();

const address = reactive({
  city: "",
  street: "",
  house: "",
  apartment: "",
  zip: "",
});
const v = reactive({ city: false, street: false, house: false, zip: false });
const zipMaskOptions = { mask: "######" };
const deliveryMethod = ref("regular");
const submitting = ref(false);
const errorMessage = ref("");

const cities = [
  "Москва",
  "Санкт-Петербург",
  "Новосибирск",
  "Екатеринбург",
  "Казань",
  "Нижний Новгород",
  "Челябинск",
  "Самара",
  "Омск",
  "Ростов-на-Дону",
  "Уфа",
  "Красноярск",
  "Воронеж",
  "Пермь",
  "Волгоград",
];

const deliveryMethods = [
  {
    value: "economy",
    label: "Эконом",
    description: "7-10 рабочих дней",
    price: 300,
  },
  {
    value: "regular",
    label: "Стандарт",
    description: "3-5 рабочих дней",
    price: 500,
  },
  {
    value: "cargo",
    label: "Карго",
    description: "2-3 рабочих дня",
    price: 800,
  },
  {
    value: "express",
    label: "Экспресс",
    description: "1-2 рабочих дня",
    price: 1200,
  },
];

const isFreeDelivery = computed(() => Number(cart.total) >= 5000);
const deliveryCost = computed(
  () =>
    deliveryMethods.find((d) => d.value === deliveryMethod.value)?.price || 0,
);
const orderTotal = computed(
  () => Number(cart.total) + (isFreeDelivery.value ? 0 : deliveryCost.value),
);

const isFormValid = computed(() => {
  const zipOk = !address.zip || address.zip.length === 6;
  return address.city && address.street.trim() && address.house.trim() && zipOk;
});

const formatPrice = (price) => Number(price || 0).toLocaleString("ru-RU");

const fullAddress = computed(() => {
  const parts = [address.city, `ул. ${address.street}`, `д. ${address.house}`];
  if (address.apartment) parts.push(`кв. ${address.apartment}`);
  if (address.zip) parts.push(address.zip);
  return parts.join(", ");
});

const submitOrder = async () => {
  // Touch all fields
  Object.keys(v).forEach((k) => (v[k] = true));
  if (!isFormValid.value) return;

  submitting.value = true;
  errorMessage.value = "";
  try {
    await api.post("/checkout", {
      delivery_address: fullAddress.value,
      delivery_method: deliveryMethod.value,
    });
    cart.clearCartLocal();
    router.push({ name: "orders" });
  } catch (e) {
    errorMessage.value =
      e.response?.data?.message || "Ошибка при оформлении заказа";
  } finally {
    submitting.value = false;
  }
};

onMounted(() => {
  if (cart.items.length === 0) cart.fetchCart();
});
</script>
