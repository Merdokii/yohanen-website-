<script setup>
import { Head } from '@inertiajs/vue3'
import { Link } from '@inertiajs/vue3'
import SiteHeader from '@/Components/SiteHeader.vue'
import { Star, Layout, ArrowRight, CheckCircle2 } from 'lucide-vue-next'
</script>

<template>
  <Head title="Portfolio - YOHANANE Printing" />

  <div class="min-h-screen bg-[#FDFEFA] pb-24 text-slate-900 md:pb-0">
    <SiteHeader />

    <section class="bg-white pt-28 py-24 md:pt-32">
      <div class="max-w-6xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-16">
          <p class="text-sm uppercase tracking-[0.35em] text-[#64b70c] mb-4">Portfolio</p>
          <h1 class="text-5xl md:text-6xl font-black text-[#1f6416]">Exceptional print projects for modern brands.</h1>
          <p class="max-w-3xl mx-auto text-slate-500 leading-relaxed mt-6">A curated selection of banners, merch, packaging, and custom campaigns produced with premium materials and precise execution.</p>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
          <div class="rounded-[3rem] overflow-hidden shadow-xl shadow-slate-200 border border-slate-100 bg-slate-50">
            <img src="https://images.unsplash.com/photo-1545239351-1141bd82e8a6?auto=format&fit=crop&q=80&w=1000" alt="Banner print" class="h-72 w-full object-cover" />
            <div class="p-8">
              <span class="text-xs uppercase tracking-[0.35em] text-[#64b70c]">Large-format</span>
              <h2 class="mt-4 text-2xl font-black text-[#1f6416]">Event banner campaign</h2>
              <p class="mt-4 text-slate-500 leading-relaxed">Bold, scalable signage that grabs attention at any venue.</p>
            </div>
          </div>
          <div class="rounded-[3rem] overflow-hidden shadow-xl shadow-slate-200 border border-slate-100 bg-slate-50">
            <img src="https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&q=80&w=1000" alt="Mug printing" class="h-72 w-full object-cover" />
            <div class="p-8">
              <span class="text-xs uppercase tracking-[0.35em] text-[#64b70c]">Merchandise</span>
              <h2 class="mt-4 text-2xl font-black text-[#1f6416]">Branded mugs & cups</h2>
              <p class="mt-4 text-slate-500 leading-relaxed">Premium custom drinkware for giveaways and corporate gifting.</p>
            </div>
          </div>
          <div class="rounded-[3rem] overflow-hidden shadow-xl shadow-slate-200 border border-slate-100 bg-slate-50">
            <img src="https://images.unsplash.com/photo-1536305030012-26d2a125b5e7?auto=format&fit=crop&q=80&w=1000" alt="Apparel printing" class="h-72 w-full object-cover" />
            <div class="p-8">
              <span class="text-xs uppercase tracking-[0.35em] text-[#64b70c]">Apparel</span>
              <h2 class="mt-4 text-2xl font-black text-[#1f6416]">Custom t-shirt drops</h2>
              <p class="mt-4 text-slate-500 leading-relaxed">High-fidelity prints for teams, events, and retail collections.</p>
            </div>
          </div>
        </div>

        <div class="mt-20 text-center">
          <Link href="/contact" class="inline-flex items-center gap-3 rounded-full bg-[#64b70c] px-10 py-4 text-white font-black uppercase tracking-[0.35em] shadow-lg shadow-[#64b70c]/30 hover:bg-[#1f6416] transition-all">Request a portfolio review <ArrowRight class="w-4 h-4" /></Link>
        </div>
      </div>
    </section>

    <section class="bg-[#F8FAFC] py-24">
      <div class="max-w-6xl mx-auto px-6 lg:px-8">
        <div class="grid gap-6 md:grid-cols-3">
          <div class="rounded-[2.5rem] bg-white p-10 border border-slate-100 shadow-sm">
            <div class="flex items-center gap-3 mb-6"><Star class="w-6 h-6 text-[#64b70c]" /><p class="text-sm uppercase tracking-[0.35em] text-[#64b70c]">Results</p></div>
            <h3 class="text-2xl font-black text-[#1f6416] mb-4">Trusted work</h3>
            <p class="text-slate-500 leading-relaxed">Over 1,000 custom print projects delivered for businesses and events.</p>
          </div>
          <div class="rounded-[2.5rem] bg-white p-10 border border-slate-100 shadow-sm">
            <div class="flex items-center gap-3 mb-6"><Layout class="w-6 h-6 text-[#64b70c]" /><p class="text-sm uppercase tracking-[0.35em] text-[#64b70c]">Quality</p></div>
            <h3 class="text-2xl font-black text-[#1f6416] mb-4">Premium finishes</h3>
            <p class="text-slate-500 leading-relaxed">We deliver crisp colors, durable substrates, and polished packaging.</p>
          </div>
          <div class="rounded-[2.5rem] bg-white p-10 border border-slate-100 shadow-sm">
            <div class="flex items-center gap-3 mb-6"><CheckCircle2 class="w-6 h-6 text-[#64b70c]" /><p class="text-sm uppercase tracking-[0.35em] text-[#64b70c]">Support</p></div>
            <h3 class="text-2xl font-black text-[#1f6416] mb-4">Full service</h3>
            <p class="text-slate-500 leading-relaxed">From design proof to shipping, our team supports every step of your order.</p>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>
