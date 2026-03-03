<template>
  <div class="container py-4 fade-in" style="max-width: 500px">
    <h1
      class="fw-bold text-center mb-4"
      style="font-family: &quot;Outfit&quot;, sans-serif"
    >
      Регистрация
    </h1>

    <div class="card p-4" style="border-radius: 16px">
      <form @submit.prevent="handleRegister" novalidate>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Имя и фамилия</label>
          <input
            v-model="form.name"
            @blur="touchField('name')"
            @input="validateName"
            type="text"
            class="form-control"
            :class="fieldClass('name')"
            placeholder="Иван Петров"
            style="border-radius: 12px"
          />
          <div v-if="touched.name && errors.name" class="invalid-feedback">
            {{ errors.name }}
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Email</label>
          <input
            v-model="form.email"
            @blur="touchField('email')"
            @input="validateEmail"
            type="email"
            class="form-control"
            :class="fieldClass('email')"
            placeholder="email@example.com"
            style="border-radius: 12px"
          />
          <div v-if="touched.email && errors.email" class="invalid-feedback">
            {{ errors.email }}
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Телефон</label>
          <input
            v-model="form.phone"
            v-maska="phoneMaskOptions"
            @blur="touchField('phone')"
            @input="validatePhone"
            type="tel"
            class="form-control"
            :class="fieldClass('phone')"
            placeholder="+7 (900) 123-45-67"
            style="border-radius: 12px"
          />
          <div v-if="touched.phone && errors.phone" class="invalid-feedback">
            {{ errors.phone }}
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Пароль</label>
          <input
            v-model="form.password"
            @blur="touchField('password')"
            @input="validatePassword"
            type="password"
            class="form-control"
            :class="fieldClass('password')"
            placeholder="Минимум 6 символов"
            style="border-radius: 12px"
          />
          <div
            v-if="touched.password && errors.password"
            class="invalid-feedback"
          >
            {{ errors.password }}
          </div>
        </div>
        <div class="mb-4">
          <label class="form-label small fw-semibold">Подтвердите пароль</label>
          <input
            v-model="form.password_confirmation"
            @blur="touchField('confirm')"
            @input="validateConfirm"
            type="password"
            class="form-control"
            :class="fieldClass('confirm')"
            placeholder="Повторите пароль"
            style="border-radius: 12px"
          />
          <div
            v-if="touched.confirm && errors.confirm"
            class="invalid-feedback"
          >
            {{ errors.confirm }}
          </div>
        </div>
        <button
          type="submit"
          class="btn btn-lime btn-lg w-100 rounded-pill"
          :disabled="loading || !isFormValid"
        >
          {{ loading ? "Регистрация..." : "Зарегистрироваться" }}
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
        Уже есть аккаунт?
        <router-link
          to="/login"
          class="fw-semibold text-decoration-none"
          style="color: #aaff00"
          >Войдите</router-link
        >
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed } from "vue";
import { useRouter } from "vue-router";
import { vMaska } from "maska/vue";
import { useAuthStore } from "../stores/auth";

const router = useRouter();
const auth = useAuthStore();

const form = reactive({
  name: "",
  email: "",
  phone: "",
  password: "",
  password_confirmation: "",
});
const errors = ref({
  name: "",
  email: "",
  phone: "",
  password: "",
  confirm: "",
});
const touched = ref({
  name: false,
  email: false,
  phone: false,
  password: false,
  confirm: false,
});
const loading = ref(false);
const serverError = ref("");

const touchField = (f) => {
  touched.value[f] = true;
};

const fieldClass = (f) => ({
  "is-invalid": touched.value[f] && errors.value[f],
  "is-valid":
    touched.value[f] &&
    !errors.value[f] &&
    form[f === "confirm" ? "password_confirmation" : f],
});

const validateName = () => {
  if (!form.name.trim()) {
    errors.value.name = "Введите имя и фамилию";
    return;
  }
  if (form.name.trim().length < 2) {
    errors.value.name = "Имя слишком короткое";
    return;
  }
  if (!/^[а-яА-ЯёЁa-zA-Z\s-]+$/.test(form.name)) {
    errors.value.name = "Имя может содержать только буквы, пробелы и дефис";
    return;
  }
  errors.value.name = "";
};

const validateEmail = () => {
  if (!form.email) {
    errors.value.email = "Введите email";
    return;
  }
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email)) {
    errors.value.email = "Некорректный формат email";
    return;
  }
  errors.value.email = "";
};

const phoneMaskOptions = { mask: "+7 (###) ###-##-##" };

const validatePhone = () => {
  if (!form.phone) {
    errors.value.phone = "";
    return;
  } // phone is optional
  // With mask applied, check if all 10 digits are filled
  const digits = form.phone.replace(/\D/g, "");
  if (digits.length < 11) {
    errors.value.phone = "Введите номер полностью";
    return;
  }
  errors.value.phone = "";
};

const validatePassword = () => {
  if (!form.password) {
    errors.value.password = "Введите пароль";
    return;
  }
  if (form.password.length < 6) {
    errors.value.password = "Минимум 6 символов";
    return;
  }
  errors.value.password = "";
  if (form.password_confirmation) validateConfirm();
};

const validateConfirm = () => {
  if (!form.password_confirmation) {
    errors.value.confirm = "Подтвердите пароль";
    return;
  }
  if (form.password !== form.password_confirmation) {
    errors.value.confirm = "Пароли не совпадают";
    return;
  }
  errors.value.confirm = "";
};

const isFormValid = computed(
  () =>
    form.name &&
    form.email &&
    form.password.length >= 6 &&
    form.password === form.password_confirmation &&
    !errors.value.name &&
    !errors.value.email &&
    !errors.value.phone &&
    !errors.value.password &&
    !errors.value.confirm,
);

const handleRegister = async () => {
  Object.keys(touched.value).forEach((k) => (touched.value[k] = true));
  validateName();
  validateEmail();
  validatePhone();
  validatePassword();
  validateConfirm();
  if (!isFormValid.value) return;

  loading.value = true;
  serverError.value = "";
  try {
    await auth.register(form);
    router.push("/");
  } catch (e) {
    const errs = e.response?.data?.errors;
    if (errs) {
      serverError.value = Object.values(errs).flat().join(". ");
    } else {
      serverError.value = e.response?.data?.message || "Ошибка регистрации";
    }
  } finally {
    loading.value = false;
  }
};
</script>
