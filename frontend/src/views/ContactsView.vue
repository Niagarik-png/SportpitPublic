<template>
  <div class="fade-in">
    <div class="container py-5" style="max-width: 800px">
      <h1
        class="fw-bold mb-4"
        style="font-family: &quot;Outfit&quot;, sans-serif"
      >
        <Phone :size="28" class="me-2" /> Контакты
      </h1>

      <div class="row g-4">
        <div class="col-md-6">
          <div class="card p-4 h-100" style="border-radius: 16px">
            <h4 class="fw-semibold mb-3">Связаться с нами</h4>
            <div class="d-flex flex-column gap-3">
              <div class="d-flex align-items-center gap-3">
                <Phone :size="24" class="flex-shrink-0" />
                <div>
                  <strong>Телефон</strong>
                  <p class="text-muted small mb-0">+7 (800) 555-35-35</p>
                </div>
              </div>
              <div class="d-flex align-items-center gap-3">
                <Mail :size="24" class="flex-shrink-0" />
                <div>
                  <strong>Email</strong>
                  <p class="text-muted small mb-0">info@sportpit.ru</p>
                </div>
              </div>
              <div class="d-flex align-items-center gap-3">
                <MapPin :size="24" class="flex-shrink-0" />
                <div>
                  <strong>Адрес</strong>
                  <p class="text-muted small mb-0">
                    г. Москва, ул. Спортивная, д. 1
                  </p>
                </div>
              </div>
              <div class="d-flex align-items-center gap-3">
                <Clock :size="24" class="flex-shrink-0" />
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
            <h4 class="fw-semibold mb-3">
              <Mail :size="20" class="me-1" /> Обратная связь
            </h4>
            <form @submit.prevent="submitForm">
              <div class="mb-3">
                <label for="contact-name" class="form-label small fw-semibold"
                  >Ваше имя</label
                >
                <input
                  id="contact-name"
                  v-model="form.name"
                  type="text"
                  class="form-control"
                  placeholder="Ваше имя"
                  required
                  style="border-radius: 12px"
                />
              </div>
              <div class="mb-3">
                <label for="contact-email" class="form-label small fw-semibold"
                  >Email</label
                >
                <input
                  id="contact-email"
                  v-model="form.email"
                  type="email"
                  class="form-control"
                  placeholder="Email"
                  required
                  style="border-radius: 12px"
                />
              </div>
              <div class="mb-3">
                <label
                  for="contact-message"
                  class="form-label small fw-semibold"
                  >Сообщение</label
                >
                <textarea
                  id="contact-message"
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
                <CheckCircle :size="16" class="me-1" /> Сообщение отправлено! Мы
                ответим в течение 24 часов.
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
import { useHead } from "@vueuse/head";
import { Phone, Mail, MapPin, Clock, CheckCircle } from "lucide-vue-next";

useHead({
  title: "Контакты — Sportpit",
  meta: [
    {
      name: "description",
      content:
        "Контакты интернет-магазина Sportpit. Телефон, email, адрес и форма обратной связи.",
    },
  ],
  script: [
    {
      type: "application/ld+json",
      innerHTML: JSON.stringify({
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        name: "Sportpit",
        telephone: "+7 (800) 555-35-35",
        email: "info@sportpit.ru",
        url: "https://sportpit.ru",
        address: {
          "@type": "PostalAddress",
          streetAddress: "ул. Спортивная, д. 1",
          addressLocality: "Москва",
          addressCountry: "RU",
        },
        openingHoursSpecification: [
          {
            "@type": "OpeningHoursSpecification",
            dayOfWeek: ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
            opens: "09:00",
            closes: "20:00",
          },
          {
            "@type": "OpeningHoursSpecification",
            dayOfWeek: ["Saturday", "Sunday"],
            opens: "10:00",
            closes: "18:00",
          },
        ],
      }),
    },
  ],
});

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
