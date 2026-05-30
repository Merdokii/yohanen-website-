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
    { label: 'Active orders', value: props.stats.active_orders, icon: 'orders', delta: 'Ops' },
    { label: 'Delivery requests', value: props.stats.delivery_requests, icon: 'tracking', delta: 'Logistics' },
    { label: 'Customers', value: props.stats.customers, icon: 'users', delta: 'Accounts' },
    { label: 'Printing companies', value: props.stats.printing_companies, icon: 'production', delta: 'Partners' },
]);

const quickActions = [
    { label: 'Orders', href: '/manager/orders-management', icon: 'orders' },
    { label: 'Delivery System', href: '/manager/delivery-system', icon: 'tracking', badge: 'Map' },
    { label: 'Customers', href: '/manager/customers-management', icon: 'users' },
    { label: 'Notifications', href: '/manager/notifications-system', icon: 'settings' },
    { label: 'Profile', href: '/profile', icon: 'profile' },
];
</script>

<template>
    <Head title="Manager Dashboard" />

    <AuthenticatedLayout>
        <DashboardWorkspace
            title="Manager operations desk"
            eyebrow="Manager dashboard"
            description="Coordinate active orders, customers, printing partners, and delivery activity from one protected workspace."
            :stats="dashboardStats"
            :orders="recentOrders"
            :quick-actions="quickActions"
            order-title="Recent managed orders"
        />
    </AuthenticatedLayout>
</template>
