<template>
  <div class="container py-4 fade-in">
    <h1
      class="fw-bold mb-4"
      style="font-family: &quot;Outfit&quot;, sans-serif"
    >
      <Settings :size="24" class="me-2" /> Админ-панель
    </h1>

    <!-- Tabs -->
    <ul class="nav nav-pills mb-4 gap-2 flex-wrap">
      <li class="nav-item">
        <button
          @click="tab = 'products'"
          class="btn btn-sm rounded-pill px-3"
          :class="tab === 'products' ? 'btn-dark' : 'btn-outline-secondary'"
        >
          <Package :size="14" class="me-1" /> Товары
        </button>
      </li>
      <li class="nav-item">
        <button
          @click="tab = 'orders'"
          class="btn btn-sm rounded-pill px-3"
          :class="tab === 'orders' ? 'btn-dark' : 'btn-outline-secondary'"
        >
          <Receipt :size="14" class="me-1" /> Заказы
        </button>
      </li>
      <li class="nav-item">
        <button
          @click="tab = 'categories'"
          class="btn btn-sm rounded-pill px-3"
          :class="tab === 'categories' ? 'btn-dark' : 'btn-outline-secondary'"
        >
          <FolderOpen :size="14" class="me-1" /> Категории
        </button>
      </li>
      <li class="nav-item">
        <button
          @click="tab = 'brands'"
          class="btn btn-sm rounded-pill px-3"
          :class="tab === 'brands' ? 'btn-dark' : 'btn-outline-secondary'"
        >
          <Tag :size="14" class="me-1" /> Бренды
        </button>
      </li>
      <li class="nav-item">
        <button
          @click="tab = 'reviews'"
          class="btn btn-sm rounded-pill px-3"
          :class="tab === 'reviews' ? 'btn-dark' : 'btn-outline-secondary'"
        >
          <MessageSquare :size="14" class="me-1" /> Отзывы
        </button>
      </li>
      <li class="nav-item">
        <button
          @click="tab = 'users'"
          class="btn btn-sm rounded-pill px-3"
          :class="tab === 'users' ? 'btn-dark' : 'btn-outline-secondary'"
        >
          <Users :size="14" class="me-1" /> Пользователи
        </button>
      </li>
    </ul>

    <!-- PRODUCTS TAB -->
    <div v-if="tab === 'products'">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-semibold mb-0">Товары ({{ products.length }})</h4>
        <button
          @click="openProductForm()"
          class="btn btn-lime rounded-pill px-3"
        >
          + Добавить
        </button>
      </div>

      <!-- Low stock warnings -->
      <div
        v-if="lowStockProducts.length"
        class="alert alert-warning mb-3"
        style="border-radius: 12px"
      >
        <AlertTriangle :size="16" class="me-1" />
        <strong>Заканчивается на складе:</strong>
        <span v-for="(p, i) in lowStockProducts" :key="p.id">
          {{ p.name }} ({{ p.minStock }} шт.){{
            i < lowStockProducts.length - 1 ? ", " : ""
          }}
        </span>
      </div>

      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>Фото</th>
              <th>Название</th>
              <th>Категория</th>
              <th>Бренд</th>
              <th>Вариации</th>
              <th>Остаток</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="p in products"
              :key="p.id"
              :class="{
                'table-warning': getMinStock(p) <= 5 && getMinStock(p) > 0,
                'table-danger': getMinStock(p) === 0,
              }"
            >
              <td>
                <img
                  v-if="getMainImage(p)"
                  :src="apiBase + getMainImage(p)"
                  alt=""
                  class="rounded"
                  style="width: 48px; height: 48px; object-fit: cover"
                />
                <span
                  v-else
                  class="d-inline-block rounded bg-light text-center"
                  style="width: 48px; height: 48px; line-height: 48px"
                  ><Dumbbell :size="24"
                /></span>
              </td>
              <td class="fw-semibold">{{ p.name }}</td>
              <td>{{ p.category?.name }}</td>
              <td>{{ p.brand?.name }}</td>
              <td>{{ p.variations?.length || 0 }}</td>
              <td>
                <span
                  :class="
                    getMinStock(p) <= 5
                      ? getMinStock(p) === 0
                        ? 'text-danger fw-bold'
                        : 'text-warning fw-bold'
                      : ''
                  "
                >
                  {{ getTotalStock(p) }} шт.
                </span>
              </td>
              <td>
                <button
                  @click="openImageUpload(p)"
                  class="btn btn-sm btn-outline-secondary me-1"
                  title="Загрузить фото"
                  aria-label="Фото товара"
                >
                  <Camera :size="16" />
                </button>
                <button
                  @click="openProductForm(p)"
                  class="btn btn-sm btn-outline-secondary me-1"
                  aria-label="Редактировать"
                >
                  <Pencil :size="16" />
                </button>
                <button
                  @click="deleteProduct(p.id)"
                  class="btn btn-sm btn-outline-danger"
                  aria-label="Удалить товар"
                >
                  <Trash2 :size="16" />
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Image upload modal -->
      <div
        v-if="showImageUpload"
        class="admin-modal-overlay"
        @click.self="showImageUpload = false"
      >
        <div class="admin-modal-panel">
          <h5 class="fw-bold mb-3">
            <Camera :size="18" class="me-1" /> Фото товара:
            {{ imageProduct?.name }}
          </h5>

          <!-- Existing images -->
          <div
            v-if="imageProduct?.images?.length"
            class="d-flex flex-wrap gap-2 mb-3"
          >
            <div
              v-for="img in imageProduct.images"
              :key="img.id"
              class="position-relative"
            >
              <img
                :src="apiBase + img.image_path"
                class="rounded"
                style="width: 80px; height: 80px; object-fit: cover"
                :class="{ 'border border-3 border-success': img.is_main }"
              />
              <button
                @click="removeImage(imageProduct.id, img.id)"
                class="position-absolute top-0 end-0 btn btn-sm btn-danger p-0"
                style="
                  width: 20px;
                  height: 20px;
                  font-size: 10px;
                  line-height: 20px;
                "
              >
                ×
              </button>
              <span
                v-if="img.is_main"
                class="position-absolute bottom-0 start-0 badge bg-success"
                style="font-size: 8px"
                >Главное</span
              >
            </div>
          </div>
          <p v-else class="text-muted small">Нет загруженных фотографий</p>

          <div class="mb-3">
            <label class="form-label small fw-semibold"
              >Загрузить PNG (до 500 МБ)</label
            >
            <input
              ref="fileInput"
              type="file"
              accept=".png"
              @change="handleFile"
              class="form-control"
              style="border-radius: 12px"
            />
          </div>
          <div class="form-check mb-3">
            <input
              v-model="isMainImage"
              class="form-check-input"
              type="checkbox"
              id="isMain"
            />
            <label class="form-check-label small" for="isMain"
              >Сделать главным фото</label
            >
          </div>
          <div class="d-flex gap-2">
            <button
              @click="uploadImage"
              class="btn btn-dark rounded-pill px-4"
              :disabled="uploading || !selectedFile"
            >
              {{ uploading ? "Загрузка..." : "" }}
              <Upload v-if="!uploading" :size="16" class="me-1" />
              {{ uploading ? "" : "Загрузить" }}
            </button>
            <button
              @click="showImageUpload = false"
              class="btn btn-outline-secondary rounded-pill px-4"
            >
              Закрыть
            </button>
          </div>
          <div
            v-if="uploadMessage"
            class="alert mt-2"
            :class="uploadError ? 'alert-danger' : 'alert-success'"
            style="border-radius: 12px"
          >
            {{ uploadMessage }}
          </div>
        </div>
      </div>

      <!-- Product form modal -->
      <div
        v-if="showProductForm"
        class="admin-modal-overlay"
        @click.self="showProductForm = false"
      >
        <div class="admin-modal-panel">
          <h5 class="fw-bold mb-3">
            {{ editingProduct ? "Редактировать товар" : "Новый товар" }}
          </h5>
          <form @submit.prevent="saveProduct">
            <div class="row g-3">
              <div class="col-12">
                <input
                  v-model="productForm.name"
                  class="form-control"
                  placeholder="Название"
                  required
                  style="border-radius: 12px"
                />
              </div>
              <div class="col-12">
                <input
                  v-model="productForm.slug"
                  class="form-control"
                  placeholder="Slug (URL)"
                  required
                  style="border-radius: 12px"
                />
              </div>
              <div class="col-6">
                <select
                  v-model="productForm.category_id"
                  class="form-select"
                  required
                  style="border-radius: 12px"
                >
                  <option value="">Категория</option>
                  <option v-for="c in categories" :key="c.id" :value="c.id">
                    {{ c.name }}
                  </option>
                </select>
              </div>
              <div class="col-6">
                <select
                  v-model="productForm.brand_id"
                  class="form-select"
                  required
                  style="border-radius: 12px"
                >
                  <option value="">Бренд</option>
                  <option v-for="b in brands" :key="b.id" :value="b.id">
                    {{ b.name }}
                  </option>
                </select>
              </div>
              <div class="col-12">
                <textarea
                  v-model="productForm.description"
                  class="form-control"
                  placeholder="Описание"
                  rows="3"
                  style="border-radius: 12px"
                ></textarea>
              </div>
              <div class="col-12">
                <input
                  v-model="productForm.usage_instructions"
                  class="form-control"
                  placeholder="Инструкция по применению"
                  style="border-radius: 12px"
                />
              </div>
            </div>

            <h6 class="fw-semibold mt-4 mb-2">Вариации</h6>
            <div
              v-for="(v, i) in productForm.variations"
              :key="i"
              class="card p-3 mb-2"
              style="border-radius: 12px"
            >
              <div class="row g-2">
                <div class="col-4">
                  <input
                    v-model="v.flavor"
                    class="form-control form-control-sm"
                    placeholder="Вкус"
                  />
                </div>
                <div class="col-4">
                  <input
                    v-model="v.weight"
                    type="number"
                    class="form-control form-control-sm"
                    placeholder="Вес, г"
                  />
                </div>
                <div class="col-4">
                  <input
                    v-model="v.price"
                    type="number"
                    step="0.01"
                    class="form-control form-control-sm"
                    placeholder="Цена, ₽"
                    required
                  />
                </div>
                <div class="col-3">
                  <input
                    v-model="v.servings"
                    type="number"
                    class="form-control form-control-sm"
                    placeholder="Порций"
                  />
                </div>
                <div class="col-3">
                  <input
                    v-model="v.stock_quantity"
                    type="number"
                    class="form-control form-control-sm"
                    placeholder="Остаток"
                    required
                  />
                </div>
                <div class="col-3">
                  <input
                    v-model="v.calories"
                    type="number"
                    class="form-control form-control-sm"
                    placeholder="Ккал"
                  />
                </div>
                <div class="col-3">
                  <input
                    v-model="v.protein"
                    type="number"
                    step="0.1"
                    class="form-control form-control-sm"
                    placeholder="Белок"
                  />
                </div>
              </div>
              <button
                @click="productForm.variations.splice(i, 1)"
                type="button"
                class="btn btn-sm text-danger mt-1 p-0"
              >
                Удалить вариацию
              </button>
            </div>
            <button
              @click="addVariation"
              type="button"
              class="btn btn-sm btn-outline-secondary rounded-pill mb-3"
            >
              + Вариация
            </button>

            <div class="d-flex gap-2">
              <button
                type="submit"
                class="btn btn-dark rounded-pill px-4"
                :disabled="saving"
              >
                {{ saving ? "Сохранение..." : "Сохранить" }}
              </button>
              <button
                @click="showProductForm = false"
                type="button"
                class="btn btn-outline-secondary rounded-pill px-4"
              >
                Отмена
              </button>
            </div>
          </form>
          <div
            v-if="formMessage"
            class="alert mt-3"
            :class="formError ? 'alert-danger' : 'alert-success'"
            style="border-radius: 12px"
          >
            {{ formMessage }}
          </div>
        </div>
      </div>
    </div>

    <!-- ORDERS TAB -->
    <div v-if="tab === 'orders'">
      <h4 class="fw-semibold mb-3">Заказы ({{ orders.length }})</h4>
      <div class="d-flex flex-column gap-3">
        <div
          v-for="o in orders"
          :key="o.id"
          class="card p-4"
          style="border-radius: 16px"
        >
          <div
            class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3"
          >
            <div>
              <h6 class="fw-bold mb-1">Заказ #{{ o.id }}</h6>
              <span class="text-muted small"
                >{{ o.user?.name }} · {{ o.user?.email }}</span
              >
            </div>
            <div class="text-end">
              <span class="fw-bold fs-5"
                >{{ formatPrice(o.total_price) }} ₽</span
              >
              <div class="text-muted small">{{ formatDate(o.created_at) }}</div>
            </div>
          </div>

          <!-- Order items -->
          <div class="table-responsive mb-3">
            <table class="table table-sm align-middle mb-0">
              <thead>
                <tr class="text-muted small">
                  <th>Товар</th>
                  <th>Вкус</th>
                  <th>Кол-во</th>
                  <th>Цена</th>
                  <th>Остаток</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="item in o.items" :key="item.id">
                  <td class="fw-semibold">
                    {{ item.variation?.product?.name || "—" }}
                  </td>
                  <td>{{ item.variation?.flavor || "—" }}</td>
                  <td>{{ item.quantity }}</td>
                  <td>
                    {{ formatPrice(item.price_at_purchase * item.quantity) }} ₽
                  </td>
                  <td>
                    <span :class="stockClass(item.variation?.stock_quantity)">
                      {{ item.variation?.stock_quantity ?? "?" }} шт.
                    </span>
                    <span
                      v-if="
                        item.variation?.stock_quantity !== undefined &&
                        item.variation.stock_quantity <= 5 &&
                        item.variation.stock_quantity > 0
                      "
                      class="badge bg-warning text-dark ms-1"
                      style="font-size: 9px"
                      >Заканчивается</span
                    >
                    <span
                      v-if="item.variation?.stock_quantity === 0"
                      class="badge bg-danger ms-1"
                      style="font-size: 9px"
                      >Нет в наличии</span
                    >
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Delivery info -->
          <div
            class="d-flex justify-content-between align-items-center flex-wrap gap-2"
          >
            <div class="small">
              <span class="text-muted"
                ><MapPin :size="14" class="me-1" />{{
                  o.delivery_address
                }}</span
              >
              <span v-if="o.delivery" class="ms-2"
                ><Truck :size="14" class="me-1" />{{
                  o.delivery.delivery_method
                }}
                · {{ o.delivery.tracking_number }}</span
              >
            </div>
            <div class="d-flex align-items-center gap-2">
              <label class="small text-muted mb-0">Статус:</label>
              <select
                v-model="o.status_id"
                @change="updateOrderStatus(o)"
                class="form-select form-select-sm"
                style="width: 160px; border-radius: 8px"
              >
                <option v-for="s in statuses" :key="s.id" :value="s.id">
                  {{ s.name }}
                </option>
              </select>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- CATEGORIES TAB -->
    <div v-if="tab === 'categories'">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-semibold mb-0">Категории ({{ categories.length }})</h4>
        <button
          @click="openCategoryForm()"
          class="btn btn-lime rounded-pill px-3"
        >
          + Добавить
        </button>
      </div>
      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>ID</th>
              <th>Название</th>
              <th>Slug</th>
              <th>Товаров</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="c in categories" :key="c.id">
              <td>{{ c.id }}</td>
              <td class="fw-semibold">{{ c.name }}</td>
              <td class="text-muted">{{ c.slug }}</td>
              <td>{{ c.products_count }}</td>
              <td>
                <button
                  @click="openCategoryForm(c)"
                  class="btn btn-sm btn-outline-secondary me-1"
                  aria-label="Редактировать"
                >
                  <Pencil :size="16" />
                </button>
                <button
                  @click="deleteCategory(c.id)"
                  class="btn btn-sm btn-outline-danger"
                  aria-label="Удалить"
                >
                  <Trash2 :size="16" />
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Category form modal -->
      <div
        v-if="showCategoryForm"
        class="admin-modal-overlay"
        @click.self="showCategoryForm = false"
      >
        <div class="admin-modal-panel">
          <h5 class="fw-bold mb-3">
            {{
              editingCategory ? "Редактировать категорию" : "Новая категория"
            }}
          </h5>
          <form @submit.prevent="saveCategory">
            <div class="mb-3">
              <input
                v-model="categoryForm.name"
                class="form-control"
                placeholder="Название"
                required
                style="border-radius: 12px"
              />
            </div>
            <div class="mb-3">
              <input
                v-model="categoryForm.description"
                class="form-control"
                placeholder="Описание"
                style="border-radius: 12px"
              />
            </div>
            <div class="d-flex gap-2">
              <button
                type="submit"
                class="btn btn-dark rounded-pill px-4"
                :disabled="savingCategory"
              >
                {{ savingCategory ? "Сохранение..." : "Сохранить" }}
              </button>
              <button
                @click="showCategoryForm = false"
                type="button"
                class="btn btn-outline-secondary rounded-pill px-4"
              >
                Отмена
              </button>
            </div>
          </form>
          <div
            v-if="categoryMessage"
            class="alert mt-3"
            :class="categoryError ? 'alert-danger' : 'alert-success'"
            style="border-radius: 12px"
          >
            {{ categoryMessage }}
          </div>
        </div>
      </div>
    </div>

    <!-- BRANDS TAB -->
    <div v-if="tab === 'brands'">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-semibold mb-0">Бренды ({{ brands.length }})</h4>
        <button @click="openBrandForm()" class="btn btn-lime rounded-pill px-3">
          + Добавить
        </button>
      </div>
      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>ID</th>
              <th>Название</th>
              <th>Slug</th>
              <th>Страна</th>
              <th>Товаров</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="b in brands" :key="b.id">
              <td>{{ b.id }}</td>
              <td class="fw-semibold">{{ b.name }}</td>
              <td class="text-muted">{{ b.slug }}</td>
              <td>{{ b.country }}</td>
              <td>{{ b.products_count }}</td>
              <td>
                <button
                  @click="openBrandForm(b)"
                  class="btn btn-sm btn-outline-secondary me-1"
                  aria-label="Редактировать"
                >
                  <Pencil :size="16" />
                </button>
                <button
                  @click="deleteBrand(b.id)"
                  class="btn btn-sm btn-outline-danger"
                  aria-label="Удалить"
                >
                  <Trash2 :size="16" />
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Brand form modal -->
      <div
        v-if="showBrandForm"
        class="admin-modal-overlay"
        @click.self="showBrandForm = false"
      >
        <div class="admin-modal-panel">
          <h5 class="fw-bold mb-3">
            {{ editingBrand ? "Редактировать бренд" : "Новый бренд" }}
          </h5>
          <form @submit.prevent="saveBrand">
            <div class="mb-3">
              <input
                v-model="brandForm.name"
                class="form-control"
                placeholder="Название"
                required
                style="border-radius: 12px"
              />
            </div>
            <div class="mb-3">
              <input
                v-model="brandForm.country"
                class="form-control"
                placeholder="Страна"
                style="border-radius: 12px"
              />
            </div>
            <div class="d-flex gap-2">
              <button
                type="submit"
                class="btn btn-dark rounded-pill px-4"
                :disabled="savingBrand"
              >
                {{ savingBrand ? "Сохранение..." : "Сохранить" }}
              </button>
              <button
                @click="showBrandForm = false"
                type="button"
                class="btn btn-outline-secondary rounded-pill px-4"
              >
                Отмена
              </button>
            </div>
          </form>
          <div
            v-if="brandMessage"
            class="alert mt-3"
            :class="brandError ? 'alert-danger' : 'alert-success'"
            style="border-radius: 12px"
          >
            {{ brandMessage }}
          </div>
        </div>
      </div>
    </div>

    <!-- REVIEWS TAB -->
    <div v-if="tab === 'reviews'">
      <h4 class="fw-semibold mb-3">Отзывы ({{ reviews.length }})</h4>
      <div class="d-flex flex-column gap-3">
        <div
          v-for="r in reviews"
          :key="r.id"
          class="card p-3"
          style="border-radius: 16px"
        >
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <span class="fw-semibold">{{ r.user?.name }}</span>
              <span class="text-muted small ms-2">{{ r.user?.email }}</span>
              <div class="text-muted small">
                Товар: <strong>{{ r.product?.name }}</strong>
              </div>
              <div class="rating mt-1">
                <span
                  v-for="i in 5"
                  :key="i"
                  class="rating__star"
                  :class="{ 'rating__star--empty': i > r.rating }"
                  >★</span
                >
              </div>
              <p v-if="r.comment" class="text-muted small mt-1 mb-0">
                {{ r.comment }}
              </p>
            </div>
            <div class="d-flex flex-column align-items-end gap-2">
              <span
                class="badge"
                :class="r.is_approved ? 'bg-success' : 'bg-warning text-dark'"
                >{{ r.is_approved ? "Одобрен" : "На модерации" }}</span
              >
              <div class="d-flex gap-1">
                <button
                  v-if="!r.is_approved"
                  @click="approveReview(r)"
                  class="btn btn-sm btn-outline-success"
                  title="Одобрить"
                >
                  <Check :size="16" />
                </button>
                <button
                  @click="deleteReview(r.id)"
                  class="btn btn-sm btn-outline-danger"
                  title="Удалить"
                >
                  <Trash2 :size="16" />
                </button>
              </div>
            </div>
          </div>
        </div>
        <p v-if="reviews.length === 0" class="text-muted">Нет отзывов</p>
      </div>
    </div>

    <!-- USERS TAB -->
    <div v-if="tab === 'users'">
      <h4 class="fw-semibold mb-3">Пользователи ({{ users.length }})</h4>
      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>ID</th>
              <th>Имя</th>
              <th>Email</th>
              <th>Телефон</th>
              <th>Роль</th>
              <th>Статус</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="u in users"
              :key="u.id"
              :class="{ 'table-danger': u.is_blocked }"
            >
              <td>{{ u.id }}</td>
              <td class="fw-semibold">{{ u.name }}</td>
              <td>{{ u.email }}</td>
              <td>{{ u.phone || "—" }}</td>
              <td>
                <select
                  v-model="u.role_id"
                  @change="changeUserRole(u)"
                  class="form-select form-select-sm"
                  style="width: 120px; border-radius: 8px"
                >
                  <option v-for="role in roles" :key="role.id" :value="role.id">
                    {{ role.name }}
                  </option>
                </select>
              </td>
              <td>
                <span
                  class="badge"
                  :class="u.is_blocked ? 'bg-danger' : 'bg-success'"
                  >{{ u.is_blocked ? "Заблокирован" : "Активен" }}</span
                >
              </td>
              <td>
                <button
                  @click="toggleBlockUser(u)"
                  class="btn btn-sm"
                  :class="
                    u.is_blocked ? 'btn-outline-success' : 'btn-outline-danger'
                  "
                >
                  {{ u.is_blocked ? "Разблокировать" : "Заблокировать" }}
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import {
  Settings,
  Package,
  Receipt,
  FolderOpen,
  Tag,
  AlertTriangle,
  Dumbbell,
  Camera,
  Pencil,
  Trash2,
  Upload,
  MapPin,
  Truck,
  MessageSquare,
  Users,
  Check,
} from "lucide-vue-next";
import api from "../../services/api";

