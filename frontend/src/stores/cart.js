import { defineStore } from "pinia";
import api from "../services/api";

export const useCartStore = defineStore("cart", {
  state: () => ({
    items: [],
    total: 0,
    count: 0,
    loading: false,
  }),

  actions: {
    async fetchCart() {
      this.loading = true;
      try {
        const response = await api.get("/cart");
        this.items = response.data.items;
        this.total = response.data.total;
        this.count = response.data.count;
      } catch (e) {
        console.error("Failed to fetch cart:", e);
      } finally {
        this.loading = false;
      }
    },

    async addToCart(variationId, quantity = 1) {
      const response = await api.post("/cart/add", {
        variation_id: variationId,
        quantity,
      });
      await this.fetchCart();
      return response.data;
    },

    async updateQuantity(cartItemId, quantity) {
      await api.put(`/cart/${cartItemId}`, { quantity });
      await this.fetchCart();
    },

    async removeItem(cartItemId) {
      await api.delete(`/cart/${cartItemId}`);
      await this.fetchCart();
    },

    clearCartLocal() {
      this.items = [];
      this.total = 0;
      this.count = 0;
    },
  },
});
