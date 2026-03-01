import { defineStore } from "pinia";
import api from "../services/api";

export const useProductStore = defineStore("products", {
  state: () => ({
    products: [],
    currentProduct: null,
    categories: [],
    brands: [],
    pagination: null,
    loading: false,
    filters: {
      category: null,
      brand: null,
      search: "",
      sort: "popular",
      min_price: null,
      max_price: null,
    },
  }),

  actions: {
    async fetchProducts(page = 1) {
      this.loading = true;
      try {
        const params = { page, per_page: 12 };
        if (this.filters.category) params.category = this.filters.category;
        if (this.filters.brand) params.brand = this.filters.brand;
        if (this.filters.search) params.search = this.filters.search;
        if (this.filters.sort) params.sort = this.filters.sort;
        if (this.filters.min_price) params.min_price = this.filters.min_price;
        if (this.filters.max_price) params.max_price = this.filters.max_price;

        const response = await api.get("/products", { params });
        this.products = response.data.data;
        this.pagination = {
          currentPage: response.data.current_page,
          lastPage: response.data.last_page,
          total: response.data.total,
        };
      } catch (e) {
        console.error("Failed to fetch products:", e);
      } finally {
        this.loading = false;
      }
    },

    async fetchProduct(slug) {
      this.loading = true;
      try {
        const response = await api.get(`/products/${slug}`);
        this.currentProduct = response.data;
      } catch (e) {
        console.error("Failed to fetch product:", e);
        throw e;
      } finally {
        this.loading = false;
      }
    },

    async fetchCategories() {
      const response = await api.get("/categories");
      this.categories = response.data;
    },

    async fetchBrands() {
      const response = await api.get("/brands");
      this.brands = response.data;
    },

    setFilter(key, value) {
      this.filters[key] = value;
    },

    resetFilters() {
      this.filters = {
        category: null,
        brand: null,
        search: "",
        sort: "popular",
        min_price: null,
        max_price: null,
      };
    },
  },
});