const apiBase = "http://127.0.0.1:8000";

const tab = ref("products");
const products = ref([]);
const orders = ref([]);
const categories = ref([]);
const brands = ref([]);
const reviews = ref([]);
const users = ref([]);
const roles = ref([]);
const statuses = ref([]);

// Product form
const showProductForm = ref(false);
const editingProduct = ref(null);
const productForm = ref({
  name: "",
  slug: "",
  category_id: "",
  brand_id: "",
  description: "",
  usage_instructions: "",
  variations: [],
});
const saving = ref(false);
const formMessage = ref("");
const formError = ref(false);

// Image upload
const showImageUpload = ref(false);
const imageProduct = ref(null);
const selectedFile = ref(null);
const isMainImage = ref(true);
const uploading = ref(false);
const uploadMessage = ref("");
const uploadError = ref(false);
const fileInput = ref(null);

const formatPrice = (p) => Number(p || 0).toLocaleString("ru-RU");
const formatDate = (d) => new Date(d).toLocaleDateString("ru-RU");

// Stock helpers
const getMinStock = (product) => {
  if (!product.variations?.length) return 0;
  return Math.min(...product.variations.map((v) => v.stock_quantity));
};

const getTotalStock = (product) => {
  if (!product.variations?.length) return 0;
  return product.variations.reduce((sum, v) => sum + v.stock_quantity, 0);
};

