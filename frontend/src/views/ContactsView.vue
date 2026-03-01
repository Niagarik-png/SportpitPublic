<template>
  <div class="fade-in">
    <div class="container py-5" style="max-width: 800px">
      <h1
        class="fw-bold mb-4"
        style="font-family: &quot;Outfit&quot;, sans-serif"
      >
        📞 Контакты
      </h1>

      <div class="row g-4">
        <div class="col-md-6">
          <div class="card p-4 h-100" style="border-radius: 16px">
            <h4 class="fw-semibold mb-3">Связаться с нами</h4>
            <div class="d-flex flex-column gap-3">
              <div class="d-flex align-items-center gap-3">
                <span class="fs-4">📞</span>
                <div>
                  <strong>Телефон</strong>
                  <p class="text-muted small mb-0">+7 (800) 555-35-35</p>
                </div>
              </div>
              <div class="d-flex align-items-center gap-3">
                <span class="fs-4">✉️</span>
                <div>
                  <strong>Email</strong>
                  <p class="text-muted small mb-0">info@sportpit.ru</p>
                </div>
              </div>
              <div class="d-flex align-items-center gap-3">
                <span class="fs-4">📍</span>
                <div>
                  <strong>Адрес</strong>
                  <p class="text-muted small mb-0">
                    г. Москва, ул. Спортивная, д. 1
                  </p>
                </div>
              </div>
              <div class="d-flex align-items-center gap-3">
                <span class="fs-4">🕐</span>
                <div>
                  <strong>Режим работы</strong>
                  <p class="text-muted small mb-0">
                    Пн-Пт: 9:00 — 20:00<br />Сб-Вс: 10:00 — 18:00
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="card p-4 h-100" style="border-radius: 16px">
            <h4 class="fw-semibold mb-3">✉️ Обратная связь</h4>
            <form @submit.prevent="submitForm">
              <div class="mb-3">
                <input
                  v-model="form.name"
                  type="text"
                  class="form-control"
                  placeholder="Ваше имя"
                  required
                  style="border-radius: 12px"
                />
              </div>
              <div class="mb-3">
                <input
                  v-model="form.email"
                  type="email"
                  class="form-control"
                  placeholder="Email"
                  required
                  style="border-radius: 12px"
                />
              </div>
              <div class="mb-3">
                <textarea
                  v-model="form.message"
                  class="form-control"
                  rows="4"
                  placeholder="Ваше сообщение..."
                  required
                  style="border-radius: 12px"
                ></textarea>
              </div>
              <button type="submit" class="btn btn-lime rounded-pill px-4">
                Отправить
              </button>
              <div
                v-if="sent"
                class="alert alert-success mt-3"
                style="border-radius: 12px"
              >
                ✅ Сообщение отправлено! Мы ответим в течение 24 часов.
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from "vue";

const form = reactive({ name: "", email: "", message: "" });
const sent = ref(false);

const submitForm = () => {
  sent.value = true;
  setTimeout(() => {
    sent.value = false;
  }, 5000);
  form.name = "";
  form.email = "";
  form.message = "";
};
</script>
