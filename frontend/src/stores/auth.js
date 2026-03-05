import { defineStore } from "pinia";
import api from "../services/api";
import { useCartStore } from "./cart";

export const useAuthStore = defineStore("auth", {
  state: () => ({
    user: JSON.parse(localStorage.getItem("user") || "null"),
    token: localStorage.getItem("token") || null,
  }),

  getters: {
    isAuthenticated: (state) => !!state.token,
    isAdmin: (state) => state.user?.role?.name === "admin",
    userName: (state) => state.user?.name || "",
  },

  actions: {
    async register(data) {
      const response = await api.post("/register", data);
      this.setAuth(response.data);
      const cartStore = useCartStore();
      await cartStore.syncGuestCart();
      return response.data;
    },

    async login(email, password) {
      const response = await api.post("/login", { email, password });
      this.setAuth(response.data);
      const cartStore = useCartStore();
      await cartStore.syncGuestCart();
      return response.data;
    },

    async logout() {
      try {
        await api.post("/logout");
      } catch (e) {
        // Ignore errors on logout
      }
      this.clearAuth();
      const cartStore = useCartStore();
      cartStore.clearCartLocal();
    },

    async fetchUser() {
      try {
        const response = await api.get("/me");
        this.user = response.data;
        localStorage.setItem("user", JSON.stringify(response.data));
      } catch (e) {
        this.clearAuth();
      }
    },

    setAuth(data) {
      this.user = data.user;
      this.token = data.token;
      localStorage.setItem("token", data.token);
      localStorage.setItem("user", JSON.stringify(data.user));
    },

    clearAuth() {
      this.user = null;
      this.token = null;
      localStorage.removeItem("token");
      localStorage.removeItem("user");
    },
  },
});