const getMainImage = (product) => {
  const main = product.images?.find((i) => i.is_main);
  return main?.image_path || product.images?.[0]?.image_path || null;
};

const lowStockProducts = computed(() => {
  return products.value
    .filter((p) => getMinStock(p) <= 5)
    .map((p) => ({
      ...p,
      minStock: getMinStock(p),
    }))
    .sort((a, b) => a.minStock - b.minStock);
});

const stockClass = (qty) => {
  if (qty === undefined || qty === null) return "";
  if (qty === 0) return "text-danger fw-bold";
  if (qty <= 5) return "text-warning fw-bold";
  return "";
};

// Product form
const addVariation = () => {
  productForm.value.variations.push({
    flavor: "",
    weight: "",
    price: "",
    servings: "",
    stock_quantity: 10,
    calories: "",
    protein: "",
  });
};

const openProductForm = (product = null) => {
  formMessage.value = "";
  if (product) {
    editingProduct.value = product.id;
    productForm.value = {
      name: product.name,
      slug: product.slug,
      category_id: product.category_id,
      brand_id: product.brand_id,
      description: product.description || "",
      usage_instructions: product.usage_instructions || "",
      variations: (product.variations || []).map((v) => ({ ...v })),
    };
  } else {
    editingProduct.value = null;
    productForm.value = {
      name: "",
      slug: "",
      category_id: "",
      brand_id: "",
      description: "",
      usage_instructions: "",
      variations: [],
    };
    addVariation();
  }
  showProductForm.value = true;
};

