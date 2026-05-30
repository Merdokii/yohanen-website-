<script setup>
import { Head } from '@inertiajs/vue3'
import { Link } from '@inertiajs/vue3'
import SiteHeader from '@/Components/SiteHeader.vue'
import { PackageSearch, CheckCircle2, Truck, MapPin, ArrowRight } from 'lucide-vue-next'
</script>

<template>
  <Head title="Tracking - YOHANANE Printing" />

  <div class="min-h-screen bg-[#FDFEFA] pb-24 text-slate-900 md:pb-0">
    <SiteHeader />

    <section class="bg-white pt-28 py-24 md:pt-32">
      <div class="max-w-6xl mx-auto px-6 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-[0.9fr_1.1fr] items-center">
          <div>
            <p class="text-sm uppercase tracking-[0.35em] text-[#64b70c] mb-4">Order tracking</p>
            <h1 class="text-5xl md:text-6xl font-black text-[#1f6416] mb-8">Know exactly where every print order stands.</h1>
            <p class="text-lg text-slate-500 leading-relaxed mb-10">Your account gives you instant visibility into proof approval, production, shipping, and delivery for every request.</p>
            <Link href="/dashboard" class="inline-flex items-center gap-3 rounded-full bg-[#64b70c] px-8 py-4 text-white font-black uppercase tracking-[0.35em] shadow-lg shadow-[#64b70c]/30 hover:bg-[#1f6416] transition-all">View Dashboard <PackageSearch class="w-4 h-4" /></Link>
          </div>
          <div class="rounded-[3rem] bg-[#F8FAFC] p-10 border border-slate-100 shadow-xl shadow-slate-200">
            <div class="flex items-center gap-4 mb-8">
              <div class="rounded-3xl bg-[#64b70c]/10 p-4 text-[#64b70c]"><PackageSearch class="w-6 h-6" /></div>
              <div>
                <p class="text-xs uppercase tracking-[0.35em] text-slate-400">Live status</p>
                <h2 class="text-2xl font-black text-[#1f6416]">Keep every order visible</h2>
              </div>
            </div>
            <div class="space-y-6">
              <div class="rounded-3xl bg-white p-6 border border-slate-200">
                <p class="text-xs uppercase tracking-[0.35em] text-slate-400 mb-2">Order ID</p>
                <p class="text-lg font-black text-[#1f6416]">#YP-32984</p>
              </div>
              <div class="rounded-3xl bg-white p-6 border border-slate-200">
                <p class="text-xs uppercase tracking-[0.35em] text-slate-400 mb-2">Current phase</p>
                <p class="text-lg font-black text-[#1f6416]">Proof Ready</p>
              </div>
              <div class="rounded-3xl bg-white p-6 border border-slate-200">
                <p class="text-xs uppercase tracking-[0.35em] text-slate-400 mb-2">Estimated delivery</p>
                <p class="text-lg font-black text-[#1f6416]">Tomorrow, 10:00 AM</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="bg-[#F8FAFC] py-24">
      <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-16">
          <p class="text-sm uppercase tracking-[0.35em] text-[#64b70c] mb-4">How tracking works</p>
          <h2 class="text-4xl md:text-5xl font-black text-[#1f6416]">A transparent process from order placement to delivery.</h2>
        </div>
        <div class="grid gap-6 md:grid-cols-3">
          <div class="rounded-[2.5rem] bg-white p-10 border border-slate-100 shadow-sm">
            <div class="flex items-center justify-center w-14 h-14 rounded-3xl bg-[#64b70c]/10 text-[#64b70c] mb-6"><Truck class="w-6 h-6" /></div>
            <p class="text-lg font-black text-[#1f6416] mb-3">Production</p>
            <p class="text-slate-500 leading-relaxed">Track your design through printing, finishing, and quality checks.</p>
          </div>
          <div class="rounded-[2.5rem] bg-white p-10 border border-slate-100 shadow-sm">
            <div class="flex items-center justify-center w-14 h-14 rounded-3xl bg-[#64b70c]/10 text-[#64b70c] mb-6"><MapPin class="w-6 h-6" /></div>
            <p class="text-lg font-black text-[#1f6416] mb-3">Delivery</p>
            <p class="text-slate-500 leading-relaxed">Get real-time location updates and delivery milestones for every shipment.</p>
          </div>
          <div class="rounded-[2.5rem] bg-white p-10 border border-slate-100 shadow-sm">
            <div class="flex items-center justify-center w-14 h-14 rounded-3xl bg-[#64b70c]/10 text-[#64b70c] mb-6"><CheckCircle2 class="w-6 h-6" /></div>
            <p class="text-lg font-black text-[#1f6416] mb-3">Confirmation</p>
            <p class="text-slate-500 leading-relaxed">Confirm receipt, leave notes, and reorder your favorite products instantly.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="bg-white py-24">
      <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
          <div>
            <p class="text-sm uppercase tracking-[0.35em] text-[#64b70c] mb-4">Need help?</p>
            <h2 class="text-4xl font-black text-[#1f6416]">Contact our fulfillment team anytime.</h2>
          </div>
          <Link href="/contact" class="inline-flex items-center gap-3 rounded-full bg-[#64b70c] px-8 py-4 text-white font-black uppercase tracking-[0.35em] shadow-lg shadow-[#64b70c]/30 hover:bg-[#1f6416] transition-all">Go to contact <ArrowRight class="w-4 h-4" /></Link>
        </div>
      </div>
    </section>
  </div>
</template>
