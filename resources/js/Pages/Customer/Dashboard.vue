<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DashboardWorkspace from '@/Components/DashboardWorkspace.vue';
import { FileImage, ShoppingBag, Edit3 } from 'lucide-vue-next';

const props = defineProps({
    stats: Object,
    recentOrders: Array,
    savedDesigns: {
        type: Array,
        default: () => [],
    },
});

const dashboardStats = computed(() => [
    { label: 'Total orders', value: props.stats.total_orders, icon: 'orders', delta: 'Your work' },
    { label: 'Pending orders', value: props.stats.pending_orders, icon: 'pending', delta: 'Active' },
    { label: 'Completed orders', value: props.stats.completed_orders, icon: 'completed', delta: 'Delivered' },
]);

const quickActions = [
    { label: 'Overview', href: '/customer/dashboard', icon: 'dashboard' },
    { label: 'My Orders', href: '/customer/my-orders', icon: 'orders', badge: 'Track' },
    { label: 'My Designs', href: '/customer/my-designs', icon: 'studio' },
    { label: 'Cart', href: '/customer/cart', icon: 'orders' },
    { label: 'Messages / Support', href: '/customer/messages', icon: 'profile' },
    { label: 'Notifications', href: '/customer/notifications', icon: 'settings' },
    { label: 'Profile Settings', href: '/customer/profile-settings', icon: 'profile' },
];
</script>

<template>
    <Head title="My Dashboard" />

    <AuthenticatedLayout>
        <DashboardWorkspace
            title="My print overview"
            eyebrow="Customer dashboard"
            description="Start a print order, open the design studio, track active jobs, and review your recent YOHANANE orders."
            :stats="dashboardStats"
            :orders="recentOrders"
            :quick-actions="quickActions"
            order-title="My recent orders"
            empty-title="No print orders yet"
            :empty-action="{ label: 'Place first order', href: '/order' }"
        />

        <!-- Saved Designs Section -->
        <section class="bg-[#FDFEFA] pb-24">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="mb-8 flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-black text-[#1f6416]">My Saved Designs</h2>
                        <p class="mt-2 text-sm text-slate-500">Pick up where you left off or order a previous design.</p>
                    </div>
                    <Link href="/studio" class="inline-flex h-10 items-center justify-center gap-2 rounded-md bg-[#64b70c] px-4 text-xs font-black uppercase tracking-[0.2em] text-white transition hover:bg-[#1f6416]">
                        New Design
                    </Link>
                </div>

                <div v-if="savedDesigns.length > 0" class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                    <div v-for="design in savedDesigns" :key="design.id" class="overflow-hidden rounded-md border border-slate-200 bg-white shadow-sm transition hover:shadow-md">
                        <div class="aspect-[4/3] bg-slate-50 relative border-b border-slate-100 flex items-center justify-center p-4">
                            <img v-if="design.preview_path" :src="`/storage/${design.preview_path}`" alt="Design Preview" class="max-h-full object-contain drop-shadow-md" />
                            <FileImage v-else class="h-12 w-12 text-slate-300" />
                        </div>
                        <div class="p-4">
                            <h3 class="font-bold text-slate-900 truncate">{{ design.name }}</h3>
                            <p class="text-xs text-slate-500 mt-1">{{ new Date(design.created_at).toLocaleDateString() }}</p>
                            
                            <div class="mt-4 flex gap-2">
                                <Link :href="`/studio?design=${design.id}`" class="flex-1 inline-flex h-9 items-center justify-center gap-1.5 rounded-md border border-slate-200 bg-white text-xs font-bold text-slate-600 hover:bg-slate-50 hover:text-slate-900">
                                    <Edit3 class="h-3.5 w-3.5" /> Edit
                                </Link>
                                <button type="button" class="flex-1 inline-flex h-9 items-center justify-center gap-1.5 rounded-md bg-[#64b70c]/10 text-xs font-bold text-[#1f6416] hover:bg-[#64b70c] hover:text-white transition">
                                    <ShoppingBag class="h-3.5 w-3.5" /> Order
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div v-else class="rounded-md border border-dashed border-slate-300 bg-[#F8FAFC] p-12 text-center">
                    <FileImage class="mx-auto h-12 w-12 text-slate-300 mb-4" />
                    <p class="text-lg font-black text-[#1f6416]">No saved designs yet</p>
                    <p class="mt-2 text-sm text-slate-500">Create your first custom design in the studio to see it here.</p>
                </div>
            </div>
        </section>
    </AuthenticatedLayout>
</template>