const saveProduct = async () => {
  saving.value = true;
  formMessage.value = "";
  try {
    if (editingProduct.value) {
      await api.put(
        `/admin/products/${editingProduct.value}`,
        productForm.value,
      );
    } else {
      await api.post("/admin/products", productForm.value);
    }
    formMessage.value = "Сохранено!";
    formError.value = false;
    showProductForm.value = false;
    loadProducts();
  } catch (e) {
    formMessage.value = e.response?.data?.message || "Ошибка сохранения";
    formError.value = true;
  } finally {
    saving.value = false;
  }
};

const deleteProduct = async (id) => {
  if (!confirm("Удалить товар?")) return;
  try {
    await api.delete(`/admin/products/${id}`);
    loadProducts();
  } catch (e) {
    alert("Ошибка: " + (e.response?.data?.message || e.message));
  }
};

// Image upload
const openImageUpload = (product) => {
  imageProduct.value = product;
  selectedFile.value = null;
  isMainImage.value = !product.images?.length;
  uploadMessage.value = "";
  showImageUpload.value = true;
};

const handleFile = (e) => {
  const file = e.target.files[0];
  if (!file) return;
  if (file.type !== "image/png") {
    uploadMessage.value = "Только PNG файлы";
    uploadError.value = true;
    selectedFile.value = null;
    return;
  }
  if (file.size > 500 * 1024 * 1024) {
    uploadMessage.value = "Размер файла не должен превышать 500 МБ";
    uploadError.value = true;
    selectedFile.value = null;
    return;
  }
  selectedFile.value = file;
  uploadMessage.value = "";
};

