<template>
  <div class="fade-in">
    <div class="container py-5" style="max-width: 800px">
      <h1
        class="fw-bold mb-4"
        style="font-family: &quot;Outfit&quot;, sans-serif"
      >
        💳 Оплата
      </h1>

      <div class="card p-4 mb-4" style="border-radius: 16px">
        <h4 class="fw-semibold mb-3">Способы оплаты</h4>
        <div class="d-flex flex-column gap-3">
          <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3">
            <span class="fs-3">💳</span>
            <div>
              <strong>Банковская карта</strong>
              <p class="text-muted small mb-0">
                Visa, Mastercard, МИР — онлайн-оплата через защищённый шлюз
              </p>
            </div>
          </div>
          <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3">
            <span class="fs-3">📱</span>
            <div>
              <strong>СБП (Система быстрых платежей)</strong>
              <p class="text-muted small mb-0">
                Оплата по QR-коду через мобильный банк
              </p>
            </div>
          </div>
          <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3">
            <span class="fs-3">🏦</span>
            <div>
              <strong>Наложенный платёж</strong>
              <p class="text-muted small mb-0">
                Оплата при получении в отделении почты или через курьера
              </p>
            </div>
          </div>
        </div>
      </div>

      <div class="card p-4" style="border-radius: 16px">
        <h4 class="fw-semibold mb-3">🔒 Безопасность</h4>
        <p>
          Все платежи обрабатываются через защищённый SSL-канал. Мы не храним
          данные ваших банковских карт. Обработка платежей соответствует
          стандарту PCI DSS.
        </p>
      </div>
    </div>
  </div>
</template>
