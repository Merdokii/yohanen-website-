<script setup>
import { computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DashboardWorkspace from '@/Components/DashboardWorkspace.vue';

const props = defineProps({
    stats: Object,
    recentOrders: Array,
});

const dashboardStats = computed(() => [
    { label: 'Total orders', value: props.stats.total_orders, icon: 'orders', delta: 'All time' },
    { label: 'Pending approval', value: props.stats.pending_orders, icon: 'pending', delta: 'Review' },
    { label: 'Completed', value: props.stats.completed_orders, icon: 'completed', delta: 'Fulfilled' },
    { label: 'Monthly revenue', value: `$${props.stats.monthly_revenue}`, icon: 'revenue', delta: 'This month' },
]);

const quickActions = [
    { label: 'Overview', href: '/owner/dashboard', icon: 'dashboard' },
    { label: 'Orders', href: '/owner/orders-management', icon: 'orders' },
    { label: 'Products', href: '/owner/product-management', icon: 'production' },
    { label: 'Delivery', href: '/owner/delivery-system', icon: 'tracking' },
    { label: 'Content', href: '/owner/content-management', icon: 'settings' },
    { label: 'Notifications', href: '/owner/notifications-system', icon: 'settings' },
    { label: 'Profile', href: '/profile', icon: 'profile' },
];
</script>

<template>
    <Head title="Owner Dashboard" />

    <AuthenticatedLayout>
        <DashboardWorkspace
            title="Owner production command"
            eyebrow="Owner dashboard"
            description="Keep order volume, approvals, completed work, and revenue visible without leaving the YOHANANE workspace."
            :stats="dashboardStats"
            :orders="recentOrders"
            :quick-actions="quickActions"
            order-title="Recent production orders"
        />
    </AuthenticatedLayout>
</template>