const uploadImage = async () => {
  if (!selectedFile.value) return;
  uploading.value = true;
  uploadMessage.value = "";
  const formData = new FormData();
  formData.append("image", selectedFile.value);
  formData.append("is_main", isMainImage.value ? "1" : "0");
  try {
    const res = await api.post(
      `/admin/products/${imageProduct.value.id}/images`,
      formData,
      {
        headers: { "Content-Type": "multipart/form-data" },
      },
    );
    imageProduct.value.images = imageProduct.value.images || [];
    imageProduct.value.images.push(res.data);
    if (res.data.is_main) {
      imageProduct.value.images.forEach((img) => {
        if (img.id !== res.data.id) img.is_main = false;
      });
    }
    selectedFile.value = null;
    if (fileInput.value) fileInput.value.value = "";
    uploadMessage.value = "Фото загружено!";
    uploadError.value = false;
    loadProducts();
  } catch (e) {
    uploadMessage.value = e.response?.data?.message || "Ошибка при загрузке";
    uploadError.value = true;
  } finally {
    uploading.value = false;
  }
};

const removeImage = async (productId, imageId) => {
  if (!confirm("Удалить фото?")) return;
  try {
    await api.delete(`/admin/products/${productId}/images/${imageId}`);
    imageProduct.value.images = imageProduct.value.images.filter(
      (img) => img.id !== imageId,
    );
    loadProducts();
  } catch (e) {
    alert("Ошибка: " + (e.response?.data?.message || e.message));
  }
};

