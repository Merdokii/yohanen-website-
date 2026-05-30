<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { CheckCircle2, Plus, Pencil, Trash2, ImagePlus, X } from 'lucide-vue-next';

const props = defineProps({
  categories: Array,
  products: Array,
});

const activeTab = ref('categories');

const categoryForm = useForm({
  id: null,
  name: '',
  slug: '',
  description: '',
  image_path: '',
  sort_order: 0,
  is_active: true,
});

const productForm = useForm({
  id: null,
  name: '',
  slug: '',
  description: '',
  product_category_id: props.categories?.[0]?.id ?? null,
  base_price: 0,
  image_path: '',
  supports_online_design: false,
  sizes: 'S, M, L, XL, 2XL',
  is_active: true,
  variants: [
    { color_name: 'White', hex: '#ffffff', front_image: null, back_image: null, left_image: null, right_image: null }
  ]
});

const deleteForm = useForm({});

const categoryList = computed(() => props.categories);
const productList = computed(() => props.products);

const resetCategoryForm = () => {
  categoryForm.reset();
  categoryForm.is_active = true;
  categoryForm.sort_order = 0;
};

const previewUrls = ref({});

const resetProductForm = () => {
  productForm.reset();
  productForm.product_category_id = props.categories?.[0]?.id ?? null;
  productForm.is_active = true;
  productForm.supports_online_design = false;
  productForm.sizes = 'S, M, L, XL, 2XL';
  productForm.variants = [
    { color_name: 'White', hex: '#ffffff', front_image: null, back_image: null, left_image: null, right_image: null }
  ];
  previewUrls.value = {};
};

const getVariantPreviewUrl = (index, view) => {
  const key = `${index}-${view}`;
  if (previewUrls.value[key]) {
    return previewUrls.value[key];
  }

  const imageValue = productForm.variants[index]?.[view];
  return typeof imageValue === 'string' ? imageValue : null;
};

const getProductThumbnailUrl = () => {
  if (typeof productForm.image_path === 'string' && productForm.image_path) {
    return productForm.image_path;
  }

  for (const [index, variant] of productForm.variants.entries()) {
    for (const view of ['front_image', 'back_image', 'left_image', 'right_image']) {
      const preview = getVariantPreviewUrl(index, view);
      if (preview) {
        return preview;
      }
    }
  }

  return null;
};

const editCategory = (category) => {
  activeTab.value = 'categories';
  categoryForm.id = category.id;
  categoryForm.name = category.name;
  categoryForm.slug = category.slug;
  categoryForm.description = category.description;
  categoryForm.image_path = category.image_path;
  categoryForm.sort_order = category.sort_order;
  categoryForm.is_active = category.is_active;
};

const editProduct = (product) => {
  activeTab.value = 'products';
  productForm.id = product.id;
  productForm.name = product.name;
  productForm.slug = product.slug;
  productForm.description = product.description;
  productForm.product_category_id = product.category_id;
  productForm.base_price = product.base_price;
  productForm.image_path = product.image_path;
  productForm.supports_online_design = product.supports_online_design;
  productForm.sizes = (product.print_options?.sizes ?? []).join(', ');
  
  // Clone variants so we don't accidentally mutate props
  const existingVariants = product.print_options?.variants ?? [];
  if (existingVariants.length > 0) {
      productForm.variants = JSON.parse(JSON.stringify(existingVariants));
  } else {
      productForm.variants = [{ color_name: 'White', hex: '#ffffff', front_image: null, back_image: null, left_image: null, right_image: null }];
  }
  
  productForm.is_active = product.is_active;
};

const addVariant = () => {
    productForm.variants.push({ color_name: 'New Color', hex: '#cccccc', front_image: null, back_image: null, left_image: null, right_image: null });
};

const removeVariant = (index) => {
    if (productForm.variants.length > 1) {
        productForm.variants.splice(index, 1);
    }
};

const handleVariantFile = (e, index, view) => {
    const file = e.target.files[0];
    if (file) {
        productForm.variants[index][view] = file;
        const key = `${index}-${view}`;
        if (previewUrls.value[key]) {
          URL.revokeObjectURL(previewUrls.value[key]);
        }
        previewUrls.value[key] = URL.createObjectURL(file);
    }
};

const submitCategory = () => {
  if (categoryForm.id) {
    categoryForm.put(route('admin.product-management.categories.update', categoryForm.id), { preserveScroll: true });
    return;
  }
  categoryForm.post(route('admin.product-management.categories.store'), { preserveScroll: true });
};

const submitProduct = () => {
  if (productForm.id) {
    productForm.transform((data) => ({
      ...data,
      _method: 'put',
    })).post(route('admin.product-management.products.update', productForm.id), { preserveScroll: true });
    return;
  }
  productForm.post(route('admin.product-management.products.store'), { preserveScroll: true });
};

