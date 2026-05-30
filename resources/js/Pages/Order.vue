<script setup>
import { Head } from '@inertiajs/vue3'
import { Link } from '@inertiajs/vue3'
import SiteHeader from '@/Components/SiteHeader.vue'
import { ShoppingBag, ArrowRight, FileText, CreditCard, CheckCircle2 } from 'lucide-vue-next'
</script>

<template>
  <Head title="Order - YOHANANE Printing" />

  <div class="min-h-screen bg-[#FDFEFA] pb-24 text-slate-900 md:pb-0">
    <SiteHeader />

    <section class="bg-white pt-28 py-24 md:pt-32">
      <div class="max-w-6xl mx-auto px-6 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-[1fr_0.9fr] items-center">
          <div>
            <p class="text-sm uppercase tracking-[0.35em] text-[#64b70c] mb-4">Order flow</p>
            <h1 class="text-5xl md:text-6xl font-black text-[#1f6416] mb-8">Place custom print orders with confidence.</h1>
            <p class="text-lg text-slate-500 leading-relaxed mb-10">Select from banners, mugs, apparel, and more. Upload your artwork, choose materials, and submit the order directly through your account.</p>
            <div class="flex flex-wrap gap-4">
              <Link :href="$page.props.auth.user ? '/dashboard' : route('login', { redirect: '/order' })" class="inline-flex items-center gap-3 rounded-full bg-[#64b70c] px-8 py-4 text-white font-black uppercase tracking-[0.35em] shadow-lg shadow-[#64b70c]/30 hover:bg-[#1f6416] transition-all">{{ $page.props.auth.user ? 'View dashboard' : 'Log in to order' }} <ArrowRight class="w-4 h-4" /></Link>
              <Link href="/studio" class="inline-flex items-center gap-3 rounded-full border border-[#1f6416] px-8 py-4 text-[#1f6416] font-black uppercase tracking-[0.35em] hover:bg-slate-100 transition-all">Open studio</Link>
            </div>
          </div>

          <div class="rounded-[3rem] bg-[#F8FAFC] p-10 border border-slate-100 shadow-xl shadow-slate-200">
            <div class="flex items-center gap-4 mb-8">
              <div class="rounded-3xl bg-[#64b70c]/10 p-4 text-[#64b70c]"><ShoppingBag class="w-6 h-6" /></div>
              <div>
                <p class="text-xs uppercase tracking-[0.35em] text-slate-400">Quick start</p>
                <h2 class="text-2xl font-black text-[#1f6416]">Easy order builder</h2>
              </div>
            </div>
            <div class="space-y-6">
              <div class="rounded-3xl bg-white p-6 border border-slate-200">
                <p class="text-sm uppercase tracking-[0.35em] text-slate-400 mb-2">Choose your product</p>
                <p class="text-lg font-black text-[#1f6416]">Banners, apparel, mugs, stickers</p>
              </div>
              <div class="rounded-3xl bg-white p-6 border border-slate-200">
                <p class="text-sm uppercase tracking-[0.35em] text-slate-400 mb-2">Upload your design</p>
                <p class="text-lg font-black text-[#1f6416]">SVG, PNG, PDF and vector assets accepted</p>
              </div>
              <div class="rounded-3xl bg-white p-6 border border-slate-200">
                <p class="text-sm uppercase tracking-[0.35em] text-slate-400 mb-2">Get instant proofing</p>
                <p class="text-lg font-black text-[#1f6416]">Review your mockup before submitting the order</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="bg-[#F8FAFC] py-24">
      <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-3">
          <div class="rounded-[2.5rem] bg-white p-10 border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between mb-6">
              <span class="text-xs uppercase tracking-[0.35em] text-[#64b70c]">Service</span>
              <CreditCard class="w-6 h-6 text-[#64b70c]" />
            </div>
            <h3 class="text-2xl font-black text-[#1f6416] mb-4">Fast quotes</h3>
            <p class="text-slate-500 leading-relaxed">Get transparent pricing for every product type before you submit.</p>
          </div>
          <div class="rounded-[2.5rem] bg-white p-10 border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between mb-6">
              <span class="text-xs uppercase tracking-[0.35em] text-[#64b70c]">Assets</span>
              <FileText class="w-6 h-6 text-[#64b70c]" />
            </div>
            <h3 class="text-2xl font-black text-[#1f6416] mb-4">File-ready uploads</h3>
            <p class="text-slate-500 leading-relaxed">Upload print-ready files directly or use our studio to prepare them.</p>
          </div>
          <div class="rounded-[2.5rem] bg-white p-10 border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between mb-6">
              <span class="text-xs uppercase tracking-[0.35em] text-[#64b70c]">Support</span>
              <CheckCircle2 class="w-6 h-6 text-[#64b70c]" />
            </div>
            <h3 class="text-2xl font-black text-[#1f6416] mb-4">Order assurances</h3>
            <p class="text-slate-500 leading-relaxed">Track approvals, revisions, and fulfillment from one dashboard.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="bg-white py-24">
      <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex flex-col items-center text-center gap-6 mb-12">
          <p class="text-sm uppercase tracking-[0.35em] text-[#64b70c]">Start your order</p>
          <h2 class="text-4xl md:text-5xl font-black text-[#1f6416]">Complete your custom print order in minutes.</h2>
          <p class="max-w-2xl text-slate-500 leading-relaxed">Register, choose your product, upload your design, and submit. Our team handles everything from proofing to delivery.</p>
        </div>
        <div class="grid gap-6 md:grid-cols-3">
          <div class="rounded-[2.5rem] bg-[#F8FAFC] p-10 border border-slate-100 shadow-sm">
            <p class="font-black text-[#1f6416] text-2xl mb-4">1. Choose product</p>
            <p class="text-slate-500 leading-relaxed">Select banners, t-shirts, mugs, stickers, or packaging.</p>
          </div>
          <div class="rounded-[2.5rem] bg-[#F8FAFC] p-10 border border-slate-100 shadow-sm">
            <p class="font-black text-[#1f6416] text-2xl mb-4">2. Upload files</p>
            <p class="text-slate-500 leading-relaxed">Submit logos, artwork, or text details with every order.</p>
          </div>
          <div class="rounded-[2.5rem] bg-[#F8FAFC] p-10 border border-slate-100 shadow-sm">
            <p class="font-black text-[#1f6416] text-2xl mb-4">3. Approve proof</p>
            <p class="text-slate-500 leading-relaxed">Review your proof and approve production with one click.</p>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>