// Orders
const updateOrderStatus = async (order) => {
  try {
    await api.put(`/admin/orders/${order.id}/status`, {
      status_id: order.status_id,
    });
  } catch (e) {
    alert("Ошибка: " + (e.response?.data?.message || e.message));
  }
};

// Categories CRUD
const showCategoryForm = ref(false);
const editingCategory = ref(null);
const categoryForm = ref({ name: "", description: "" });
const savingCategory = ref(false);
const categoryMessage = ref("");
const categoryError = ref(false);

const openCategoryForm = (cat = null) => {
  categoryMessage.value = "";
  if (cat) {
    editingCategory.value = cat.id;
    categoryForm.value = { name: cat.name, description: cat.description || "" };
  } else {
    editingCategory.value = null;
    categoryForm.value = { name: "", description: "" };
  }
  showCategoryForm.value = true;
};

const saveCategory = async () => {
  savingCategory.value = true;
  categoryMessage.value = "";
  try {
    if (editingCategory.value) {
      await api.put(
        `/admin/categories/${editingCategory.value}`,
        categoryForm.value,
      );
    } else {
      await api.post("/admin/categories", categoryForm.value);
    }
    showCategoryForm.value = false;
    await loadCategories();
  } catch (e) {
    categoryMessage.value = e.response?.data?.message || "Ошибка сохранения";
    categoryError.value = true;
  } finally {
    savingCategory.value = false;
  }
};

