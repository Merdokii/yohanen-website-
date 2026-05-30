<script setup>
import SiteHeader from '@/Components/SiteHeader.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { Building2, PackageCheck, Truck } from 'lucide-vue-next';

const page = usePage();

const roles = computed(() => page.props.auth.user?.roles?.map((role) => role.name) ?? []);
const requestHref = computed(() => roles.value.includes('printing_company') ? '/printing-company/delivery-requests' : route('login', { redirect: '/for-printers' }));
</script>

<template>
    <Head title="For Printers - YOHANANE Printing" />

    <div class="min-h-screen bg-[#FDFEFA] pb-24 text-slate-900 md:pb-0">
        <SiteHeader />

        <section class="bg-white pt-28 md:pt-32">
            <div class="mx-auto grid max-w-7xl gap-10 px-6 py-16 lg:grid-cols-[0.9fr_1.1fr] lg:px-8">
                <div>
                    <p class="text-sm font-black uppercase tracking-[0.35em] text-[#64b70c]">For printers</p>
                    <h1 class="mt-4 text-5xl font-black leading-tight text-[#1f6416] md:text-6xl">Delivery and bulk support for printing companies.</h1>
                    <p class="mt-6 text-lg leading-8 text-slate-500">Request printing material delivery, manage bulk orders, and join the YOHANANE partner program.</p>
                    <Link :href="requestHref" class="mt-8 inline-flex items-center gap-3 rounded-full bg-[#64b70c] px-8 py-4 text-sm font-black uppercase tracking-[0.28em] text-white">
                        Request Delivery
                        <Truck class="h-4 w-4" />
                    </Link>
                </div>
                <div class="grid gap-5">
                    <div class="rounded-md border border-slate-100 bg-[#F8FAFC] p-8">
                        <Truck class="mb-5 h-7 w-7 text-[#64b70c]" />
                        <h2 class="text-2xl font-black text-[#1f6416]">Printing Material Delivery</h2>
                        <p class="mt-3 text-slate-500">Coordinate pickup and drop-off requests with admin assignment and status tracking.</p>
                    </div>
                    <div class="rounded-md border border-slate-100 bg-[#F8FAFC] p-8">
                        <PackageCheck class="mb-5 h-7 w-7 text-[#64b70c]" />
                        <h2 class="text-2xl font-black text-[#1f6416]">Bulk Printing Support</h2>
                        <p class="mt-3 text-slate-500">Plan high-volume material movement and production support.</p>
                    </div>
                    <div class="rounded-md border border-slate-100 bg-[#F8FAFC] p-8">
                        <Building2 class="mb-5 h-7 w-7 text-[#64b70c]" />
                        <h2 class="text-2xl font-black text-[#1f6416]">Partner Program</h2>
                        <p class="mt-3 text-slate-500">Maintain company details, communication, requests, and notifications in one dashboard.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>
