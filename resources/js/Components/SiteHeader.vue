<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { Home, Palette, ShoppingBag, Building2, User, LogIn, ShoppingCart } from 'lucide-vue-next';

const page = usePage();

const navItems = [
  { href: '/', label: 'Home' },
  { href: '/products', label: 'Products' },
  { href: '/design-online', label: 'Design' },
  { href: '/for-printers', label: 'Printers' },
  { href: '/how-it-works', label: 'How It Works' },
  { href: '/portfolio', label: 'Portfolio' },
  { href: '/about', label: 'About' },
  { href: '/contact', label: 'Contact' },
];

const currentPath = computed(() => {
  if (page.props.url) return page.props.url;
  if (typeof window === 'undefined') return '/';
  return window.location.pathname;
});

const authQuery = computed(() => ({ redirect: currentPath.value }));

const isActive = (path) => {
  if (path === '/') return currentPath.value === '/';
  return currentPath.value.startsWith(path);
};
</script>

<template>
    <!-- 🔥 DESKTOP NAVBAR -->
    <nav class="hidden md:block fixed top-4 left-0 right-0 z-50">
        <div class="mx-auto max-w-7xl px-6">
            <div class="flex items-center justify-between rounded-2xl border border-white/20 bg-white/70 px-6 py-3 shadow-xl backdrop-blur-xl">

                <!-- LOGO -->
                <Link href="/" class="flex items-center gap-3 group">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-[#64b70c] to-[#1f6416] shadow-lg">
                        <ApplicationLogo class="h-8 w-8 object-contain text-white" />
                    </div>
                    <div class="leading-tight">
                        <p class="text-sm font-extrabold tracking-widest text-[#1f6416] group-hover:text-[#64b70c] transition">
                            YOHANANE
                        </p>
                        <p class="text-[10px] font-bold tracking-[0.4em] text-slate-500">
                            PRINTING
                        </p>
                    </div>
                </Link>

                <!-- NAV LINKS -->
                <div class="flex items-center gap-6 text-sm font-semibold">
                    <Link href="/" :class="isActive('/') ? 'text-[#64b70c]' : 'text-slate-700 hover:text-[#64b70c]'">Home</Link>
                    <Link href="/products" :class="isActive('/products') ? 'text-[#64b70c]' : 'text-slate-700 hover:text-[#64b70c]'">Products</Link>
                    <Link href="/for-printers" :class="isActive('/for-printers') ? 'text-[#64b70c]' : 'text-slate-700 hover:text-[#64b70c]'">For Printers</Link>
                    <Link href="/portfolio" :class="isActive('/portfolio') ? 'text-[#64b70c]' : 'text-slate-700 hover:text-[#64b70c]'">Portfolio</Link>
                    <Link href="/about" :class="isActive('/about') ? 'text-[#64b70c]' : 'text-slate-700 hover:text-[#64b70c]'">About</Link>
                    <Link href="/contact" :class="isActive('/contact') ? 'text-[#64b70c]' : 'text-slate-700 hover:text-[#64b70c]'">Contact</Link>
                </div>

                <!-- RIGHT ACTIONS -->
                <div class="flex items-center gap-3">

                    <!-- PRIMARY CTA -->
                    <Link href="/design-online"
                        class="hidden lg:flex items-center gap-2 rounded-full bg-gradient-to-r from-[#64b70c] to-[#1f6416] px-5 py-2 text-xs font-bold text-white shadow-lg hover:scale-105 transition">
                        <Palette class="h-4 w-4" />
                        Design Now
                    </Link>

                    <!-- AUTH -->
                    <template v-if="page.props.auth.user">
                        <Link href="/cart"
                            class="relative rounded-full border border-slate-200 p-2 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition">
                            <ShoppingCart class="h-4 w-4" />
                            <span v-if="page.props.cartCount > 0" class="absolute -top-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-rose-500 text-[9px] font-bold text-white shadow-sm ring-2 ring-white">
                                {{ page.props.cartCount > 99 ? '99+' : page.props.cartCount }}
                            </span>
                        </Link>
                        <Link href="/dashboard"
                            class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition">
                            Dashboard
                        </Link>
                        <form method="POST" action="/logout" class="inline">
                            <button type="submit" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition">
                                Logout
                            </button>
                        </form>
                    </template>

                    <template v-else>
                        <Link :href="route('login', authQuery)"
                            class="text-sm font-semibold text-slate-600 hover:text-[#64b70c] transition">
                            Login
                        </Link>

                        <Link :href="route('register', authQuery)"
                            class="rounded-full bg-[#1f6416] px-4 py-2 text-sm font-bold text-white shadow hover:bg-[#145010] transition">
                            Get Started
                        </Link>
                    </template>
                </div>

            </div>
        </div>
    </nav>

    <!-- 📱 MOBILE NAVBAR -->
    <nav class="md:hidden fixed bottom-4 left-0 right-0 z-50 px-4">
        <div class="flex items-center justify-between rounded-2xl bg-white/90 px-4 py-3 shadow-2xl backdrop-blur-xl">

            <Link href="/" class="flex flex-col items-center text-slate-500 hover:text-[#64b70c]">
                <Home class="h-5 w-5" />
                <span class="text-[10px] font-bold">Home</span>
            </Link>

            <Link href="/products" class="flex flex-col items-center text-slate-500 hover:text-[#64b70c]">
                <ShoppingBag class="h-5 w-5" />
                <span class="text-[10px] font-bold">Products</span>
            </Link>

            <!-- 🔥 CENTER ACTION -->
            <Link href="/design-online" class="relative -mt-8 flex flex-col items-center">
                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-[#64b70c] to-[#1f6416] text-white shadow-2xl">
                    <Palette class="h-6 w-6" />
                </div>
                <span class="text-[10px] font-bold text-[#64b70c] mt-1">Design</span>
            </Link>

            <Link href="/for-printers" class="flex flex-col items-center text-slate-500 hover:text-[#64b70c]">
                <Building2 class="h-5 w-5" />
                <span class="text-[10px] font-bold">Printers</span>
            </Link>

            <template v-if="page.props.auth.user">
                <Link href="/cart" class="relative flex flex-col items-center text-slate-500 hover:text-[#64b70c]">
                    <div class="relative">
                        <ShoppingCart class="h-5 w-5" />
                        <span v-if="page.props.cartCount > 0" class="absolute -top-1.5 -right-2 flex h-4 w-4 items-center justify-center rounded-full bg-rose-500 text-[9px] font-bold text-white shadow-sm ring-2 ring-white">
                            {{ page.props.cartCount > 99 ? '99+' : page.props.cartCount }}
                        </span>
                    </div>
                    <span class="text-[10px] font-bold">Cart</span>
                </Link>
            </template>

            <template v-else>
                <Link :href="route('login', authQuery)" class="flex flex-col items-center text-slate-500 hover:text-[#64b70c]">
                    <LogIn class="h-5 w-5" />
                    <span class="text-[10px] font-bold">Login</span>
                </Link>
            </template>

        </div>
    </nav>
</template>