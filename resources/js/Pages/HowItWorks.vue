<script setup>
import SiteHeader from '@/Components/SiteHeader.vue';
import { Head } from '@inertiajs/vue3';
import { CheckCircle2, PackageSearch, Palette, ShoppingCart } from 'lucide-vue-next';

const steps = [
    { title: 'Browse Products', text: 'Choose cards, flyers, banners, merch, ID cards, or custom print.', icon: PackageSearch },
    { title: 'Customize / Upload', text: 'Use the design studio, upload artwork, or reuse a saved design.', icon: Palette },
    { title: 'Add to Cart / Checkout', text: 'Review pricing, quantity, options, payment, and proof details.', icon: ShoppingCart },
    { title: 'Track Order', text: 'Follow proofing, production, delivery, and completion status.', icon: CheckCircle2 },
];
</script>

<template>
    <Head title="How It Works - YOHANANE Printing" />

    <div class="min-h-screen bg-[#FDFEFA] pb-24 text-slate-900 md:pb-0">
        <SiteHeader />
        <section class="bg-white pt-28 md:pt-32">
            <div class="mx-auto max-w-7xl px-6 py-16 lg:px-8">
                <p class="text-sm font-black uppercase tracking-[0.35em] text-[#64b70c]">How it works</p>
                <h1 class="mt-4 max-w-4xl text-5xl font-black leading-tight text-[#1f6416] md:text-6xl">From product idea to tracked delivery.</h1>
                <div class="mt-12 grid gap-6 md:grid-cols-4">
                    <div v-for="(step, index) in steps" :key="step.title" class="rounded-md border border-slate-100 bg-[#F8FAFC] p-7">
                        <p class="text-xs font-black uppercase tracking-[0.25em] text-slate-400">Step {{ index + 1 }}</p>
                        <component :is="step.icon" class="mt-6 h-7 w-7 text-[#64b70c]" />
                        <h2 class="mt-5 text-xl font-black text-[#1f6416]">{{ step.title }}</h2>
                        <p class="mt-3 text-slate-500">{{ step.text }}</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>
