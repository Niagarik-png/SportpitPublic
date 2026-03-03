<template>
  <footer class="mt-5 py-5 border-top">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4 col-md-6">
          <h5
            class="fw-bold mb-3"
            style="font-family: &quot;Outfit&quot;, sans-serif"
          >
            Sportpit
          </h5>
          <p class="text-muted small">
            Интернет-магазин спортивного питания. Качественные добавки от
            мировых брендов для достижения ваших целей.
          </p>
        </div>
        <div class="col-lg-2 col-md-6">
          <h6 class="fw-semibold mb-3">Каталог</h6>
          <ul class="list-unstyled">
            <li class="mb-2">
              <router-link
                to="/catalog/protein"
                class="text-muted text-decoration-none small"
                >Протеин</router-link
              >
            </li>
            <li class="mb-2">
              <router-link
                to="/catalog/bcaa"
                class="text-muted text-decoration-none small"
                >BCAA</router-link
              >
            </li>
            <li class="mb-2">
              <router-link
                to="/catalog/creatine"
                class="text-muted text-decoration-none small"
                >Креатин</router-link
              >
            </li>
            <li class="mb-2">
              <router-link
                to="/catalog/gainer"
                class="text-muted text-decoration-none small"
                >Гейнер</router-link
              >
            </li>
          </ul>
        </div>
        <div class="col-lg-2 col-md-6">
          <h6 class="fw-semibold mb-3">Информация</h6>
          <ul class="list-unstyled">
            <li class="mb-2">
              <router-link
                to="/about"
                class="text-muted text-decoration-none small"
                >О нас</router-link
              >
            </li>
            <li class="mb-2">
              <router-link
                to="/delivery"
                class="text-muted text-decoration-none small"
                >Доставка</router-link
              >
            </li>
            <li class="mb-2">
              <router-link
                to="/payment"
                class="text-muted text-decoration-none small"
                >Оплата</router-link
              >
            </li>
            <li class="mb-2">
              <router-link
                to="/contacts"
                class="text-muted text-decoration-none small"
                >Контакты</router-link
              >
            </li>
          </ul>
        </div>
        <div class="col-lg-4 col-md-6">
          <h6 class="fw-semibold mb-3">Контакты</h6>
          <ul class="list-unstyled text-muted small">
            <li class="mb-2">
              <Phone :size="14" class="me-1" /> +7 (999) 999-99-99
            </li>
            <li class="mb-2">
              <Mail :size="14" class="me-1" /> info@sportpit.ru
            </li>
            <li class="mb-2">
              <MapPin :size="14" class="me-1" /> Ижевск, ул. Ленина, д.62
            </li>
          </ul>
        </div>
      </div>
      <hr class="my-4" />
      <div
        class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2"
      >
        <p class="text-muted small mb-0">
          © 2026 Sportpit. Все права защищены.
        </p>
        <p class="text-muted small mb-0">
          Niagarik with <Heart :size="14" class="text-danger" />
        </p>
      </div>
    </div>
  </footer>
</template>

<script setup>
import { Phone, Mail, MapPin, Heart } from "lucide-vue-next";
</script>
