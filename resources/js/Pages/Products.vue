<script setup>
import SiteHeader from '@/Components/SiteHeader.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, Filter, Search } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const props = defineProps({
    activeCategory: String,
    categories: Array,
    products: Array,
});

const searchQuery = ref('');
const selectedCategory = computed(() => props.categories.find((category) => category.slug === props.activeCategory));
const filteredCategories = computed(() => {
    const query = searchQuery.value.toLowerCase().trim();

    if (!query) {
        return props.categories;
    }

    return props.categories.filter((category) => {
        return [category.name, category.description, category.slug]
            .filter(Boolean)
            .some((value) => value.toLowerCase().includes(query));
    });
});

const displayProducts = computed(() => {
    const baseProducts = selectedCategory.value ? selectedCategory.value.products : props.products;
    const query = searchQuery.value.toLowerCase().trim();

    if (!query) {
        return baseProducts;
    }

    return baseProducts.filter((product) => {
        return [product.name, product.description, product.category_name, product.slug]
            .filter(Boolean)
            .some((value) => value.toLowerCase().includes(query));
    });
});

const filterButtons = computed(() => {
    return [{ name: 'All Products', slug: null }, ...props.categories.map((category) => ({ name: category.name, slug: category.slug }))];
});

</script>

<template>
    <Head title="Products - YOHANANE Printing" />

    <div class="min-h-screen bg-[#F7F9F9] pb-24 text-slate-900 md:pb-0">
        <SiteHeader />

        <section class="bg-white pt-28 md:pt-32">
            <div class="mx-auto max-w-7xl px-6 py-16 lg:px-8">
                <div class="flex flex-col gap-8 xl:flex-row xl:items-end xl:justify-between">
                    <div class="max-w-2xl">
                        <p class="text-sm font-black uppercase tracking-[0.35em] text-emerald-600">Products</p>
                        <h1 class="mt-4 text-4xl font-black tracking-tight text-slate-900 sm:text-5xl">Find the perfect print product for your next campaign.</h1>
                        <p class="mt-5 text-base leading-8 text-slate-500 sm:text-lg">Browse premium printing solutions with fast turnaround, easy file upload, and customizable pricing.</p>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm">
                            <Filter class="h-4 w-4 text-emerald-600" />
                            Filter
                        </div>
                    </div>
                </div>

                <div class="mt-10 grid gap-4 lg:grid-cols-[1fr_auto]">
                    <div class="relative rounded-full border border-slate-200 bg-slate-100 px-4 py-3 shadow-sm">
                        <Search class="absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                        <input
                            type="search"
                            v-model="searchQuery"
                            placeholder="Search products"
                            class="w-full rounded-full border-0 bg-transparent py-2 pl-10 pr-4 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none"
                        />
                    </div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-3 shadow-sm">
                        <Filter class="h-4 w-4 text-emerald-600" />
                        <span class="text-sm font-semibold text-slate-700">Filter</span>
                    </div>
                </div>

                <div class="mt-6 overflow-x-auto pb-2">
                    <div class="flex gap-2 whitespace-nowrap">
                        <Link
                            v-for="filter in filterButtons"
                            :key="filter.name"
                            :href="filter.slug ? route('products.category', filter.slug) : route('products')"
                            class="rounded-full px-5 py-3 text-sm font-semibold transition hover:bg-emerald-50 hover:text-emerald-700"
                            :class="(!filter.slug && !props.activeCategory) || filter.slug === props.activeCategory ? 'bg-slate-900 text-white shadow' : 'bg-slate-100 text-slate-700'"
                        >
                            {{ filter.name }}
                        </Link>
                    </div>
                </div>

                <div class="mt-10 grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
                    <article
                        v-if="!selectedCategory"
                        v-for="category in filteredCategories"
                        :key="category.slug"
                        class="group overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl"
                    >
                        <div class="relative overflow-hidden rounded-t-[2rem] bg-slate-100">
                            <img
                                :src="category.image_path || 'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&q=80&w=800'"
                                :alt="category.name"
                                class="h-60 w-full object-cover transition duration-500 group-hover:scale-105"
                            />
                            <div class="absolute inset-x-0 bottom-0 rounded-b-[2rem] bg-gradient-to-t from-slate-950/80 to-transparent px-5 py-4 text-white">
                                <p class="text-xs uppercase tracking-[0.3em] text-slate-200">{{ category.product_count }} products</p>
                                <h2 class="mt-2 text-2xl font-black">{{ category.name }}</h2>
                            </div>
                        </div>

                        <div class="space-y-4 p-6">
                            <p class="text-sm leading-6 text-slate-500">{{ category.description }}</p>
                            <div class="flex items-center justify-between gap-4">
                                <span class="rounded-full bg-slate-100 px-3 py-2 text-xs font-bold uppercase tracking-[0.25em] text-slate-700">View</span>
                                <Link
                                    :href="route('products.category', category.slug)"
                                    class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-emerald-600 text-white shadow-lg shadow-emerald-500/20 transition hover:bg-emerald-700"
                                >
                                    <ArrowRight class="h-4 w-4" />
                                </Link>
                            </div>
                        </div>
                    </article>

                    <article
                        v-else
                        v-for="product in displayProducts"
                        :key="product.slug"
                        class="group overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl"
                    >
                        <div class="relative overflow-hidden rounded-t-[2rem] bg-slate-100">
                            <img
                                :src="product.image_path || 'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&q=80&w=800'"
                                :alt="product.name"
                                class="h-60 w-full object-cover transition duration-500 group-hover:scale-105"
                            />
                            <div class="absolute inset-x-0 bottom-0 rounded-b-[2rem] bg-gradient-to-t from-slate-950/80 to-transparent px-5 py-4 text-white">
                                <p class="text-xs uppercase tracking-[0.3em] text-slate-200">${{ product.base_price }}</p>
                                <h2 class="mt-2 text-2xl font-black">{{ product.name }}</h2>
                            </div>
                        </div>

                        <div class="space-y-4 p-6">
                            <p class="text-sm leading-6 text-slate-500">{{ product.description }}</p>
                            <div class="flex items-center justify-between gap-4">
                                <span class="rounded-full bg-slate-100 px-3 py-2 text-xs font-bold uppercase tracking-[0.25em] text-slate-700">{{ product.category_name }}</span>
                                <Link
                                    :href="route('product.details', product.slug)"
                                    class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-emerald-600 text-white shadow-lg shadow-emerald-500/20 transition hover:bg-emerald-700"
                                >
                                    <ArrowRight class="h-4 w-4" />
                                </Link>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    </div>
</template>
