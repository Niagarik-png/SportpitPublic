<template>
  <div class="container py-5 text-center fade-in">
    <div style="font-size: 6rem">
      <Dumbbell :size="96" class="text-muted" />
    </div>
    <h1
      class="fw-bold mt-3"
      style="font-family: &quot;Outfit&quot;, sans-serif"
    >
      404
    </h1>
    <p class="text-muted fs-5 mb-4">Страница не найдена</p>
    <div class="d-flex justify-content-center gap-3">
      <router-link to="/" class="btn btn-dark rounded-pill px-4"
        ><Home :size="16" class="me-1" /> На главную</router-link
      >
      <router-link to="/catalog" class="btn btn-lime rounded-pill px-4"
        ><ClipboardList :size="16" class="me-1" /> Каталог</router-link
      >
    </div>
  </div>
</template>

<script setup>
import { Dumbbell, Home, ClipboardList } from "lucide-vue-next";
</script>
