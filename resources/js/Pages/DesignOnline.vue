<script setup>
import SiteHeader from '@/Components/SiteHeader.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { FileImage, Layers, Palette, ArrowRight } from 'lucide-vue-next';

const page = usePage();
const isAuthenticated = !!page.props.auth?.user;

const flows = [
    { title: 'Choose Template', description: 'Start with reusable layouts for cards, flyers, banners, merch, and IDs.', href: '/studio?mode=template', icon: Layers },
    { title: 'Start Blank', description: 'Open a clean canvas and build your print design from scratch.', href: '/studio?mode=blank', icon: Palette },
    { title: 'Upload & Edit', description: 'Upload an existing design, then resize, add text, and prepare for checkout.', href: '/studio?mode=upload', icon: FileImage },
];
</script>

<template>
    <Head title="Design Online - YOHANANE Printing" />

    <div class="min-h-screen bg-[#FDFEFA] pb-24 text-slate-900 md:pb-0">
        <SiteHeader />

        <section class="bg-white pt-28 md:pt-32">
            <div class="mx-auto max-w-7xl px-6 py-16 lg:px-8">
                <p class="text-sm font-black uppercase tracking-[0.35em] text-[#64b70c]">Design online</p>
                <h1 class="mt-4 max-w-4xl text-5xl font-black leading-tight text-[#1f6416] md:text-6xl">Create print-ready artwork in your browser.</h1>
                
                <div class="mt-8 flex flex-wrap gap-4">
                    <Link href="/studio" class="inline-flex h-12 items-center justify-center gap-2 rounded-md bg-[#64b70c] px-6 text-sm font-black uppercase tracking-[0.2em] text-white transition hover:bg-[#1f6416]">
                        Start Designing <ArrowRight class="h-4 w-4" />
                    </Link>
                    <p class="text-slate-500 max-w-lg mt-2">
                        Customize 2D prints like banners and flyers, or map your designs onto interactive 3D products like T-shirts and Mugs.
                    </p>
                </div>

                <div class="mt-16 grid gap-6 md:grid-cols-3">
                    <Link v-for="flow in flows" :key="flow.title" :href="flow.href" class="rounded-md border border-slate-100 bg-[#F8FAFC] p-8 shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                        <component :is="flow.icon" class="mb-6 h-8 w-8 text-[#64b70c]" />
                        <h2 class="text-2xl font-black text-[#1f6416]">{{ flow.title }}</h2>
                        <p class="mt-4 leading-7 text-slate-500">{{ flow.description }}</p>
                    </Link>
                </div>
            </div>
        </section>
    </div>
</template>

