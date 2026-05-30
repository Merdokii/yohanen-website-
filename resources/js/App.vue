<script setup>
import { ref, onMounted } from 'vue';
import { Printer, ArrowRight, CheckCircle2 } from 'lucide-vue-next';
import { gsap } from 'gsap';
import Lenis from 'lenis';

const loading = ref(true);

onMounted(() => {
    // 1. Initialize Smooth Scroll (Lenis)
    const lenis = new Lenis();
    function raf(time) {
        lenis.raf(time);
        requestAnimationFrame(raf);
    }
    requestAnimationFrame(raf);

    // 2. Loading timer
    setTimeout(() => {
        loading.value = false;
        
        // 3. Hero Animations
        gsap.from(".hero-text", {
            y: 100,
            opacity: 0,
            duration: 1.2,
            ease: "expo.out",
            stagger: 0.2
        });
    }, 2000);
});
</script>

<template>
    <!-- Custom Loader -->
    <Transition name="fade">
        <div v-if="loading" class="fixed inset-0 z-[100] bg-white flex flex-col items-center justify-center">
            <div class="animate-spin rounded-full h-32 w-32 border-t-4 border-b-4 border-[#003870]"></div>
            <h2 class="mt-8 font-bold text-[#003870] tracking-[0.3em]">YOHANANE INITIALIZING</h2>
        </div>
    </Transition>

    <div class="min-h-screen bg-[#F8FAFC]">
        <nav class="fixed top-0 w-full z-50 p-6 flex justify-between items-center bg-white/70 backdrop-blur-md">
            <div class="flex items-center gap-2">
                <div class="bg-[#003870] p-2 rounded-lg text-white">
                    <Printer />
                </div>
                <span class="text-2xl font-black text-[#003870]">YOHANANE</span>
            </div>
            <div class="flex gap-8 font-semibold text-slate-600">
                <a href="#" class="hover:text-[#84cc16]">Services</a>
                <a href="#" class="hover:text-[#84cc16]">Studio</a>
                <button class="bg-[#003870] text-white px-6 py-2 rounded-xl">Portal</button>
            </div>
        </nav>

        <main class="pt-40 px-8 max-w-7xl mx-auto">
            <div class="flex flex-col lg:flex-row gap-20">
                <div class="flex-1">
                    <h1 class="hero-text text-8xl font-black text-[#003870] leading-none mb-8 tracking-tighter">
                        DIGITAL <br/> <span class="text-[#84cc16]">STRENGTH.</span>
                    </h1>
                    <p class="hero-text text-xl text-slate-500 mb-10 max-w-md">
                        Transforming the printing industry through high-precision automation and Laravel-powered workflows.
                    </p>
                    <div class="hero-text flex gap-4">
                        <button class="bg-[#003870] text-white py-5 px-10 rounded-2xl flex items-center gap-3 text-xl font-bold hover:scale-105 transition-transform">
                            Browse Products <ArrowRight />
                        </button>
                    </div>
                </div>
                
                <div class="flex-1 relative">
                    <div class="rounded-[3rem] overflow-hidden shadow-2xl border-[10px] border-white ring-1 ring-slate-200">
                        <img src="https://images.unsplash.com/photo-1562654501-a0ccc0fc3fb1?auto=format&fit=crop&q=80&w=2000" class="w-full h-full object-cover" />
                    </div>
                    <div class="absolute -bottom-10 -left-10 bg-white p-6 rounded-3xl shadow-xl flex items-center gap-4 border border-slate-100">
                        <div class="bg-[#84cc16] p-3 rounded-2xl text-white shadow-lg shadow-lime-200">
                            <CheckCircle2 size={32} />
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Efficiency</p>
                            <p class="text-2xl font-black text-[#003870] uppercase">+70% INCREASE</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>

<style scoped>
.fade-leave-active { transition: opacity 0.8s ease; }
.fade-leave-to { opacity: 0; }
</style>