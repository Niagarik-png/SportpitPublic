<template>
  <div class="fade-in">
    <div class="container py-5" style="max-width: 800px">
      <h1
        class="fw-bold mb-4"
        style="font-family: &quot;Outfit&quot;, sans-serif"
      >
        <Truck :size="28" class="me-2" /> Доставка
      </h1>

      <div class="alert alert-success mb-4" style="border-radius: 12px">
        <PartyPopper :size="16" class="me-1" />
        <strong>Бесплатная доставка</strong> при заказе от 5 000 ₽!
      </div>

      <div class="card p-4 mb-4" style="border-radius: 16px">
        <h4 class="fw-semibold mb-3">Способы доставки</h4>
        <div class="table-responsive">
          <table class="table table-borderless mb-0">
            <thead>
              <tr class="border-bottom">
                <th>Способ</th>
                <th>Сроки</th>
                <th>Стоимость</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><strong>Эконом</strong></td>
                <td>7-10 рабочих дней</td>
                <td>300 ₽</td>
              </tr>
              <tr>
                <td><strong>Стандарт</strong></td>
                <td>3-5 рабочих дней</td>
                <td>500 ₽</td>
              </tr>
              <tr>
                <td><strong>Карго</strong></td>
                <td>2-3 рабочих дня</td>
                <td>800 ₽</td>
              </tr>
              <tr>
                <td><strong>Экспресс</strong></td>
                <td>1-2 рабочих дня</td>
                <td>1 200 ₽</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="card p-4 mb-4" style="border-radius: 16px">
        <h4 class="fw-semibold mb-3">
          <MapPin :size="20" class="me-1" /> Зона доставки
        </h4>
        <p>
          Мы доставляем товары по всей территории России. Все заказы
          отправляются со склада в Москве. После оформления заказа вы получите
          трекинг-номер для отслеживания посылки.
        </p>
      </div>

      <div class="card p-4" style="border-radius: 16px">
        <h4 class="fw-semibold mb-3">
          <ClipboardList :size="20" class="me-1" /> Важная информация
        </h4>
        <ul class="mb-0">
          <li class="mb-2">Доставка осуществляется в рабочие дни (Пн-Пт)</li>
          <li class="mb-2">При получении проверьте целостность упаковки</li>
          <li class="mb-2">Хрупкие товары упаковываются дополнительно</li>
          <li>При возникновении вопросов свяжитесь с нами: info@sportpit.ru</li>
        </ul>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useHead } from "@vueuse/head";
import { Truck, PartyPopper, MapPin, ClipboardList } from "lucide-vue-next";

useHead({
  title: "Доставка — Sportpit",
  meta: [
    {
      name: "description",
      content:
        "Способы и сроки доставки спортивного питания. Бесплатная доставка при заказе от 5 000 ₽.",
    },
  ],
});
</script>
