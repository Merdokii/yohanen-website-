<script setup>
import SiteHeader from '@/Components/SiteHeader.vue';
</script>

<template>
    <div class="min-h-screen bg-[#FDFEFA] pb-24 text-slate-900 md:pb-0">
        <SiteHeader />

        <header v-if="$slots.header" class="border-b border-slate-100 bg-white pt-28 md:pt-32">
            <div class="mx-auto max-w-7xl px-6 py-6 lg:px-8">
                <slot name="header" />
            </div>
        </header>

        <main :class="$slots.header ? '' : 'pt-24 md:pt-28'">
            <slot />
        </main>
    </div>
</template>
