<script setup>
import SiteHeader from '@/Components/SiteHeader.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { Star, ShoppingCart, Upload, Palette } from 'lucide-vue-next';

const props = defineProps({ product: Object });

const selectedImage = ref(0);
const selectedColor = ref(props.product?.colors?.[0] ?? 'Black');
const selectedSize = ref(props.product?.sizes?.[0] ?? 'M');
const quantity = ref(1);
const uploadName = ref('');

const galleryImages = computed(() => {
  if (props.product?.images?.length) return props.product.images;
  const variantImages = props.product?.printOptions?.variants?.flatMap((variant) => [
    variant.front_image,
    variant.back_image,
    variant.left_image,
    variant.right_image,
  ].filter(Boolean)) ?? [];

  if (variantImages.length) {
    return variantImages;
  }
  return [
    'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&q=80&w=900',
    'https://images.unsplash.com/photo-1545239351-1141bd82e8a6?auto=format&fit=crop&q=80&w=900',
    'https://images.unsplash.com/photo-1536305030012-26d2a125b5e7?auto=format&fit=crop&q=80&w=900',
    'https://images.unsplash.com/photo-1506459225024-1428097a7e18?auto=format&fit=crop&q=80&w=900',
  ];
});

const colorOptions = computed(() => {
  return props.product?.colors?.length ? props.product.colors : [selectedColor.value];
});

const sizeOptions = computed(() => {
  return props.product?.sizes?.length ? props.product.sizes : [selectedSize.value];
});

const totalPrice = computed(() => {
  const price = props.product?.basePrice ?? 0;
  return (price * quantity.value).toLocaleString('en-US', { style: 'currency', currency: 'USD' });
});

const ratingStars = computed(() => Array.from({ length: 5 }, (_, index) => index < 4));
</script>

