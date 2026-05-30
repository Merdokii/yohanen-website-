<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowRight, LockKeyhole, Mail } from 'lucide-vue-next';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Log in" />

        <div class="mb-8">
            <p class="text-xs font-black uppercase tracking-[0.35em] text-[#64b70c]">Welcome back</p>
            <h1 class="mt-3 text-3xl font-black text-[#1f6416]">Log in to your print dashboard.</h1>
            <p class="mt-3 text-sm leading-6 text-slate-500">Continue to orders, proofs, payment uploads, and tracking.</p>
        </div>

        <div v-if="status" class="mb-6 rounded-md border border-[#64b70c]/30 bg-[#64b70c]/10 px-4 py-3 text-sm font-semibold text-[#1f6416]">
            {{ status }}
        </div>

        <form class="space-y-5" @submit.prevent="submit">
            <div>
                <label for="email" class="text-sm font-bold text-slate-700">Email address</label>
                <div class="relative mt-2">
                    <Mail class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                    <input
                        id="email"
                        v-model="form.email"
                        type="email"
                        required
                        autofocus
                        autocomplete="username"
                        class="block h-12 w-full rounded-md border-slate-200 pl-12 text-slate-900 shadow-sm transition focus:border-[#64b70c] focus:ring-[#64b70c]"
                        placeholder="you@example.com"
                    />
                </div>
                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div>
                <label for="password" class="text-sm font-bold text-slate-700">Password</label>
                <div class="relative mt-2">
                    <LockKeyhole class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                    <input
                        id="password"
                        v-model="form.password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="block h-12 w-full rounded-md border-slate-200 pl-12 text-slate-900 shadow-sm transition focus:border-[#64b70c] focus:ring-[#64b70c]"
                        placeholder="Enter your password"
                    />
                </div>
                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <label class="flex items-center">
                    <Checkbox name="remember" v-model:checked="form.remember" />
                    <span class="ms-2 text-sm font-medium text-slate-600">Remember me</span>
                </label>

                <Link
                    v-if="canResetPassword"
                    :href="route('password.request')"
                    class="text-sm font-bold text-[#1f6416] transition hover:text-[#64b70c]"
                >
                    Forgot password?
                </Link>
            </div>

            <button
                type="submit"
                class="inline-flex h-12 w-full items-center justify-center gap-2 rounded-md bg-[#64b70c] px-5 text-sm font-black uppercase tracking-[0.25em] text-white shadow-lg shadow-[#64b70c]/25 transition hover:bg-[#1f6416] disabled:cursor-not-allowed disabled:opacity-60"
                :disabled="form.processing"
            >
                Log in
                <ArrowRight class="h-4 w-4" />
            </button>
        </form>

        <p class="mt-8 text-center text-sm text-slate-500">
            New to YOHANANE?
            <Link :href="route('register')" class="font-black text-[#1f6416] transition hover:text-[#64b70c]">
                Create an account
            </Link>
        </p>
    </GuestLayout>
</template>
