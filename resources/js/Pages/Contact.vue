<script setup>
import { Head } from '@inertiajs/vue3'
import { Link } from '@inertiajs/vue3'
import SiteHeader from '@/Components/SiteHeader.vue'
import { MapPin, Mail, Phone, ArrowRight } from 'lucide-vue-next'
</script>

<template>
  <Head title="Contact - YOHANANE Printing" />

  <div class="min-h-screen bg-[#FDFEFA] pb-24 text-slate-900 md:pb-0">
    <SiteHeader />

    <section class="bg-white pt-28 py-24 md:pt-32">
      <div class="max-w-6xl mx-auto px-6 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-[0.9fr_1.1fr] items-center">
          <div>
            <p class="text-sm uppercase tracking-[0.35em] text-[#64b70c] mb-4">Get in touch</p>
            <h1 class="text-5xl md:text-6xl font-black text-[#1f6416] mb-8">We’re ready to help with your next print project.</h1>
            <p class="text-lg text-slate-500 leading-relaxed mb-10">Whether you need a custom order, a portfolio consultation, or a fast quote, our team is here to guide you.</p>
            <Link href="/register" class="inline-flex items-center gap-3 rounded-full bg-[#64b70c] px-8 py-4 text-white font-black uppercase tracking-[0.35em] shadow-lg shadow-[#64b70c]/30 hover:bg-[#1f6416] transition-all">Create account <ArrowRight class="w-4 h-4" /></Link>
          </div>
          <div class="rounded-[3rem] bg-[#F8FAFC] p-10 border border-slate-100 shadow-xl shadow-slate-200">
            <div class="space-y-8">
              <div class="flex items-center gap-4">
                <div class="rounded-3xl bg-[#64b70c]/10 p-4 text-[#64b70c]"><MapPin class="w-6 h-6" /></div>
                <div>
                  <p class="text-sm uppercase tracking-[0.35em] text-slate-400">Visit us</p>
                  <p class="text-lg font-black text-[#1f6416]">123 Print Street, Lagos, Nigeria</p>
                </div>
              </div>
              <div class="flex items-center gap-4">
                <div class="rounded-3xl bg-[#64b70c]/10 p-4 text-[#64b70c]"><Mail class="w-6 h-6" /></div>
                <div>
                  <p class="text-sm uppercase tracking-[0.35em] text-slate-400">Email</p>
                  <p class="text-lg font-black text-[#1f6416]">hello@yohanane-printing.com</p>
                </div>
              </div>
              <div class="flex items-center gap-4">
                <div class="rounded-3xl bg-[#64b70c]/10 p-4 text-[#64b70c]"><Phone class="w-6 h-6" /></div>
                <div>
                  <p class="text-sm uppercase tracking-[0.35em] text-slate-400">Phone</p>
                  <p class="text-lg font-black text-[#1f6416]">+1 (555) 123-4567</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="bg-[#F8FAFC] py-24">
      <div class="max-w-6xl mx-auto px-6 lg:px-8">
        <div class="rounded-[3rem] bg-white p-10 shadow-xl shadow-slate-200 border border-slate-100">
          <div class="grid gap-10 lg:grid-cols-2">
            <div>
              <p class="text-sm uppercase tracking-[0.35em] text-[#64b70c] mb-4">Send us details</p>
              <h2 class="text-4xl font-black text-[#1f6416] mb-6">Tell us about your project and we’ll respond fast.</h2>
              <p class="text-slate-500 leading-relaxed">Use the contact form to share your vision, timeline, and budget. We’ll help you choose the best printing solution.</p>
            </div>
            <div class="grid gap-4">
              <input type="text" placeholder="Your name" class="w-full rounded-3xl border border-slate-200 bg-[#F8FAFC] px-6 py-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#64b70c]/40" />
              <input type="email" placeholder="Your email" class="w-full rounded-3xl border border-slate-200 bg-[#F8FAFC] px-6 py-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#64b70c]/40" />
              <textarea rows="5" placeholder="Tell us about your print order" class="w-full rounded-3xl border border-slate-200 bg-[#F8FAFC] px-6 py-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#64b70c]/40"></textarea>
              <button class="inline-flex items-center justify-center gap-3 rounded-full bg-[#64b70c] px-8 py-4 text-white font-black uppercase tracking-[0.35em] shadow-lg shadow-[#64b70c]/30 hover:bg-[#1f6416] transition-all">Send message <ArrowRight class="w-4 h-4" /></button>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>