<template>
    <Head :title="`${product.name} - YOHANANE Printing`" />

    <div class="min-h-screen bg-[#F7F9F9] pb-24 text-slate-900 md:pb-0">
        <SiteHeader />

        <section class="bg-white pt-28 md:pt-32">
            <div class="mx-auto max-w-7xl px-6 py-16 lg:px-8">
                <div class="grid gap-10 lg:grid-cols-[1.1fr_0.9fr]">
                    <div class="space-y-8">
                        <div class="rounded-[2rem] border border-slate-200 bg-slate-50 p-6 shadow-sm md:p-8">
                            <div class="grid gap-6 lg:grid-cols-[1.35fr_0.65fr]">
                                <div class="space-y-4">
                                    <p class="text-sm font-black uppercase tracking-[0.35em] text-emerald-600">Product</p>
                                    <h1 class="text-4xl font-black tracking-tight text-slate-900 sm:text-5xl">{{ product.name }}</h1>
                                    <div class="flex flex-wrap items-center gap-4 text-sm text-slate-500">
                                        <div class="flex items-center gap-2">
                                            <span class="inline-flex items-center rounded-full bg-emerald-100 px-3 py-1 font-semibold text-emerald-700">4.7</span>
                                            <span class="flex items-center gap-1 text-amber-500">
                                                <Star v-for="i in 5" :key="i" class="h-4 w-4" :class="i <= 4 ? 'fill-current' : 'opacity-30'" />
                                            </span>
                                            <span class="text-slate-400">(214 reviews)</span>
                                        </div>
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs uppercase tracking-[0.25em] text-slate-600">Free shipping</span>
                                    </div>
                                    <p class="text-base leading-8 text-slate-600">{{ product.description ?? 'Premium print product built for high-resolution quality and fast production across banners, apparel, mugs, and packaging.' }}</p>
                                </div>

                                <div class="rounded-[1.75rem] bg-white p-6 shadow-sm">
                                    <p class="text-xs font-black uppercase tracking-[0.35em] text-slate-400">Price</p>
                                    <p class="mt-3 text-4xl font-black text-slate-900">${{ product.basePrice }}</p>
                                    <p class="mt-4 text-sm text-slate-500">Starting price per 100 units. Customize quantity and finish options before checkout.</p>
                                </div>
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-[0.9fr_0.35fr]">
                            <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
                                <img
                                    :src="galleryImages[selectedImage]"
                                    :alt="product.name"
                                    class="h-[28rem] w-full rounded-[1.5rem] object-cover"
                                />
                                <div class="mt-4 grid grid-cols-4 gap-4">
                                    <button
                                        v-for="(image, index) in galleryImages"
                                        :key="image"
                                        type="button"
                                        @click="selectedImage = index"
                                        class="overflow-hidden rounded-3xl border transition focus:outline-none"
                                        :class="selectedImage === index ? 'border-emerald-500 ring-2 ring-emerald-200' : 'border-slate-200'"
                                    >
                                        <img :src="image" :alt="`Thumbnail ${index + 1}`" class="h-20 w-full object-cover" />
                                    </button>
                                </div>
                            </div>

                            <div class="space-y-4 rounded-[2rem] border border-slate-200 bg-slate-50 p-6 shadow-sm">
                                <div class="space-y-3">
                                    <p class="text-sm font-black uppercase tracking-[0.35em] text-slate-400">Quick actions</p>
                                    <div class="grid gap-3">
                                        <Link :href="`/studio?product=${product.slug}`" class="inline-flex w-full items-center justify-center gap-2 rounded-3xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">
                                            <Palette class="h-4 w-4" />
                                            Start design studio
                                        </Link>
                                        <Link :href="`/studio?product=${product.slug}&action=upload`" class="inline-flex w-full items-center justify-center gap-2 rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-900 transition hover:bg-slate-100">
                                            <Upload class="h-4 w-4 text-emerald-600" />
                                            Upload artwork
                                        </Link>
                                    </div>
                                </div>

                                <div class="rounded-[1.75rem] bg-white p-4">
                                    <div class="flex items-center justify-between text-sm text-slate-500">
                                        <span>Delivery</span>
                                        <span class="font-semibold text-slate-900">2-4 business days</span>
                                    </div>
                                    <div class="mt-3 flex items-center justify-between text-sm text-slate-500">
                                        <span>Quality</span>
                                        <span class="font-semibold text-slate-900">Premium print</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <p class="text-xs font-black uppercase tracking-[0.35em] text-slate-400">Product details</p>
                                    <ul class="mt-4 space-y-3 text-sm leading-7 text-slate-600">
                                        <li><span class="font-semibold text-slate-900">Category:</span> {{ product.category ?? 'Custom Print' }}</li>
                                        <li><span class="font-semibold text-slate-900">Format:</span> {{ product.format ?? 'Digital print ready' }}</li>
                                        <li><span class="font-semibold text-slate-900">Material:</span> {{ product.material ?? 'Premium stock' }}</li>
                                    </ul>
                                </div>
                                <div>
                                    <p class="text-xs font-black uppercase tracking-[0.35em] text-slate-400">Highlights</p>
                                    <ul class="mt-4 space-y-3 text-sm leading-7 text-slate-600">
                                        <li>Fast turnaround</li>
                                        <li>High-resolution output</li>
                                        <li>Suitable for bulk orders</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <aside class="space-y-6">
                        <div class="sticky top-28 rounded-[2rem] border border-slate-200 bg-slate-50 p-6 shadow-sm">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <p class="text-sm font-black uppercase tracking-[0.35em] text-slate-400">Your selection</p>
                                    <p class="mt-2 text-3xl font-black text-slate-900">{{ totalPrice }}</p>
                                </div>
                                <span class="rounded-full bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm">In stock</span>
                            </div>

                            <div class="mt-6 space-y-4">
                                <div>
                                    <label class="text-sm font-semibold text-slate-600">Color</label>
                                    <select v-model="selectedColor" class="mt-3 w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-emerald-500">
                                        <option v-for="color in colorOptions" :key="color" :value="color">{{ color }}</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="text-sm font-semibold text-slate-600">Size</label>
                                    <select v-model="selectedSize" class="mt-3 w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-emerald-500">
                                        <option v-for="size in sizeOptions" :key="size" :value="size">{{ size }}</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="text-sm font-semibold text-slate-600">Quantity</label>
                                    <input v-model="quantity" type="number" min="1" class="mt-3 w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-emerald-500" />
                                </div>
                            </div>

                            <button class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-3xl bg-emerald-600 px-4 py-4 text-sm font-bold uppercase tracking-[0.25em] text-white shadow-lg shadow-emerald-500/20 transition hover:bg-emerald-700">
                                <ShoppingCart class="h-4 w-4" />
                                Add to cart
                            </button>
                        </div>

                        <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
                            <p class="text-sm font-black uppercase tracking-[0.35em] text-slate-400">Description</p>
                            <p class="mt-4 text-sm leading-7 text-slate-600">{{ product.longDescription ?? 'A modern, premium print product designed to help brands stand out with crisp graphics, vibrant color, and dependable delivery timelines.' }}</p>
                        </div>

                        <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
                            <p class="text-sm font-black uppercase tracking-[0.35em] text-slate-400">Fit & features</p>
                            <ul class="mt-4 space-y-3 text-sm leading-7 text-slate-600">
                                <li>Professional-grade print finishes</li>
                                <li>Ideal for retail and promotional items</li>
                                <li>Custom dimensions available</li>
                            </ul>
                        </div>
                    </aside>
                </div>
            </div>
        </section>
    </div>
</template>