const deleteCategory = async (id) => {
  if (!confirm("Удалить категорию?")) return;
  try {
    await api.delete(`/admin/categories/${id}`);
    await loadCategories();
  } catch (e) {
    alert("Ошибка: " + (e.response?.data?.message || e.message));
  }
};

// Brands CRUD
const showBrandForm = ref(false);
const editingBrand = ref(null);
const brandForm = ref({ name: "", country: "" });
const savingBrand = ref(false);
const brandMessage = ref("");
const brandError = ref(false);

const openBrandForm = (brand = null) => {
  brandMessage.value = "";
  if (brand) {
    editingBrand.value = brand.id;
    brandForm.value = { name: brand.name, country: brand.country || "" };
  } else {
    editingBrand.value = null;
    brandForm.value = { name: "", country: "" };
  }
  showBrandForm.value = true;
};

const saveBrand = async () => {
  savingBrand.value = true;
  brandMessage.value = "";
  try {
    if (editingBrand.value) {
      await api.put(`/admin/brands/${editingBrand.value}`, brandForm.value);
    } else {
      await api.post("/admin/brands", brandForm.value);
    }
    showBrandForm.value = false;
    await loadBrands();
  } catch (e) {
    brandMessage.value = e.response?.data?.message || "Ошибка сохранения";
    brandError.value = true;
  } finally {
    savingBrand.value = false;
  }
};

