<script setup>
import { computed, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import {
    BarChart3,
    CheckCircle2,
    Clock3,
    FileText,
    LayoutDashboard,
    PackageCheck,
    PackageSearch,
    Printer,
    Search,
    Settings,
    ShoppingBag,
    Sparkles,
    TrendingUp,
    UserRound,
    UsersRound,
} from 'lucide-vue-next';

const props = defineProps({
    title: {
        type: String,
        required: true,
    },
    eyebrow: {
        type: String,
        default: 'Workspace',
    },
    description: {
        type: String,
        default: '',
    },
    stats: {
        type: Array,
        default: () => [],
    },
    orders: {
        type: Array,
        default: () => [],
    },
    quickActions: {
        type: Array,
        default: () => [],
    },
    orderTitle: {
        type: String,
        default: 'Recent orders',
    },
    emptyTitle: {
        type: String,
        default: 'No orders yet',
    },
    emptyAction: {
        type: Object,
        default: null,
    },
});

const query = ref('');
const statusFilter = ref('all');

const iconMap = {
    orders: ShoppingBag,
    pending: Clock3,
    completed: CheckCircle2,
    revenue: TrendingUp,
    users: UsersRound,
    assigned: FileText,
    production: Printer,
    profile: UserRound,
    tracking: PackageSearch,
    studio: Sparkles,
    dashboard: LayoutDashboard,
    settings: Settings,
};

const statuses = computed(() => {
    const values = props.orders.map((order) => order.status).filter(Boolean);
    return ['all', ...new Set(values)];
});

const filteredOrders = computed(() => {
    const search = query.value.trim().toLowerCase();

    return props.orders.filter((order) => {
        const fields = [
            order.order_number,
            order.status,
            order.created_at,
            order.total,
            order.user?.name,
            order.assigned_clerk?.name,
        ].filter(Boolean).join(' ').toLowerCase();

        const matchesSearch = !search || fields.includes(search);
        const matchesStatus = statusFilter.value === 'all' || order.status === statusFilter.value;

        return matchesSearch && matchesStatus;
    });
});

const primaryStat = computed(() => props.stats[0] ?? null);
const secondaryStat = computed(() => props.stats[1] ?? null);
const completedCount = computed(() => props.orders.filter((order) => order.status === 'completed').length);
const pendingCount = computed(() => props.orders.filter((order) => ['draft', 'pending_payment', 'payment_pending_approval'].includes(order.status)).length);

const formatStatus = (status) => (status ?? 'unknown').replaceAll('_', ' ');

const statusClasses = (status) => ({
    'bg-slate-100 text-slate-700': status === 'draft',
    'bg-amber-100 text-amber-700': ['pending_payment', 'payment_pending_approval'].includes(status),
    'bg-sky-100 text-sky-700': status === 'approved',
    'bg-emerald-100 text-emerald-700': ['in_progress', 'completed'].includes(status),
    'bg-rose-100 text-rose-700': status === 'cancelled',
});

const displayValue = (value) => value ?? 0;
const getIcon = (name) => iconMap[name] ?? BarChart3;
const displayTotal = (value) => typeof value === 'number' || /^\d+(\.\d+)?$/.test(String(value ?? '')) ? `$${value}` : (value ?? '$0');
</script>

<template>
    <section class="bg-[#FDFEFA] py-10">
        <div class="mx-auto grid max-w-7xl gap-6 px-6 lg:grid-cols-[260px_1fr] lg:px-8">
            <aside class="rounded-md border border-slate-100 bg-white p-4 shadow-xl shadow-slate-200/70">
                <div class="mb-6 flex items-center gap-3 rounded-md bg-[#F8FAFC] p-4">
                    <div class="flex h-11 w-11 items-center justify-center rounded-md bg-[#1f6416] text-white">
                        <LayoutDashboard class="h-5 w-5" />
                    </div>
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-[0.3em] text-[#64b70c]">{{ eyebrow }}</p>
                        <p class="text-sm font-black text-[#1f6416]">YOHANANE</p>
                    </div>
                </div>

                <div class="space-y-2">
                    <Link
                        v-for="action in quickActions"
                        :key="action.label"
                        :href="action.href"
                        class="flex items-center justify-between rounded-md px-4 py-3 text-sm font-bold text-slate-600 transition hover:bg-[#64b70c]/10 hover:text-[#1f6416]"
                    >
                        <span class="flex items-center gap-3">
                            <component :is="getIcon(action.icon)" class="h-4 w-4 text-[#64b70c]" />
                            {{ action.label }}
                        </span>
                        <span v-if="action.badge" class="rounded-full bg-[#64b70c]/15 px-2 py-0.5 text-[10px] font-black text-[#1f6416]">{{ action.badge }}</span>
                    </Link>
                </div>

                <div class="mt-6 rounded-md border border-slate-100 bg-[#FDFEFA] p-4">
                    <p class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400">Order pulse</p>
                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <div class="rounded-md bg-white p-3 text-center">
                            <p class="text-xl font-black text-[#1f6416]">{{ pendingCount }}</p>
                            <p class="text-[10px] font-bold uppercase text-slate-400">Pending</p>
                        </div>
                        <div class="rounded-md bg-white p-3 text-center">
                            <p class="text-xl font-black text-[#1f6416]">{{ completedCount }}</p>
                            <p class="text-[10px] font-bold uppercase text-slate-400">Done</p>
                        </div>
                    </div>
                </div>
            </aside>

            <div class="space-y-6">
                <div class="rounded-md border border-slate-100 bg-white p-6 shadow-xl shadow-slate-200/70 lg:p-8">
                    <div class="grid gap-8 xl:grid-cols-[1.05fr_0.95fr]">
                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.35em] text-[#64b70c]">{{ eyebrow }}</p>
                            <h1 class="mt-3 text-4xl font-black leading-tight text-[#1f6416] md:text-5xl">{{ title }}</h1>
                            <p class="mt-4 max-w-2xl text-base leading-7 text-slate-500">{{ description }}</p>

                            <div class="mt-8 grid gap-4 sm:grid-cols-2">
                                <div
                                    v-for="stat in stats"
                                    :key="stat.label"
                                    class="rounded-md border border-slate-100 bg-[#F8FAFC] p-5"
                                >
                                    <div class="mb-5 flex items-center justify-between">
                                        <div class="flex h-11 w-11 items-center justify-center rounded-md bg-white text-[#64b70c] shadow-sm">
                                            <component :is="getIcon(stat.icon)" class="h-5 w-5" />
                                        </div>
                                        <span v-if="stat.delta" class="rounded-full bg-[#64b70c]/15 px-3 py-1 text-xs font-black text-[#1f6416]">{{ stat.delta }}</span>
                                    </div>
                                    <p class="text-sm font-bold text-slate-500">{{ stat.label }}</p>
                                    <p class="mt-1 text-3xl font-black text-slate-950">{{ displayValue(stat.value) }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-md border border-slate-100 bg-[#FDFEFA] p-5">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-xs font-black uppercase tracking-[0.3em] text-slate-400">Overview</p>
                                    <h2 class="mt-2 text-2xl font-black text-slate-950">Production overview</h2>
                                </div>
                                <div class="flex h-12 w-12 items-center justify-center rounded-md bg-white text-[#64b70c] shadow-sm">
                                    <PackageCheck class="h-5 w-5" />
                                </div>
                            </div>

                            <div class="mt-8 grid grid-cols-2 gap-5">
                                <div>
                                    <p class="text-sm font-bold text-slate-500">{{ primaryStat?.label ?? 'Orders' }}</p>
                                    <p class="mt-2 text-4xl font-black text-slate-950">{{ displayValue(primaryStat?.value) }}</p>
                                </div>
                                <div class="border-l border-slate-200 pl-5">
                                    <p class="text-sm font-bold text-slate-500">{{ secondaryStat?.label ?? 'Active' }}</p>
                                    <p class="mt-2 text-4xl font-black text-slate-400">{{ displayValue(secondaryStat?.value) }}</p>
                                </div>
                            </div>

                            <div class="mt-8 flex h-28 items-end gap-2">
                                <div v-for="height in [42, 58, 38, 72, 88, 64, 96, 52, 78, 68]" :key="height" class="flex-1 rounded-t-md bg-[#64b70c]/20">
                                    <div class="rounded-t-md bg-[#64b70c]" :style="{ height: `${height}%` }"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-md border border-slate-100 bg-white p-6 shadow-xl shadow-slate-200/70 lg:p-8">
                    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.3em] text-[#64b70c]">Activity</p>
                            <h2 class="mt-2 text-2xl font-black text-[#1f6416]">{{ orderTitle }}</h2>
                        </div>

                        <div class="flex flex-col gap-3 sm:flex-row">
                            <label class="relative">
                                <Search class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                                <input v-model="query" type="search" placeholder="Search orders" class="h-11 w-full rounded-md border-slate-200 pl-10 text-sm focus:border-[#64b70c] focus:ring-[#64b70c] sm:w-64" />
                            </label>
                            <select v-model="statusFilter" class="h-11 rounded-md border-slate-200 text-sm capitalize focus:border-[#64b70c] focus:ring-[#64b70c]">
                                <option v-for="status in statuses" :key="status" :value="status">{{ formatStatus(status) }}</option>
                            </select>
                        </div>
                    </div>

                    <div v-if="filteredOrders.length" class="overflow-hidden rounded-md border border-slate-100">
                        <div class="hidden grid-cols-[1.2fr_1fr_0.9fr_0.7fr] gap-4 bg-[#F8FAFC] px-5 py-3 text-xs font-black uppercase tracking-[0.2em] text-slate-400 md:grid">
                            <span>Order</span>
                            <span>Customer</span>
                            <span>Status</span>
                            <span class="text-right">Total</span>
                        </div>

                        <div
                            v-for="order in filteredOrders"
                            :key="order.id"
                            class="grid gap-3 border-t border-slate-100 px-5 py-4 md:grid-cols-[1.2fr_1fr_0.9fr_0.7fr] md:items-center"
                        >
                            <div>
                                <p class="font-black text-slate-950">{{ order.order_number }}</p>
                                <p class="text-sm text-slate-500">{{ order.created_at }}</p>
                            </div>
                            <div>
                                <p class="font-bold text-slate-700">{{ order.user?.name ?? order.assigned_clerk?.name ?? 'Self service' }}</p>
                                <p v-if="order.assigned_clerk" class="text-sm text-slate-500">Assigned to {{ order.assigned_clerk.name }}</p>
                            </div>
                            <div>
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-black capitalize" :class="statusClasses(order.status)">
                                    {{ formatStatus(order.status) }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between gap-3 md:justify-end">
                                <p class="font-black text-slate-950">{{ displayTotal(order.total) }}</p>
                                <Link :href="`/tracking?order=${order.order_number}`" class="text-sm font-black text-[#64b70c] hover:text-[#1f6416]">Track</Link>
                            </div>
                        </div>
                    </div>

                    <div v-else class="rounded-md border border-dashed border-slate-200 bg-[#F8FAFC] p-10 text-center">
                        <p class="text-xl font-black text-[#1f6416]">{{ emptyTitle }}</p>
                        <p class="mt-2 text-slate-500">New activity will appear here as soon as orders are created.</p>
                        <Link v-if="emptyAction" :href="emptyAction.href" class="mt-6 inline-flex h-11 items-center justify-center rounded-full bg-[#64b70c] px-6 text-xs font-black uppercase tracking-[0.25em] text-white transition hover:bg-[#1f6416]">
                            {{ emptyAction.label }}
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
