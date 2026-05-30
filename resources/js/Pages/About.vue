<script setup>
import SiteHeader from '@/Components/SiteHeader.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, ShieldCheck, Sparkles, Truck } from 'lucide-vue-next';
</script>

<template>
    <Head title="About Us - YOHANANE Printing" />

    <div class="min-h-screen bg-[#FDFEFA] pb-24 text-slate-900 md:pb-0">
        <SiteHeader />
        <section class="bg-white pt-28 md:pt-32">
            <div class="mx-auto grid max-w-7xl gap-10 px-6 py-16 lg:grid-cols-[1fr_0.9fr] lg:px-8">
                <div>
                    <p class="text-sm font-black uppercase tracking-[0.35em] text-[#64b70c]">About us</p>
                    <h1 class="mt-4 text-5xl font-black leading-tight text-[#1f6416] md:text-6xl">A print platform for customers, teams, and printing partners.</h1>
                    <p class="mt-6 text-lg leading-8 text-slate-500">YOHANANE connects product browsing, online design, order management, delivery requests, and admin operations into one scalable ecosystem.</p>
                    <Link href="/contact" class="mt-8 inline-flex items-center gap-3 rounded-full bg-[#64b70c] px-8 py-4 text-sm font-black uppercase tracking-[0.28em] text-white">
                        Contact us <ArrowRight class="h-4 w-4" />
                    </Link>
                </div>
                <div class="grid gap-5">
                    <div class="rounded-md bg-[#F8FAFC] p-8"><Sparkles class="mb-5 h-7 w-7 text-[#64b70c]" /><h2 class="text-xl font-black text-[#1f6416]">Online design</h2><p class="mt-3 text-slate-500">Design, upload, reuse, and prepare print files.</p></div>
                    <div class="rounded-md bg-[#F8FAFC] p-8"><ShieldCheck class="mb-5 h-7 w-7 text-[#64b70c]" /><h2 class="text-xl font-black text-[#1f6416]">Controlled operations</h2><p class="mt-3 text-slate-500">Role-based dashboards keep work secure and organized.</p></div>
                    <div class="rounded-md bg-[#F8FAFC] p-8"><Truck class="mb-5 h-7 w-7 text-[#64b70c]" /><h2 class="text-xl font-black text-[#1f6416]">B2B logistics</h2><p class="mt-3 text-slate-500">Printing companies can request and track delivery support.</p></div>
                </div>
            </div>
        </section>
    </div>
</template>
