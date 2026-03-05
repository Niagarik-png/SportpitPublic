import { defineStore } from "pinia";
import api from "../services/api";

const LOCAL_CART_KEY = "sportpit_guest_cart";

function getLocalCart() {
  try {
    return JSON.parse(localStorage.getItem(LOCAL_CART_KEY) || "[]");
  } catch {
    return [];
  }
}

function saveLocalCart(items) {
  localStorage.setItem(LOCAL_CART_KEY, JSON.stringify(items));
}

function clearLocalCart() {
  localStorage.removeItem(LOCAL_CART_KEY);
}

function isAuthenticated() {
  return !!localStorage.getItem("token");
}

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
        if (isAuthenticated()) {
          const response = await api.get("/cart");
          this.items = response.data.items;
          this.total = response.data.total;
          this.count = response.data.count;
        } else {
          this.items = getLocalCart();
          this.total = this.items.reduce(
            (sum, i) => sum + (i.variation?.price || 0) * i.quantity,
            0,
          );
          this.count = this.items.reduce((sum, i) => sum + i.quantity, 0);
        }
      } catch (e) {
        console.error("Failed to fetch cart:", e);
      } finally {
        this.loading = false;
      }
    },

    async addToCart(variationId, quantity = 1, variationData = null) {
      if (isAuthenticated()) {
        await api.post("/cart/add", {
          variation_id: variationId,
          quantity,
        });
        await this.fetchCart();
      } else {
        const localItems = getLocalCart();
        const existing = localItems.find((i) => i.variation_id === variationId);
        if (existing) {
          existing.quantity += quantity;
        } else {
          localItems.push({
            id: "local_" + Date.now(),
            variation_id: variationId,
            quantity,
            variation: variationData || null,
          });
        }
        saveLocalCart(localItems);
        await this.fetchCart();
      }
    },

    async updateQuantity(cartItemId, quantity) {
      if (isAuthenticated()) {
        await api.put(`/cart/${cartItemId}`, { quantity });
        await this.fetchCart();
      } else {
        const localItems = getLocalCart();
        const item = localItems.find((i) => i.id === cartItemId);
        if (item) {
          item.quantity = quantity;
          saveLocalCart(localItems);
        }
        await this.fetchCart();
      }
    },

    async removeItem(cartItemId) {
      if (isAuthenticated()) {
        await api.delete(`/cart/${cartItemId}`);
        await this.fetchCart();
      } else {
        const localItems = getLocalCart().filter((i) => i.id !== cartItemId);
        saveLocalCart(localItems);
        await this.fetchCart();
      }
    },

    async syncGuestCart() {
      const localItems = getLocalCart();
      if (localItems.length === 0) return;

      for (const item of localItems) {
        try {
          await api.post("/cart/add", {
            variation_id: item.variation_id,
            quantity: item.quantity,
          });
        } catch (e) {
          console.error("Failed to sync cart item:", e);
        }
      }
      clearLocalCart();
      await this.fetchCart();
    },

    clearCartLocal() {
      this.items = [];
      this.total = 0;
      this.count = 0;
      clearLocalCart();
    },
  },
});