const deleteBrand = async (id) => {
  if (!confirm("Удалить бренд?")) return;
  try {
    await api.delete(`/admin/brands/${id}`);
    await loadBrands();
  } catch (e) {
    alert("Ошибка: " + (e.response?.data?.message || e.message));
  }
};

// Reviews moderation
const approveReview = async (review) => {
  try {
    await api.put(`/admin/reviews/${review.id}/approve`);
    review.is_approved = true;
  } catch (e) {
    alert("Ошибка: " + (e.response?.data?.message || e.message));
  }
};

const deleteReview = async (id) => {
  if (!confirm("Удалить отзыв?")) return;
  try {
    await api.delete(`/admin/reviews/${id}`);
    reviews.value = reviews.value.filter((r) => r.id !== id);
  } catch (e) {
    alert("Ошибка: " + (e.response?.data?.message || e.message));
  }
};

// Users management
const changeUserRole = async (user) => {
  try {
    await api.put(`/admin/users/${user.id}/role`, { role_id: user.role_id });
  } catch (e) {
    alert("Ошибка: " + (e.response?.data?.message || e.message));
  }
};

const toggleBlockUser = async (user) => {
  try {
    const res = await api.put(`/admin/users/${user.id}/block`);
    user.is_blocked = res.data.is_blocked;
  } catch (e) {
    alert("Ошибка: " + (e.response?.data?.message || e.message));
  }
};

// Load data
const loadProducts = async () => {
  const r = await api.get("/admin/products");
  products.value = r.data.data || r.data;
};

const loadCategories = async () => {
  const r = await api.get("/admin/categories");
  categories.value = r.data;
};

const loadBrands = async () => {
  const r = await api.get("/admin/brands");
  brands.value = r.data;
};

onMounted(async () => {
  try {
    const [
      prodRes,
      catRes,
      brandRes,
      ordRes,
      statusRes,
      revRes,
      usrRes,
      roleRes,
    ] = await Promise.all([
      api.get("/admin/products"),
      api.get("/admin/categories"),
      api.get("/admin/brands"),
      api.get("/admin/orders"),
      api.get("/admin/statuses"),
      api.get("/admin/reviews"),
      api.get("/admin/users"),
      api.get("/admin/roles"),
    ]);
    products.value = prodRes.data.data || prodRes.data;
    categories.value = catRes.data;
    brands.value = brandRes.data;
    orders.value = ordRes.data.data || ordRes.data;
    statuses.value = statusRes.data;
    reviews.value = revRes.data.data || revRes.data;
    users.value = usrRes.data.data || usrRes.data;
    roles.value = roleRes.data;
  } catch (e) {
    console.error("Admin load error:", e);
  }
});
</script>

<style scoped>
.admin-modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  z-index: 1070;
  display: flex;
  align-items: center;
  justify-content: center;
}
.admin-modal-panel {
  background: white;
  padding: 2rem;
  border-radius: 20px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
  max-width: 600px;
  width: 92%;
  max-height: 85vh;
  overflow-y: auto;
}
[data-theme="dark"] .admin-modal-panel {
  background: #1e1e2e;
  color: #e8e8e8;
}
</style>
