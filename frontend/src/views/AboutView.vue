<template>
  <div class="fade-in">
    <div class="container py-5" style="max-width: 800px">
      <h1
        class="fw-bold mb-4"
        style="font-family: &quot;Outfit&quot;, sans-serif"
      >
        О нас
      </h1>

      <div class="card p-4 mb-4" style="border-radius: 16px">
        <h4 class="fw-semibold mb-3">
          <Trophy :size="20" class="me-1" /> Sportpit — ваш надёжный партнёр
        </h4>
        <p>
          Мы — интернет-магазин спортивного питания, специализирующийся на
          продаже качественных добавок от мировых брендов. Наша миссия — помочь
          каждому спортсмену достигнуть поставленных целей с помощью правильного
          питания.
        </p>
        <p>
          Мы работаем только с проверенными производителями: Optimum Nutrition,
          BSN, MuscleTech, Dymatize, MyProtein и Rule One. Все товары имеют
          сертификаты качества и хранятся в соответствии с требованиями
          производителей.
        </p>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-md-4">
          <div class="bento-card bento-card--dark text-center py-4">
            <div class="fs-1 mb-2"><Package :size="40" /></div>
            <h5 class="fw-bold">500+</h5>
            <p class="small mb-0">Доставленных заказов</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="bento-card bento-card--lime text-center py-4">
            <div class="fs-1 mb-2"><Dumbbell :size="40" /></div>
            <h5 class="fw-bold">50+</h5>
            <p class="small mb-0">Товаров в каталоге</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="bento-card bento-card--violet text-center py-4">
            <div class="fs-1 mb-2"><Star :size="40" /></div>
            <h5 class="fw-bold">6</h5>
            <p class="small mb-0">Мировых брендов</p>
          </div>
        </div>
      </div>

      <div class="card p-4" style="border-radius: 16px">
        <h4 class="fw-semibold mb-3">Наши преимущества</h4>
        <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
          <li>
            <CheckCircle :size="16" class="text-success me-1" />
            <strong>Оригинальная продукция</strong> — работаем с официальными
            дистрибьюторами
          </li>
          <li>
            <CheckCircle :size="16" class="text-success me-1" />
            <strong>Безопасное хранение</strong> — соблюдаем температурный режим
          </li>
          <li>
            <CheckCircle :size="16" class="text-success me-1" />
            <strong>Быстрая доставка</strong> — отправка в день заказа
          </li>
          <li>
            <CheckCircle :size="16" class="text-success me-1" />
            <strong>Бесплатная доставка</strong> — при заказе от 5 000 ₽
          </li>
          <li>
            <CheckCircle :size="16" class="text-success me-1" />
            <strong>Консультации</strong> — поможем с выбором спортивного
            питания
          </li>
        </ul>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useHead } from "@vueuse/head";
import { Trophy, Package, Dumbbell, Star, CheckCircle } from "lucide-vue-next";

useHead({
  title: "О нас — Sportpit",
  meta: [
    {
      name: "description",
      content:
        "Sportpit — ваш надёжный партнёр. Оригинальная продукция от мировых брендов спортивного питания.",
    },
  ],
  script: [
    {
      type: "application/ld+json",
      innerHTML: JSON.stringify({
        "@context": "https://schema.org",
        "@type": "AboutPage",
        name: "О нас — Sportpit",
        description:
          "Интернет-магазин спортивного питания Sportpit. Оригинальная продукция от мировых брендов.",
        mainEntity: {
          "@type": "Organization",
          name: "Sportpit",
          url: "https://sportpit.ru",
          description: "Интернет-магазин спортивного питания",
        },
      }),
    },
  ],
});
</script>