const deleteCategory = (id) => {
  if (!window.confirm('Delete this category?')) return;
  deleteForm.delete(route('admin.product-management.categories.destroy', id), { preserveScroll: true });
};

const deleteProduct = (id) => {
  if (!window.confirm('Delete this product?')) return;
  deleteForm.delete(route('admin.product-management.products.destroy', id), { preserveScroll: true });
};
</script>

<template>
  <Head title="Admin Product Management" />

  <AuthenticatedLayout>
    <section class="bg-[#F7F9F9] py-10 min-h-screen">
      <div class="mx-auto max-w-[90rem] px-6 lg:px-8">
        <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/50">
          <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
              <p class="text-xs font-black uppercase tracking-[0.35em] text-emerald-600">Admin module</p>
              <h1 class="mt-3 text-4xl font-black text-slate-900">Product & Variant Management</h1>
              <p class="mt-4 max-w-2xl text-slate-500">Create, update, and upload explicit image files for every color and view of your products.</p>
            </div>
            <div class="inline-flex items-center gap-3 rounded-full bg-emerald-50 px-5 py-3 text-sm font-semibold text-emerald-700 shadow-sm">
              <CheckCircle2 class="h-5 w-5" />
              Admin-only content
            </div>
          </div>

          <div class="mt-10 flex flex-col gap-3 sm:flex-row sm:items-center">
            <button
              type="button"
              class="rounded-full px-5 py-3 text-sm font-semibold transition"
              :class="activeTab === 'categories' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
              @click="activeTab = 'categories'"
            >
              Categories
            </button>
            <button
              type="button"
              class="rounded-full px-5 py-3 text-sm font-semibold transition"
              :class="activeTab === 'products' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
              @click="activeTab = 'products'"
            >
              Products & Variants
            </button>
          </div>

          <div class="mt-10 grid gap-8 xl:grid-cols-[1.1fr_1.4fr]">
            <!-- List Section -->
            <div class="space-y-8">
              <!-- Category List -->
              <div v-if="activeTab === 'categories'" class="rounded-[1.75rem] bg-slate-50 p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-4">
                  <h2 class="text-xl font-black text-slate-900">Categories</h2>
                  <span class="rounded-full bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm">{{ categoryList.length }} total</span>
                </div>
                <div class="mt-6 overflow-hidden rounded-[1.75rem] border border-slate-200 bg-white max-h-[600px] overflow-y-auto">
                  <table class="min-w-full text-left text-sm text-slate-700">
                    <thead class="bg-slate-100 text-slate-500">
                      <tr>
                        <th class="px-5 py-4">Name</th>
                        <th class="px-5 py-4">Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="category in categoryList" :key="category.id" class="border-t border-slate-200">
                        <td class="px-5 py-4 font-semibold text-slate-900">{{ category.name }}</td>
                        <td class="px-5 py-4 text-right">
                          <button type="button" class="mr-3 text-slate-600 hover:text-emerald-700" @click="editCategory(category)"><Pencil class="inline h-4 w-4" /></button>
                          <button type="button" class="text-rose-500 hover:text-rose-600" @click="deleteCategory(category.id)"><Trash2 class="inline h-4 w-4" /></button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

              <!-- Product List -->
              <div v-if="activeTab === 'products'" class="rounded-[1.75rem] bg-slate-50 p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-4">
                  <h2 class="text-xl font-black text-slate-900">Products</h2>
                  <span class="rounded-full bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm">{{ productList.length }} total</span>
                </div>
                <div class="mt-6 overflow-hidden rounded-[1.75rem] border border-slate-200 bg-white max-h-[800px] overflow-y-auto">
                  <table class="min-w-full text-left text-sm text-slate-700">
                    <thead class="bg-slate-100 text-slate-500">
                      <tr>
                        <th class="px-5 py-4">Product Name</th>
                        <th class="px-5 py-4">Price</th>
                        <th class="px-5 py-4">Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="product in productList" :key="product.id" class="border-t border-slate-200 hover:bg-slate-50 cursor-pointer" @click="editProduct(product)">
                        <td class="px-5 py-4 font-semibold text-slate-900">
                            {{ product.name }}<br/>
                            <span class="text-xs text-slate-400 font-normal">{{ product.category_name }}</span>
                        </td>
                        <td class="px-5 py-4 text-slate-700">${{ product.base_price }}</td>
                        <td class="px-5 py-4 text-right">
                          <button type="button" class="text-rose-500 hover:text-rose-600" @click.stop="deleteProduct(product.id)"><Trash2 class="inline h-4 w-4" /></button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <!-- Form Section -->
            <div class="space-y-6">
              <div class="rounded-[1.75rem] bg-slate-50 p-6 shadow-sm">
                <div class="flex items-center justify-between gap-4 border-b border-slate-200 pb-4 mb-6">
                  <h2 class="text-2xl font-black text-slate-900">{{ activeTab === 'categories' ? 'Category details' : 'Product & Variants details' }}</h2>
                  <button type="button" class="rounded-full bg-white px-4 py-2 text-xs font-semibold uppercase tracking-[0.3em] text-slate-700 shadow-sm hover:bg-slate-100" @click="activeTab === 'categories' ? resetCategoryForm() : resetProductForm()">
                      New {{ activeTab === 'categories' ? 'Category' : 'Product' }}
                  </button>
                </div>

                <!-- Category Form -->
                <form v-if="activeTab === 'categories'" @submit.prevent="submitCategory" class="space-y-4">
                  <div class="grid gap-4 sm:grid-cols-2">
                    <label class="block"><span class="text-sm font-semibold text-slate-700">Name</span><input v-model="categoryForm.name" type="text" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-emerald-500" /></label>
                    <label class="block"><span class="text-sm font-semibold text-slate-700">Slug</span><input v-model="categoryForm.slug" type="text" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-emerald-500" /></label>
                  </div>
                  <label class="block"><span class="text-sm font-semibold text-slate-700">Description</span><textarea v-model="categoryForm.description" rows="4" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-emerald-500"></textarea></label>
                  <div class="flex justify-end mt-4">
                      <button type="submit" class="rounded-full bg-emerald-600 px-8 py-3 text-sm font-bold text-white shadow-lg transition hover:bg-emerald-700">Save Category</button>
                  </div>
                </form>

                <!-- Product Form -->
                <form v-if="activeTab === 'products'" @submit.prevent="submitProduct" class="space-y-6">
                  
                  <!-- Basic Info -->
                  <div class="bg-white p-5 rounded-2xl border border-slate-200 space-y-4 shadow-sm">
                      <h3 class="text-sm font-bold text-slate-800 uppercase tracking-widest border-b border-slate-100 pb-2">Basic Info</h3>
                      <div class="grid gap-4 sm:grid-cols-2">
                        <label class="block"><span class="text-sm font-semibold text-slate-700">Name</span><input v-model="productForm.name" type="text" class="mt-1 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:bg-white" /></label>
                        <label class="block"><span class="text-sm font-semibold text-slate-700">Slug</span><input v-model="productForm.slug" type="text" class="mt-1 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:bg-white" /></label>
                      </div>
                      <div class="grid gap-4 sm:grid-cols-3">
                        <label class="block"><span class="text-sm font-semibold text-slate-700">Category</span>
                          <select v-model="productForm.product_category_id" class="mt-1 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">
                            <option v-for="category in categoryList" :key="category.id" :value="category.id">{{ category.name }}</option>
                          </select>
                        </label>
                        <label class="block"><span class="text-sm font-semibold text-slate-700">Base Price ($)</span><input v-model.number="productForm.base_price" type="number" min="0" step="0.01" class="mt-1 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:bg-white" /></label>
                        <label class="block"><span class="text-sm font-semibold text-slate-700">Online Design?</span>
                          <select v-model="productForm.supports_online_design" class="mt-1 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">
                            <option :value="true">Yes</option>
                            <option :value="false">No</option>
                          </select>
                        </label>
                      </div>
                      <div class="grid gap-4 sm:grid-cols-2 items-end">
                        <label class="block"><span class="text-sm font-semibold text-slate-700">Product Thumbnail URL</span><input v-model="productForm.image_path" type="text" placeholder="https://example.com/image.jpg" class="mt-1 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:bg-white" /></label>
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-3 flex items-center justify-center">
                          <div class="text-center">
                            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500 mb-2">Thumbnail preview</p>
                            <img v-if="getProductThumbnailUrl()" :src="getProductThumbnailUrl()" alt="Product thumbnail" class="mx-auto h-24 w-24 rounded-2xl object-cover border border-slate-200" />
                            <div v-else class="h-24 w-24 rounded-2xl bg-slate-100 flex items-center justify-center text-xs text-slate-400">No image</div>
                          </div>
                        </div>
                      </div>
                      <label class="block"><span class="text-sm font-semibold text-slate-700">Sizes (CSV)</span><input v-model="productForm.sizes" type="text" placeholder="S, M, L, XL" class="mt-1 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:bg-white" /></label>
                  </div>

                  <!-- Variant Builder -->
                  <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                      <div class="flex items-center justify-between border-b border-slate-100 pb-2 mb-4">
                          <h3 class="text-sm font-bold text-slate-800 uppercase tracking-widest">Color Variants & Views</h3>
                          <button type="button" @click="addVariant" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 flex items-center gap-1"><Plus class="h-4 w-4"/> Add Color</button>
                      </div>

                      <div class="space-y-6">
                          <div v-for="(variant, index) in productForm.variants" :key="index" class="p-4 bg-slate-50 border border-slate-200 rounded-xl relative">
                              <button type="button" @click="removeVariant(index)" class="absolute top-3 right-3 text-slate-400 hover:text-rose-500" title="Remove Color Variant"><X class="h-5 w-5"/></button>
                              
                              <div class="grid grid-cols-2 gap-4 mb-4 pr-8">
                                  <label class="block"><span class="text-xs font-bold text-slate-600">Color Name</span><input v-model="variant.color_name" type="text" placeholder="e.g. Red" class="mt-1 w-full rounded border border-slate-300 px-2 py-1 text-sm outline-none focus:border-emerald-500" /></label>
                                  <label class="block"><span class="text-xs font-bold text-slate-600">Hex Code</span><input v-model="variant.hex" type="color" class="mt-1 w-full h-8 cursor-pointer rounded border border-slate-300 p-0" /></label>
                              </div>

                              <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                  <!-- Front Upload -->
                                  <div class="border border-dashed border-slate-300 rounded bg-white p-3 flex flex-col items-center justify-center text-center relative hover:bg-slate-50 transition">
                                      <p class="text-[10px] font-bold text-slate-500 uppercase mb-2">Front Image</p>
                                      <div v-if="getVariantPreviewUrl(index, 'front_image')" class="mb-2"><img :src="getVariantPreviewUrl(index, 'front_image')" class="h-12 object-contain" /></div>
                                      <ImagePlus v-else class="h-6 w-6 text-slate-400 mb-2" />
                                      <input type="file" @change="e => handleVariantFile(e, index, 'front_image')" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*"/>
                                      <span class="text-[10px] text-emerald-600 font-bold bg-emerald-50 px-2 py-1 rounded">Upload</span>
                                  </div>

                                  <!-- Back Upload -->
                                  <div class="border border-dashed border-slate-300 rounded bg-white p-3 flex flex-col items-center justify-center text-center relative hover:bg-slate-50 transition">
                                      <p class="text-[10px] font-bold text-slate-500 uppercase mb-2">Back Image</p>
                                      <div v-if="getVariantPreviewUrl(index, 'back_image')" class="mb-2"><img :src="getVariantPreviewUrl(index, 'back_image')" class="h-12 object-contain" /></div>
                                      <ImagePlus v-else class="h-6 w-6 text-slate-400 mb-2" />
                                      <input type="file" @change="e => handleVariantFile(e, index, 'back_image')" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*"/>
                                      <span class="text-[10px] text-emerald-600 font-bold bg-emerald-50 px-2 py-1 rounded">Upload</span>
                                  </div>

                                  <!-- Left Upload -->
                                  <div class="border border-dashed border-slate-300 rounded bg-white p-3 flex flex-col items-center justify-center text-center relative hover:bg-slate-50 transition">
                                      <p class="text-[10px] font-bold text-slate-500 uppercase mb-2">Left Image</p>
                                      <div v-if="getVariantPreviewUrl(index, 'left_image')" class="mb-2"><img :src="getVariantPreviewUrl(index, 'left_image')" class="h-12 object-contain" /></div>
                                      <ImagePlus v-else class="h-6 w-6 text-slate-400 mb-2" />
                                      <input type="file" @change="e => handleVariantFile(e, index, 'left_image')" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*"/>
                                      <span class="text-[10px] text-slate-600 font-bold bg-slate-100 px-2 py-1 rounded">Optional</span>
                                  </div>

                                  <!-- Right Upload -->
                                  <div class="border border-dashed border-slate-300 rounded bg-white p-3 flex flex-col items-center justify-center text-center relative hover:bg-slate-50 transition">
                                      <p class="text-[10px] font-bold text-slate-500 uppercase mb-2">Right Image</p>
                                      <div v-if="getVariantPreviewUrl(index, 'right_image')" class="mb-2"><img :src="getVariantPreviewUrl(index, 'right_image')" class="h-12 object-contain" /></div>
                                      <ImagePlus v-else class="h-6 w-6 text-slate-400 mb-2" />
                                      <input type="file" @change="e => handleVariantFile(e, index, 'right_image')" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*"/>
                                      <span class="text-[10px] text-slate-600 font-bold bg-slate-100 px-2 py-1 rounded">Optional</span>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>

                  <!-- Save Button -->
                  <div class="flex justify-end pt-4">
                      <button type="submit" :disabled="productForm.processing" class="rounded-full bg-emerald-600 px-10 py-4 text-base font-black text-white shadow-xl shadow-emerald-500/20 transition hover:bg-emerald-700 disabled:opacity-50">
                          {{ productForm.processing ? 'Uploading & Saving...' : (productForm.id ? 'Save Changes' : 'Create Product') }}
                      </button>
                  </div>
                </form>

              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </AuthenticatedLayout>
</template>
