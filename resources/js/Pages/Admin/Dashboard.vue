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
    { label: 'Total users', value: props.stats.total_users, icon: 'users', delta: 'Team' },
    { label: 'Total orders', value: props.stats.total_orders, icon: 'orders', delta: 'All time' },
    { label: 'Pending orders', value: props.stats.pending_orders, icon: 'pending', delta: 'Needs review' },
    { label: 'Total revenue', value: `$${props.stats.total_revenue}`, icon: 'revenue', delta: 'Completed' },
]);

const quickActions = [
    { label: 'Analytics', href: '/admin/dashboard', icon: 'dashboard' },
    { label: 'Product Management', href: '/admin/product-management', icon: 'orders' },
    { label: 'Orders Management', href: '/admin/orders-management', icon: 'tracking' },
    { label: 'Customers', href: '/admin/customers-management', icon: 'users' },
    { label: 'Printing Companies', href: '/admin/printing-companies-management', icon: 'production' },
    { label: 'Delivery System', href: '/admin/delivery-system', icon: 'tracking', badge: 'Map' },
    { label: 'Design Management', href: '/admin/design-management', icon: 'studio' },
    { label: 'Content Management', href: '/admin/content-management', icon: 'settings' },
    { label: 'Homepage Settings', href: '/admin/homepage-settings', icon: 'settings' },
    { label: 'Notifications', href: '/admin/notifications-system', icon: 'settings' },
    { label: 'Settings', href: '/admin/settings', icon: 'settings' },
];
</script>

<template>
    <Head title="Admin Dashboard" />

    <AuthenticatedLayout>
        <DashboardWorkspace
            title="Admin product overview"
            eyebrow="Admin dashboard"
            description="Monitor users, revenue, order approvals, and recent production activity from one branded workspace."
            :stats="dashboardStats"
            :orders="recentOrders"
            :quick-actions="quickActions"
            order-title="Recent customer orders"
        />
    </AuthenticatedLayout>
</template>
