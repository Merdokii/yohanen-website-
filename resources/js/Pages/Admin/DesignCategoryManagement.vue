<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { CheckCircle2, Plus, Pencil, Trash2, Palette } from 'lucide-vue-next';

const props = defineProps({
  categories: Array,
});

const categoryForm = useForm({
  id: null,
  name: '',
  slug: '',
  description: '',
  image_path: '',
  sort_order: 0,
  is_active: true,
});

const deleteForm = useForm({});

const categoryList = computed(() => props.categories);

const resetForm = () => {
  categoryForm.reset();
  categoryForm.is_active = true;
  categoryForm.sort_order = 0;
};

const editCategory = (category) => {
  categoryForm.id = category.id;
  categoryForm.name = category.name;
  categoryForm.slug = category.slug;
  categoryForm.description = category.description;
  categoryForm.image_path = category.image_path;
  categoryForm.sort_order = category.sort_order;
  categoryForm.is_active = category.is_active;
};

const submitCategory = () => {
  if (categoryForm.id) {
    categoryForm.put(route('admin.design-category-management.update', categoryForm.id), { preserveScroll: true });
    return;
  }

  categoryForm.post(route('admin.design-category-management.store'), { preserveScroll: true });
};

const deleteCategory = (id) => {
  if (!window.confirm('Delete this category?')) return;
  deleteForm.delete(route('admin.design-category-management.destroy', id), { preserveScroll: true });
};
</script>

<template>
  <Head title="Admin Design Category Management" />

  <AuthenticatedLayout>
    <section class="bg-[#F7F9F9] py-10">
      <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/50">
          <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
              <p class="text-xs font-black uppercase tracking-[0.35em] text-emerald-600">Admin module</p>
              <h1 class="mt-3 text-4xl font-black text-slate-900">Design Category Management</h1>
              <p class="mt-4 max-w-2xl text-slate-500">Create, update, and manage design categories for the studio.</p>
            </div>
            <div class="inline-flex items-center gap-3 rounded-full bg-emerald-50 px-5 py-3 text-sm font-semibold text-emerald-700 shadow-sm">
              <CheckCircle2 class="h-5 w-5" />
              Admin-only content
            </div>
          </div>

          <div class="mt-10 grid gap-8 xl:grid-cols-[1.3fr_0.9fr]">
            <div class="space-y-8">
              <div class="space-y-4">
                <div class="rounded-[1.75rem] bg-slate-50 p-6 shadow-sm">
                  <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                      <h2 class="text-2xl font-black text-slate-900">Design Categories</h2>
                      <p class="mt-2 text-sm text-slate-500">Manage categories for design templates and blank starts.</p>
                    </div>
                    <span class="rounded-full bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm">{{ categoryList.length }} total</span>
                  </div>

                  <div class="mt-6 overflow-hidden rounded-[1.75rem] border border-slate-200 bg-white">
                    <table class="min-w-full text-left text-sm text-slate-700">
                      <thead class="bg-slate-100 text-slate-500">
                        <tr>
                          <th class="px-5 py-4">Name</th>
                          <th class="px-5 py-4">Slug</th>
                          <th class="px-5 py-4">Status</th>
                          <th class="px-5 py-4">Sort</th>
                          <th class="px-5 py-4">Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="category in categoryList" :key="category.id" class="border-t border-slate-200">
                          <td class="px-5 py-4 font-semibold text-slate-900">{{ category.name }}</td>
                          <td class="px-5 py-4 text-slate-500">{{ category.slug }}</td>
                          <td class="px-5 py-4">
                            <span :class="category.is_active ? 'rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700' : 'rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500'">{{ category.is_active ? 'Active' : 'Inactive' }}</span>
                          </td>
                          <td class="px-5 py-4 text-slate-500">{{ category.sort_order }}</td>
                          <td class="px-5 py-4 text-right">
                            <button type="button" class="mr-3 text-slate-600 hover:text-emerald-700" @click="editCategory(category)">
                              <Pencil class="inline h-4 w-4" />
                            </button>
                            <button type="button" class="text-rose-500 hover:text-rose-600" @click="deleteCategory(category.id)">
                              <Trash2 class="inline h-4 w-4" />
                            </button>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>

            <div class="space-y-6">
              <div class="rounded-[1.75rem] bg-slate-50 p-6 shadow-sm">
                <div class="flex items-center justify-between gap-4">
                  <div>
                    <h2 class="text-2xl font-black text-slate-900">Category details</h2>
                    <p class="mt-2 text-sm text-slate-500">Add or edit the selected category below.</p>
                  </div>
                  <button type="button" class="rounded-full bg-white px-4 py-2 text-xs font-semibold uppercase tracking-[0.3em] text-slate-700 shadow-sm" @click="resetForm()">New Category</button>
                </div>

                <form @submit.prevent="submitCategory()" class="space-y-4">
                  <div class="grid gap-4 sm:grid-cols-2">
                    <label class="block">
                      <span class="text-sm font-semibold text-slate-700">Name</span>
                      <input v-model="categoryForm.name" type="text" class="mt-2 w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-emerald-500" />
                    </label>
                    <label class="block">
                      <span class="text-sm font-semibold text-slate-700">Slug</span>
                      <input v-model="categoryForm.slug" type="text" class="mt-2 w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-emerald-500" />
                    </label>
                  </div>

                  <label class="block">
                    <span class="text-sm font-semibold text-slate-700">Description</span>
                    <textarea v-model="categoryForm.description" rows="4" class="mt-2 w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-emerald-500"></textarea>
                  </label>

                  <div class="grid gap-4 sm:grid-cols-2">
                    <label class="block">
                      <span class="text-sm font-semibold text-slate-700">Image URL</span>
                      <input v-model="categoryForm.image_path" type="text" class="mt-2 w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-emerald-500" />
                    </label>
                    <label class="block">
                      <span class="text-sm font-semibold text-slate-700">Sort order</span>
                      <input v-model.number="categoryForm.sort_order" type="number" min="0" class="mt-2 w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-emerald-500" />
                    </label>
                  </div>

                  <div class="grid gap-4 sm:grid-cols-2">
                    <label class="block">
                      <span class="text-sm font-semibold text-slate-700">Status</span>
                      <select v-model="categoryForm.is_active" class="mt-2 w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-emerald-500">
                        <option :value="true">Active</option>
                        <option :value="false">Inactive</option>
                      </select>
                    </label>
                    <div class="flex items-end justify-end">
                      <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-500/20 transition hover:bg-emerald-700">
                        <Plus class="h-4 w-4" />
                        {{ categoryForm.id ? 'Update category' : 'Create category' }}
                      </button>
                    </div>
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
