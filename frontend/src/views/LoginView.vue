<template>
  <div class="container py-4 fade-in" style="max-width: 500px">
    <h1
      class="fw-bold text-center mb-4"
      style="font-family: &quot;Outfit&quot;, sans-serif"
    >
      Вход
    </h1>

    <div class="card p-4" style="border-radius: 16px">
      <form @submit.prevent="handleLogin" novalidate>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Email</label>
          <input
            v-model="email"
            @blur="touchField('email')"
            @input="validateEmail"
            type="email"
            class="form-control"
            :class="{ 'is-invalid': touched.email && errors.email }"
            placeholder="user@sportpit.ru"
            style="border-radius: 12px"
          />
          <div v-if="touched.email && errors.email" class="invalid-feedback">
            {{ errors.email }}
          </div>
        </div>
        <div class="mb-4">
          <label class="form-label small fw-semibold">Пароль</label>
          <input
            v-model="password"
            @blur="touchField('password')"
            @input="validatePassword"
            type="password"
            class="form-control"
            :class="{ 'is-invalid': touched.password && errors.password }"
            placeholder="Введите пароль"
            style="border-radius: 12px"
          />
          <div
            v-if="touched.password && errors.password"
            class="invalid-feedback"
          >
            {{ errors.password }}
          </div>
        </div>
        <button
          type="submit"
          class="btn btn-dark btn-lg w-100 rounded-pill"
          :disabled="loading || !isFormValid"
        >
          {{ loading ? "Вход..." : "Войти" }}
        </button>
      </form>

      <div
        v-if="serverError"
        class="alert alert-danger mt-3"
        style="border-radius: 12px"
      >
        {{ serverError }}
      </div>

      <p class="text-center text-muted mt-3 mb-0 small">
        Нет аккаунта?
        <router-link
          to="/register"
          class="fw-semibold text-decoration-none"
          style="color: #aaff00"
          >Зарегистрируйтесь</router-link
        >
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from "vue";
import { useRouter, useRoute } from "vue-router";
import { useAuthStore } from "../stores/auth";
import { useCartStore } from "../stores/cart";

const router = useRouter();
const route = useRoute();
const auth = useAuthStore();
const cart = useCartStore();

const email = ref("");
const password = ref("");
const loading = ref(false);
const serverError = ref("");
const errors = ref({ email: "", password: "" });
const touched = ref({ email: false, password: false });

const touchField = (field) => {
  touched.value[field] = true;
};

const validateEmail = () => {
  if (!email.value) {
    errors.value.email = "Введите email";
    return;
  }
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
    errors.value.email = "Некорректный формат email";
    return;
  }
  errors.value.email = "";
};

const validatePassword = () => {
  if (!password.value) {
    errors.value.password = "Введите пароль";
    return;
  }
  if (password.value.length < 6) {
    errors.value.password = "Минимум 6 символов";
    return;
  }
  errors.value.password = "";
};

const isFormValid = computed(
  () =>
    email.value &&
    password.value.length >= 6 &&
    !errors.value.email &&
    !errors.value.password,
);

const handleLogin = async () => {
  touched.value = { email: true, password: true };
  validateEmail();
  validatePassword();
  if (!isFormValid.value) return;

  loading.value = true;
  serverError.value = "";
  try {
    await auth.login(email.value, password.value);
    await cart.fetchCart();
    router.push(route.query.redirect || "/");
  } catch (e) {
    serverError.value =
      e.response?.data?.message || "Неверный email или пароль";
  } finally {
    loading.value = false;
  }
};
</script>
