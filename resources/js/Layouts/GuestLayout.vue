<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import SiteHeader from '@/Components/SiteHeader.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="min-h-screen bg-[#fdfefa] pb-24 text-slate-900 md:pb-0">
        <SiteHeader />

        <div class="grid min-h-screen pt-24 md:pt-28 lg:grid-cols-[0.95fr_1.05fr]">
            <section class="hidden bg-[#1f6416] px-10 py-12 text-white lg:flex lg:flex-col lg:justify-between">
                <Link href="/" class="flex items-center gap-4">
                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white">
                        <ApplicationLogo class="h-12 w-12 object-contain" />
                    </div>
                    <div>
                        <p class="text-xl font-black uppercase tracking-[0.28em]">YOHANANE</p>
                        <p class="text-xs font-bold uppercase tracking-[0.42em] text-[#b8f37a]">Printing</p>
                    </div>
                </Link>

                <div class="max-w-xl">
                    <p class="mb-5 text-sm font-black uppercase tracking-[0.35em] text-[#b8f37a]">Print portal</p>
                    <h1 class="text-5xl font-black leading-tight">Design, order, approve, and track premium print jobs.</h1>
                    <p class="mt-6 text-lg leading-8 text-green-50">
                        Sign in to continue your order, upload artwork, review proofs, and follow production from one dashboard.
                    </p>
                </div>

                <div class="grid grid-cols-3 gap-4 text-sm">
                    <div class="rounded-md border border-white/15 bg-white/10 p-4">
                        <p class="font-black">Proofing</p>
                        <p class="mt-1 text-green-50">Fast approvals</p>
                    </div>
                    <div class="rounded-md border border-white/15 bg-white/10 p-4">
                        <p class="font-black">Orders</p>
                        <p class="mt-1 text-green-50">Clear tracking</p>
                    </div>
                    <div class="rounded-md border border-white/15 bg-white/10 p-4">
                        <p class="font-black">Files</p>
                        <p class="mt-1 text-green-50">Artwork uploads</p>
                    </div>
                </div>
            </section>

            <main class="flex min-h-screen flex-col px-6 py-8 sm:px-10">
                <div class="flex items-center justify-between">
                    <Link href="/" class="flex items-center gap-3">
                        <ApplicationLogo class="h-12 w-12 object-contain" />
                        <div>
                            <p class="text-base font-black uppercase tracking-[0.28em] text-[#1f6416]">YOHANANE</p>
                            <p class="text-[10px] font-bold uppercase tracking-[0.35em] text-[#64b70c]">Printing</p>
                        </div>
                    </Link>
                    <Link href="/" class="text-sm font-bold text-slate-500 transition hover:text-[#1f6416]">
                        Home
                    </Link>
                </div>

                <div class="flex flex-1 items-center justify-center py-12">
                    <div class="w-full max-w-md rounded-md border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/70 sm:p-8">
                        <slot />
                    </div>
                </div>
            </main>
        </div>
    </div>
</template>
