<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { Bell, Boxes, FileText, MessageCircle, Settings, Truck } from 'lucide-vue-next';

const props = defineProps({
    area: String,
    module: String,
    title: String,
});

const areaLabel = computed(() => props.area.replace('-', ' '));

const moduleDetails = computed(() => {
    const details = {
        'my-orders': ['Order List', 'Order Details', 'Track Status'],
        'my-designs': ['Saved Designs', 'Edit / Reuse'],
        cart: ['Cart Items', 'Checkout Prep'],
        messages: ['Support Threads', 'Communication'],
        notifications: ['Live Alerts', 'Unread Updates'],
        'profile-settings': ['Profile', 'Security', 'Preferences'],
        'delivery-requests': ['Create Request', 'Active Requests', 'Completed Requests', 'Request Details'],
        'bulk-orders': ['Bulk Jobs', 'Material Planning'],
        'partner-tools': ['Company Tools', 'Partner Resources'],
        'company-info': ['Profile', 'Company Info', 'Approval Status'],
        'product-management': ['Categories', 'Products', 'Pricing Rules'],
        'orders-management': ['Orders', 'Assignment', 'Status Updates'],
        'customers-management': ['Customer Directory', 'Customer Activity'],
        'printing-companies-management': ['Companies', 'Approvals', 'Capabilities'],
        'delivery-system': ['Requests', 'Assign Delivery', 'Map Integration Placeholder', 'Status Tracking'],
        'design-management': ['Uploads', 'Saved Designs', 'Design Review'],
        'content-management': ['Pages', 'Testimonials', 'Portfolio'],
        'notifications-system': ['Broadcasts', 'Role Alerts', 'Unread Queue'],
        settings: ['System Settings', 'Role Rules', 'Platform Controls'],
    };

    return details[props.module] ?? ['Overview', 'Records', 'Actions'];
});
</script>

<template>
    <Head :title="title" />

    <AuthenticatedLayout>
        <section class="bg-[#FDFEFA] py-10">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="rounded-md border border-slate-100 bg-white p-8 shadow-xl shadow-slate-200/70">
                    <p class="text-xs font-black uppercase tracking-[0.35em] text-[#64b70c]">{{ areaLabel }} module</p>
                    <h1 class="mt-3 text-4xl font-black capitalize text-[#1f6416]">{{ title }}</h1>
                    <p class="mt-4 max-w-3xl text-slate-500">
                        This secured module is wired into the role-based dashboard architecture and ready for deeper CRUD workflows, API actions, and live updates.
                    </p>

                    <div class="mt-8 grid gap-4 md:grid-cols-3">
                        <div v-for="detail in moduleDetails" :key="detail" class="rounded-md border border-slate-100 bg-[#F8FAFC] p-5">
                            <FileText class="mb-4 h-5 w-5 text-[#64b70c]" />
                            <p class="font-black text-[#1f6416]">{{ detail }}</p>
                        </div>
                    </div>

                    <div class="mt-8 grid gap-4 md:grid-cols-4">
                        <Link href="/dashboard" class="rounded-md bg-[#1f6416] p-5 font-black text-white">Back to Dashboard</Link>
                        <div class="rounded-md bg-[#64b70c]/10 p-5"><Truck class="mb-3 h-5 w-5 text-[#64b70c]" /><p class="font-bold text-slate-700">Delivery-ready</p></div>
                        <div class="rounded-md bg-[#64b70c]/10 p-5"><MessageCircle class="mb-3 h-5 w-5 text-[#64b70c]" /><p class="font-bold text-slate-700">Messaging-ready</p></div>
                        <div class="rounded-md bg-[#64b70c]/10 p-5"><Bell class="mb-3 h-5 w-5 text-[#64b70c]" /><p class="font-bold text-slate-700">Notifications-ready</p></div>
                    </div>
                </div>
            </div>
        </section>
    </AuthenticatedLayout>
</template>
