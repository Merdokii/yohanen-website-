<script setup>
import { computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DashboardWorkspace from '@/Components/DashboardWorkspace.vue';

const props = defineProps({
    stats: Object,
    deliveryRequests: Array,
});

const dashboardStats = computed(() => [
    { label: 'Total requests', value: props.stats.total_requests, icon: 'tracking', delta: 'All time' },
    { label: 'Active requests', value: props.stats.active_requests, icon: 'pending', delta: 'Live' },
    { label: 'Completed requests', value: props.stats.completed_requests, icon: 'completed', delta: 'Done' },
    { label: 'Bulk orders', value: props.stats.bulk_orders, icon: 'production', delta: 'B2B' },
]);

const requestOrders = computed(() => props.deliveryRequests.map((request) => ({
    id: request.id,
    order_number: request.request_number,
    status: request.status,
    created_at: request.created_at,
    total: 'Delivery',
    user: { name: request.pickup_address },
    assigned_clerk: request.assigned_manager ? { name: request.assigned_manager.name } : null,
})));

const quickActions = [
    { label: 'Create Request', href: '/printing-company/delivery-requests', icon: 'tracking', badge: 'CTA' },
    { label: 'Bulk Orders', href: '/printing-company/bulk-orders', icon: 'production' },
    { label: 'Partner Tools', href: '/printing-company/partner-tools', icon: 'settings' },
    { label: 'Messages', href: '/printing-company/messages', icon: 'profile' },
    { label: 'Company Info', href: '/printing-company/company-info', icon: 'profile' },
];
</script>

<template>
    <Head title="Printing Company Dashboard" />

    <AuthenticatedLayout>
        <DashboardWorkspace
            title="Printing company logistics"
            eyebrow="Printing company dashboard"
            description="Request material delivery, track active requests, manage bulk support, communicate with admins, and maintain company information."
            :stats="dashboardStats"
            :orders="requestOrders"
            :quick-actions="quickActions"
            order-title="Delivery request activity"
            empty-title="No delivery requests yet"
            :empty-action="{ label: 'Create request', href: '/printing-company/delivery-requests' }"
        />
    </AuthenticatedLayout>
</template>
