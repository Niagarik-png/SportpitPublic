<template>
  <div class="container py-4 fade-in" style="max-width: 600px">
    <h1
      class="fw-bold mb-4"
      style="font-family: &quot;Outfit&quot;, sans-serif"
    >
      <User :size="28" class="me-2" /> Личный кабинет
    </h1>

    <div class="card p-4 mb-4" style="border-radius: 16px">
      <div class="d-flex align-items-center gap-3 mb-4">
        <div
          class="d-flex align-items-center justify-content-center rounded-circle"
          style="
            width: 56px;
            height: 56px;
            font-size: 1.5rem;
            background: linear-gradient(135deg, #aaff00, #b388ff);
            color: #0d0d0d;
            font-weight: 700;
          "
        >
          {{ auth.userName?.charAt(0)?.toUpperCase() }}
        </div>
        <div>
          <h5 class="fw-bold mb-0">{{ auth.user?.name }}</h5>
          <span class="text-muted small">{{ auth.user?.email }}</span>
        </div>
      </div>

      <div class="d-flex flex-column gap-2">
        <div class="d-flex justify-content-between py-2 border-bottom">
          <span class="text-muted">Телефон</span>
          <span class="fw-semibold">{{ auth.user?.phone || "Не указан" }}</span>
        </div>
        <div class="d-flex justify-content-between py-2">
          <span class="text-muted">Дата регистрации</span>
          <span>{{ formatDate(auth.user?.created_at) }}</span>
        </div>
      </div>
    </div>

    <!-- Change password -->
    <div class="card p-4 mb-4" style="border-radius: 16px">
      <h5 class="fw-semibold mb-3">
        <Lock :size="18" class="me-1" /> Сменить пароль
      </h5>
      <form @submit.prevent="changePassword">
        <div class="mb-3">
          <label for="pw-current" class="form-label small fw-semibold"
            >Текущий пароль</label
          >
          <input
            id="pw-current"
            v-model="pw.current"
            type="password"
            class="form-control"
            required
            style="border-radius: 12px"
          />
        </div>
        <div class="mb-3">
          <label for="pw-new" class="form-label small fw-semibold"
            >Новый пароль</label
          >
          <input
            id="pw-new"
            v-model="pw.newPassword"
            type="password"
            class="form-control"
            required
            minlength="6"
            style="border-radius: 12px"
          />
          <div
            v-if="pw.newPassword && pw.newPassword.length < 6"
            class="text-danger small mt-1"
          >
            Минимум 6 символов
          </div>
        </div>
        <div class="mb-3">
          <label for="pw-confirm" class="form-label small fw-semibold"
            >Подтвердите новый пароль</label
          >
          <input
            id="pw-confirm"
            v-model="pw.confirm"
            type="password"
            class="form-control"
            required
            style="border-radius: 12px"
          />
          <div
            v-if="pw.confirm && pw.newPassword !== pw.confirm"
            class="text-danger small mt-1"
          >
            Пароли не совпадают
          </div>
        </div>
        <button
          type="submit"
          class="btn btn-dark rounded-pill px-4"
          :disabled="
            pwLoading ||
            pw.newPassword?.length < 6 ||
            pw.newPassword !== pw.confirm
          "
        >
          {{ pwLoading ? "Сохранение..." : "Сменить пароль" }}
        </button>
        <div
          v-if="pwMessage"
          class="alert mt-2"
          :class="pwError ? 'alert-danger' : 'alert-success'"
          style="border-radius: 12px"
        >
          {{ pwMessage }}
        </div>
      </form>
    </div>

    <div class="d-flex flex-column gap-2">
      <router-link to="/orders" class="btn btn-outline-dark btn-lg rounded-pill"
        ><Package :size="18" class="me-1" /> Мои заказы</router-link
      >
      <button
        @click="logout"
        class="btn btn-outline-danger btn-lg rounded-pill"
      >
        Выйти из аккаунта
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from "vue";
import { useRouter } from "vue-router";
import { useHead } from "@vueuse/head";
import { User, Lock, Package } from "lucide-vue-next";
import { useAuthStore } from "../stores/auth";
import { useCartStore } from "../stores/cart";
import api from "../services/api";

useHead({
  title: "Личный кабинет — Sportpit",
  meta: [
    {
      name: "description",
      content: "Управление профилем и настройки аккаунта Sportpit.",
    },
  ],
});

const router = useRouter();
const auth = useAuthStore();
const cart = useCartStore();

const pw = reactive({ current: "", newPassword: "", confirm: "" });
const pwLoading = ref(false);
const pwMessage = ref("");
const pwError = ref(false);

const formatDate = (date) =>
  date ? new Date(date).toLocaleDateString("ru-RU") : "—";

const changePassword = async () => {
  pwLoading.value = true;
  pwMessage.value = "";
  try {
    await api.put("/password", {
      current_password: pw.current,
      password: pw.newPassword,
      password_confirmation: pw.confirm,
    });
    pwMessage.value = "Пароль успешно изменён!";
    pwError.value = false;
    pw.current = "";
    pw.newPassword = "";
    pw.confirm = "";
  } catch (e) {
    pwMessage.value = e.response?.data?.message || "Ошибка при смене пароля";
    pwError.value = true;
  } finally {
    pwLoading.value = false;
  }
};

const logout = async () => {
  await auth.logout();
  cart.clearCartLocal();
  router.push("/");
};
</script>
