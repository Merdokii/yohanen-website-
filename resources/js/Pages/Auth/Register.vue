<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowRight, LockKeyhole, Mail, User } from 'lucide-vue-next';

const form = useForm({
    name: '',
    email: '',
    account_type: 'customer',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Create account" />

        <div class="mb-8">
            <p class="text-xs font-black uppercase tracking-[0.35em] text-[#64b70c]">Create account</p>
            <h1 class="mt-3 text-3xl font-black text-[#1f6416]">Start your YOHANANE print portal.</h1>
            <p class="mt-3 text-sm leading-6 text-slate-500">Your account opens order design, checkout, payment proof uploads, and live tracking.</p>
        </div>

        <form class="space-y-5" @submit.prevent="submit">
            <div>
                <label for="name" class="text-sm font-bold text-slate-700">Full name</label>
                <div class="relative mt-2">
                    <User class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                    <input
                        id="name"
                        v-model="form.name"
                        type="text"
                        required
                        autofocus
                        autocomplete="name"
                        class="block h-12 w-full rounded-md border-slate-200 pl-12 text-slate-900 shadow-sm transition focus:border-[#64b70c] focus:ring-[#64b70c]"
                        placeholder="Your name"
                    />
                </div>
                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div>
                <label for="email" class="text-sm font-bold text-slate-700">Email address</label>
                <div class="relative mt-2">
                    <Mail class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                    <input
                        id="email"
                        v-model="form.email"
                        type="email"
                        required
                        autocomplete="username"
                        class="block h-12 w-full rounded-md border-slate-200 pl-12 text-slate-900 shadow-sm transition focus:border-[#64b70c] focus:ring-[#64b70c]"
                        placeholder="you@example.com"
                    />
                </div>
                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div>
                <label for="account_type" class="text-sm font-bold text-slate-700">Account type</label>
                <select
                    id="account_type"
                    v-model="form.account_type"
                    class="mt-2 block h-12 w-full rounded-md border-slate-200 text-slate-900 shadow-sm transition focus:border-[#64b70c] focus:ring-[#64b70c]"
                >
                    <option value="customer">Customer</option>
                    <option value="printing_company">Printing Company</option>
                </select>
                <InputError class="mt-2" :message="form.errors.account_type" />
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
                        autocomplete="new-password"
                        class="block h-12 w-full rounded-md border-slate-200 pl-12 text-slate-900 shadow-sm transition focus:border-[#64b70c] focus:ring-[#64b70c]"
                        placeholder="Create a password"
                    />
                </div>
                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div>
                <label for="password_confirmation" class="text-sm font-bold text-slate-700">Confirm password</label>
                <div class="relative mt-2">
                    <LockKeyhole class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                    <input
                        id="password_confirmation"
                        v-model="form.password_confirmation"
                        type="password"
                        required
                        autocomplete="new-password"
                        class="block h-12 w-full rounded-md border-slate-200 pl-12 text-slate-900 shadow-sm transition focus:border-[#64b70c] focus:ring-[#64b70c]"
                        placeholder="Repeat your password"
                    />
                </div>
                <InputError class="mt-2" :message="form.errors.password_confirmation" />
            </div>

            <button
                type="submit"
                class="inline-flex h-12 w-full items-center justify-center gap-2 rounded-md bg-[#64b70c] px-5 text-sm font-black uppercase tracking-[0.25em] text-white shadow-lg shadow-[#64b70c]/25 transition hover:bg-[#1f6416] disabled:cursor-not-allowed disabled:opacity-60"
                :disabled="form.processing"
            >
                Create account
                <ArrowRight class="h-4 w-4" />
            </button>
        </form>

        <p class="mt-8 text-center text-sm text-slate-500">
            Already registered?
            <Link :href="route('login')" class="font-black text-[#1f6416] transition hover:text-[#64b70c]">
                Log in
            </Link>
        </p>
    </GuestLayout>
</template>
