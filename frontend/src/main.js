import { createApp } from "vue";
import { createPinia } from "pinia";
import { createHead } from "@vueuse/head";
import router from "./router";
import App from "./App.vue";
import "./assets/scss/main.scss";
import "bootstrap/dist/js/bootstrap.bundle.min.js";

const app = createApp(App);
const head = createHead();
app.use(createPinia());
app.use(head);
app.use(router);
app.mount("#app");
