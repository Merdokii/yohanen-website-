<script setup>
import { computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DashboardWorkspace from '@/Components/DashboardWorkspace.vue';

const props = defineProps({
    stats: Object,
    assignedOrders: Array,
});

const dashboardStats = computed(() => [
    { label: 'Assigned orders', value: props.stats.assigned_orders, icon: 'assigned', delta: 'Queue' },
    { label: 'Pending approval', value: props.stats.pending_approval, icon: 'pending', delta: 'Check' },
    { label: 'In progress', value: props.stats.in_progress, icon: 'production', delta: 'Print floor' },
    { label: 'Completed today', value: props.stats.completed_today, icon: 'completed', delta: 'Today' },
]);

const quickActions = [
    { label: 'Overview', href: '/clerk/dashboard', icon: 'dashboard' },
    { label: 'Assigned Orders', href: '/clerk/orders-management', icon: 'orders', badge: 'Jobs' },
    { label: 'Payment Approval', href: '/clerk/payment-approval', icon: 'pending' },
    { label: 'Messages', href: '/clerk/messages', icon: 'profile' },
    { label: 'Notifications', href: '/clerk/notifications', icon: 'settings' },
    { label: 'Profile', href: '/profile', icon: 'profile' },
];
</script>

<template>
    <Head title="Clerk Dashboard" />

    <AuthenticatedLayout>
        <DashboardWorkspace
            title="Clerk production desk"
            eyebrow="Clerk dashboard"
            description="Review assigned jobs, payment approvals, active production work, and completed tasks in one focused dashboard."
            :stats="dashboardStats"
            :orders="assignedOrders"
            :quick-actions="quickActions"
            order-title="My assigned orders"
            empty-title="No assigned orders right now"
        />
    </AuthenticatedLayout>
</template>
