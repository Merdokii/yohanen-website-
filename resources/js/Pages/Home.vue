<script setup>
import { computed, ref, onMounted } from 'vue'
import { Head, Link } from '@inertiajs/vue3'
import ApplicationLogo from '@/Components/ApplicationLogo.vue'
import SiteHeader from '@/Components/SiteHeader.vue'
import * as LucideIcons from 'lucide-vue-next'
import { 
  ArrowRight, ChevronRight, CheckCircle, Star, 
  Mail, Phone, MapPinIcon, Facebook, Twitter, Instagram, Linkedin 
} from 'lucide-vue-next'
import gsap from 'gsap'
import { ScrollTrigger } from 'gsap/ScrollTrigger'

gsap.registerPlugin(ScrollTrigger)

const props = defineProps({
  canLogin: { type: Boolean, default: true },
  canRegister: { type: Boolean, default: true },
  hero: {
    type: Object,
    default: () => ({
      badge: '✨ Premium Quality Printing Since 2020',
      titleHighlight: 'Transform Ideas',
      titleRest: 'Into Stunning Prints',
      description: 'Professional custom printing for banners, mugs, t-shirts, and packaging. Upload, design, preview, and order — all in one beautiful platform.',
      image: 'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&q=80&w=1200',
      qualityBadge: { title: 'Print Quality', value: '1200 DPI', icon: 'Printer' },
      deliveryBadge: { title: 'Delivery', value: '2-3 Days', icon: 'Truck' }
    })
  },
  stats: {
    type: Array,
    default: () => [
      { value: '50K+', label: 'Orders Completed', icon: 'CheckCircle' },
      { value: '98%', label: 'Client Satisfaction', icon: 'Star' },
      { value: '24h', label: 'Avg. Turnaround', icon: 'Clock' },
      { value: '4.9', label: 'Rating (1.2k reviews)', icon: 'Award' },
    ]
  },
  partnersTitle: {
    type: String,
    default: 'Trusted by famous businesses worldwide'
  },
  partners: {
    type: Array,
    default: () => [
      { name: 'Google', logo: 'https://upload.wikimedia.org/wikipedia/commons/2/2f/Google_2015_logo.svg' },
      { name: 'Amazon', logo: 'https://upload.wikimedia.org/wikipedia/commons/a/a9/Amazon_logo.svg' },
      { name: 'Microsoft', logo: 'https://upload.wikimedia.org/wikipedia/commons/9/96/Microsoft_logo_%282012%29.svg' },
      { name: 'Netflix', logo: 'https://upload.wikimedia.org/wikipedia/commons/0/08/Netflix_2015_logo.svg' },
      { name: 'Spotify', logo: 'https://upload.wikimedia.org/wikipedia/commons/2/26/Spotify_logo_with_text.svg' },
      { name: 'Tesla', logo: 'https://upload.wikimedia.org/wikipedia/commons/b/bd/Tesla_Motors.svg' }
    ]
  },
  services: {
    type: Array,
    default: () => [
      { title: 'Banners & Signage', description: 'Striking large-format prints for events, storefronts, and exhibitions.', icon: 'Printer', slug: 'banner', color: 'from-blue-500 to-cyan-400', bgColor: 'bg-blue-50', features: ['Weather-resistant', 'Up to 10ft wide', 'Fast turnaround'] },
      { title: 'Custom Mugs', description: 'Brandable drinkware with crisp photo-quality printing.', icon: 'ShoppingBag', slug: 'mug', color: 'from-amber-500 to-orange-400', bgColor: 'bg-amber-50', features: ['Dishwasher safe', '11oz & 15oz', 'Full-color print'] },
      { title: 'T-Shirts', description: 'Premium apparel prints for teams, merch, and retail drops.', icon: 'Layout', slug: 'tshirt', color: 'from-emerald-500 to-teal-400', bgColor: 'bg-emerald-50', features: ['Organic cotton', 'Sizes XS-XXL', 'DTG printing'] },
      { title: 'Branded Packaging', description: 'Custom boxes, labels, and sleeves that elevate your product.', icon: 'PackageSearch', slug: 'package', color: 'from-purple-500 to-pink-400', bgColor: 'bg-purple-50', features: ['Eco-friendly', 'Custom shapes', 'Bulk pricing'] },
    ]
  },
  benefits: {
    type: Array,
    default: () => [
      { icon: 'Zap', title: 'Lightning Fast', description: '48-hour turnaround on most orders' },
      { icon: 'Shield', title: 'Quality Guaranteed', description: '100% satisfaction or we reprint' },
      { icon: 'CreditCard', title: 'Secure Payments', description: 'PCI compliant payment processing' },
      { icon: 'Headphones', title: '24/7 Support', description: 'Dedicated customer service team' },
      { icon: 'RefreshCw', title: 'Easy Reordering', description: 'Save templates for future orders' },
      { icon: 'Globe', title: 'Worldwide Shipping', description: 'Delivery to over 100 countries' },
    ]
  },
  features: {
    type: Object,
    default: () => ({
      title: 'Everything You Need for Perfect Prints',
      description: 'Our platform combines professional printing technology with an intuitive design experience, making it easy to bring your ideas to life.',
      list: [
        { icon: 'Layers', title: 'Online Design Studio', description: 'Preview your designs in real-time before placing an order. Upload logos, add text, and customize colors.', color: 'emerald' },
        { icon: 'Shield', title: 'Quality Guaranteed', description: 'Professional-grade materials and state-of-the-art printing technology for vibrant, long-lasting results.', color: 'cyan' },
        { icon: 'TrendingUp', title: 'Bulk Ordering & Discounts', description: 'Save more as you order more. Perfect for events, merchandise, and corporate gifting.', color: 'emerald' }
      ],
      images: [
        'https://images.unsplash.com/photo-1545239351-1141bd82e8a6?auto=format&fit=crop&q=80&w=800',
        'https://images.unsplash.com/photo-1536305030012-26d2a125b5e7?auto=format&fit=crop&q=80&w=800',
        'https://images.unsplash.com/photo-1506459225024-1428097a7e18?auto=format&fit=crop&q=80&w=800',
        'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&q=80&w=800'
      ],
      ratingBadge: { rating: 4.9, text: 'Rated 4.9 by 1,200+ customers' }
    })
  },
  processSteps: {
    type: Array,
    default: () => [
      { step: '01', title: 'Upload Design', description: 'Share your artwork or use our templates', icon: 'Layers' },
      { step: '02', title: 'Preview & Approve', description: 'See your design on the product in real-time', icon: 'Eye' },
      { step: '03', title: 'Production', description: 'We print with premium materials', icon: 'Printer' },
      { step: '04', title: 'Delivery', description: 'Track your order until it arrives', icon: 'Truck' },
    ]
  },
  testimonials: {
    type: Array,
    default: () => [
      { name: 'Sarah Johnson', role: 'Creative Director, BrandCo', content: 'The quality and speed of YOHANANE is unmatched. Our banners arrived in 48 hours and looked incredible.', rating: 5, image: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330' },
      { name: 'Michael Chen', role: 'Founder, MugLife', content: 'They made our custom mug campaign a massive success. The team is responsive and the prints are flawless.', rating: 5, image: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d' },
      { name: 'Emily Rodriguez', role: 'Marketing Lead, EventPro', content: 'From design to delivery, everything was seamless. The online studio saved us hours of back-and-forth.', rating: 5, image: 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80' },
      { name: 'David Kim', role: 'Product Manager, TechStart', content: 'Best printing service we\'ve used. The attention to detail and customer support is outstanding.', rating: 5, image: 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e' },
      { name: 'Lisa Thompson', role: 'Event Coordinator', content: 'Saved us so much time with their online studio. The final products exceeded our expectations.', rating: 5, image: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb' },
      { name: 'Marcus Williams', role: 'Brand Owner', content: 'Consistently high quality and fast turnaround. My go-to printing partner for all merch.', rating: 5, image: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e' },
    ]
  },
  portfolio: {
    type: Array,
    default: () => [
      { title: 'Event Banners', subtitle: 'Trade shows & Exhibitions', image: 'https://images.unsplash.com/photo-1545239351-1141bd82e8a6?auto=format&fit=crop&q=80&w=800' },
      { title: 'Custom Mugs', subtitle: 'Branded Drinkware', image: 'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&q=80&w=800' },
      { title: 'T-Shirts', subtitle: 'Apparel & Merchandise', image: 'https://images.unsplash.com/photo-1536305030012-26d2a125b5e7?auto=format&fit=crop&q=80&w=800' },
      { title: 'Brand Packaging', subtitle: 'Custom Boxes & Labels', image: 'https://images.unsplash.com/photo-1506459225024-1428097a7e18?auto=format&fit=crop&q=80&w=800' }
    ]
  },
  blogPosts: {
    type: Array,
    default: () => [
      { title: '10 Tips for Perfect Print Design', excerpt: 'Learn the essential design principles for professional-looking prints.', image: 'https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&q=80&w=600', date: 'Dec 15, 2024' },
      { title: 'Eco-Friendly Printing Options', excerpt: 'Discover our sustainable printing materials and practices.', image: 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&q=80&w=600', date: 'Dec 10, 2024' },
      { title: 'How to Choose the Right Paper', excerpt: 'A comprehensive guide to selecting paper for your print project.', image: 'https://images.unsplash.com/photo-1586339949916-3e9457bef6d3?auto=format&fit=crop&q=80&w=600', date: 'Dec 5, 2024' }
    ]
  },
  faqs: {
    type: Array,
    default: () => [
      { q: 'What file formats do you accept?', a: 'We accept AI, EPS, PDF, PSD, PNG, JPG, and SVG files. For best results, please use vector files at 300 DPI.' },
      { q: 'What is your minimum order quantity?', a: 'Most products have no minimum order quantity. Some specialized items may require minimum orders - contact us for details.' },
      { q: 'How long does shipping take?', a: 'Standard shipping takes 3-5 business days. Express shipping available in 1-2 business days.' },
      { q: 'Do you offer design services?', a: 'Yes! Our team can help you create or modify designs. Additional fees may apply for custom design work.' },
      { q: 'What is your return policy?', a: 'We offer free reprints for any quality issues. Contact us within 14 days of delivery for resolution.' },
    ]
  },
  newsletter: {
    type: Object,
    default: () => ({
      title: 'Stay Updated',
      description: 'Subscribe to get special offers, design tips, and industry news',
      placeholder: 'Enter your email',
      buttonText: 'Subscribe'
    })
  },
  cta: {
    type: Object,
    default: () => ({
      badge: 'Ready to Get Started?',
      title: 'Launch Your Next Print Project Today',
      description: 'Join thousands of satisfied customers who trust us for their printing needs',
      primaryButton: 'Start Your Order',
      secondaryButton: 'Contact Sales'
    })
  },
  footer: {
    type: Object,
    default: () => ({
      companyName: 'YOHANANE',
      tagline: 'PRINTING PLATFORM',
      description: 'The modern portal for premium print orders.',
      copyright: '© 2024 YOHANANE Printing. All rights reserved. | Designed with 💚 for perfect prints',
      quickLinks: [
        { label: 'Home', url: '/' },
        { label: 'Order Now', url: '/order' },
        { label: 'Design Studio', url: '/studio' },
        { label: 'Portfolio', url: '/portfolio' },
        { label: 'Blog', url: '/blog' }
      ],
      supportLinks: [
        { label: 'FAQ', url: '/faq' },
        { label: 'Track Order', url: '/tracking' },
        { label: 'Contact Us', url: '/contact' },
        { label: 'Returns Policy', url: '/returns' },
        { label: 'Privacy Policy', url: '/privacy' }
      ],
      contact: {
        email: 'hello@yohanane.com',
        phone: '+1 (555) 123-4567',
        address: '123 Print Street, NY'
      },
      socials: [
        { icon: 'Facebook', url: '#' },
        { icon: 'Twitter', url: '#' },
        { icon: 'Instagram', url: '#' },
        { icon: 'Linkedin', url: '#' }
      ]
    })
  }
})

const loading = ref(true)
const authQuery = computed(() => ({ redirect: '/' }))

const defaultImageUrls = {
  hero: 'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&q=80&w=1200',
  partner: 'https://via.placeholder.com/220x80?text=Logo',
  feature: 'https://images.unsplash.com/photo-1545239351-1141bd82e8a6?auto=format&fit=crop&q=80&w=800',
  testimonial: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&q=80&w=200',
  portfolio: 'https://images.unsplash.com/photo-1536305030012-26d2a125b5e7?auto=format&fit=crop&q=80&w=800',
  blog: 'https://images.unsplash.com/photo-1586339949916-3e9457bef6d3?auto=format&fit=crop&q=80&w=600',
};

// FIX: Access hero through props.hero
const heroImage = computed(() => props.hero.image || defaultImageUrls.hero)
const partnerLogosSafe = computed(() => props.partners.map((partner) => ({
  ...partner,
  logo: partner.logo || defaultImageUrls.partner,
})))
const featureImages = computed(() => {
  const raw = Array.isArray(props.features.images) ? props.features.images : []
  return [
    raw[0] || defaultImageUrls.feature,
    raw[1] || defaultImageUrls.feature,
    raw[2] || defaultImageUrls.feature,
    raw[3] || defaultImageUrls.feature,
  ]
})
const testimonialsSafe = computed(() => props.testimonials.map((item) => ({
  ...item,
  image: item.image || defaultImageUrls.testimonial,
})))
const portfolioSafe = computed(() => props.portfolio.map((item) => ({
  ...item,
  image: item.image || defaultImageUrls.portfolio,
})))
const blogPostsSafe = computed(() => props.blogPosts.map((item) => ({
  ...item,
  image: item.image || defaultImageUrls.blog,
})))

const getIcon = (iconName) => {
  return LucideIcons[iconName] || LucideIcons.HelpCircle
}

onMounted(() => {
  setTimeout(() => {
    loading.value = false
    
    const tl = gsap.timeline()
    
    tl.from('.hero-badge', { y: 30, opacity: 0, duration: 0.6, ease: 'power3.out' })
      .from('.hero-title', { y: 30, opacity: 0, duration: 0.6, ease: 'power3.out' }, '-=0.3')
      .from('.hero-description', { y: 30, opacity: 0, duration: 0.6, ease: 'power3.out' }, '-=0.3')
      .from('.hero-buttons', { y: 30, opacity: 0, duration: 0.6, ease: 'power3.out' }, '-=0.3')
      .from('.hero-stats', { y: 30, opacity: 0, duration: 0.6, ease: 'power3.out' }, '-=0.3')
      .from('.hero-image', { scale: 0.9, opacity: 0, duration: 0.8, ease: 'power3.out' }, '-=0.6')

    gsap.from('.partners-logo', { scrollTrigger: { trigger: '#partners', start: 'top 85%' }, y: 40, opacity: 0, duration: 0.7, stagger: 0.12 })
    gsap.from('.service-card', { scrollTrigger: { trigger: '#services', start: 'top 80%' }, y: 50, opacity: 0, duration: 0.6, stagger: 0.1 })
    gsap.from('.benefit-card', { scrollTrigger: { trigger: '#benefits', start: 'top 80%' }, y: 50, opacity: 0, duration: 0.6, stagger: 0.1 })
    gsap.from('.feature-card', { scrollTrigger: { trigger: '#features', start: 'top 80%' }, y: 50, opacity: 0, duration: 0.6, stagger: 0.1 })
    gsap.from('.process-step', { scrollTrigger: { trigger: '#process', start: 'top 80%' }, y: 50, opacity: 0, duration: 0.6, stagger: 0.1 })
    gsap.from('.testimonial-card', { scrollTrigger: { trigger: '#testimonials', start: 'top 80%' }, y: 50, opacity: 0, duration: 0.6, stagger: 0.1 })
    gsap.from('.portfolio-card', { scrollTrigger: { trigger: '#portfolio', start: 'top 80%' }, y: 50, opacity: 0, duration: 0.6, stagger: 0.1 })
    gsap.from('.blog-card', { scrollTrigger: { trigger: '#blog', start: 'top 80%' }, y: 50, opacity: 0, duration: 0.6, stagger: 0.1 })
    gsap.from('.faq-item', { scrollTrigger: { trigger: '#faq', start: 'top 80%' }, y: 30, opacity: 0, duration: 0.5, stagger: 0.1 })
    gsap.from('.newsletter-panel', { scrollTrigger: { trigger: '.newsletter-panel', start: 'top 90%' }, y: 40, opacity: 0, duration: 0.7 })
    gsap.from('.cta-section', { scrollTrigger: { trigger: '.cta-section', start: 'top 90%' }, y: 40, opacity: 0, duration: 0.7 })
  }, 600)
})
</script>

<!-- The rest of your template remains the same -->

<template>
  <Head title="YOHANANE - Premium Custom Printing Platform" />

  <!-- A unified beautiful background gradient replacing blocky section colors -->
  <div class="min-h-screen bg-gradient-to-br from-emerald-50/40 via-white to-cyan-50/40 selection:bg-emerald-500 selection:text-white pb-0">
    <!-- Loading Screen -->
    <Transition name="fade">
      <div v-if="loading" class="fixed inset-0 z-[999] bg-white flex flex-col items-center justify-center">
        <div class="relative w-32 h-32">
          <div class="absolute inset-0 border-4 border-emerald-500/20 border-t-emerald-500 rounded-full animate-spin"></div>
          <div class="absolute inset-0 flex items-center justify-center">
            <ApplicationLogo class="h-14 w-14 object-contain" />
          </div>
        </div>
        <p class="mt-6 text-sm font-medium text-gray-500 tracking-wide">Loading experience...</p>
      </div>
    </Transition>

    <SiteHeader />

    <!-- Ambient glowing blobs for the entire page flow -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
      <div class="absolute top-0 right-0 w-96 h-96 bg-emerald-300 rounded-full mix-blend-multiply filter blur-[100px] opacity-20 animate-blob"></div>
      <div class="absolute top-1/4 left-0 w-96 h-96 bg-cyan-300 rounded-full mix-blend-multiply filter blur-[100px] opacity-20 animate-blob animation-delay-2000"></div>
      <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-emerald-200 rounded-full mix-blend-multiply filter blur-[100px] opacity-20 animate-blob animation-delay-4000"></div>
    </div>

    <!-- Main Content Container with reduced gap flow (space-y-16) -->
    <div class="relative z-10 flex flex-col space-y-16 sm:space-y-24 pb-16 sm:pb-24">
      
      <!-- Hero Section -->
      <section class="min-h-screen flex items-center pt-24 pb-4">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
            <div class="space-y-6 md:space-y-8">
              <div class="hero-badge inline-flex items-center gap-3 rounded-full bg-emerald-500/10 backdrop-blur-sm px-4 py-2 sm:px-5 sm:py-2.5 text-xs sm:text-sm font-semibold text-emerald-700 border border-emerald-500/20 w-fit">
                <span class="relative flex h-2 w-2 sm:h-2.5 sm:w-2.5">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-500 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 sm:h-2.5 sm:w-2.5 bg-emerald-500"></span>
                </span>
                <span>{{ hero.badge }}</span>
              </div>
              
              <h1 class="hero-title text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold tracking-tight">
                <span class="bg-gradient-to-r from-emerald-600 to-cyan-600 bg-clip-text text-transparent">
                  {{ hero.titleHighlight }}
                </span>
                <br />
                <span class="text-gray-900">{{ hero.titleRest }}</span>
              </h1>
              
              <p class="hero-description text-base sm:text-lg md:text-xl text-gray-600 max-w-xl leading-relaxed">
                {{ hero.description }}
              </p>
              
              <div class="hero-buttons flex flex-col sm:flex-row gap-3 sm:gap-4">
                <Link 
                  :href="$page.props.auth?.user ? '/order' : route('register', authQuery)" 
                  class="group inline-flex items-center justify-center gap-3 rounded-xl sm:rounded-2xl bg-gradient-to-r from-emerald-600 to-cyan-600 px-6 sm:px-8 py-3 sm:py-4 text-white font-semibold shadow-lg shadow-emerald-500/30 hover:shadow-xl hover:shadow-emerald-500/40 transition-all duration-300 hover:scale-105 text-sm sm:text-base"
                >
                  Start Your Order
                  <ArrowRight class="w-4 h-4 sm:w-5 sm:h-5 group-hover:translate-x-1 transition-transform" />
                </Link>
                <Link 
                  href="#portfolio" 
                  class="inline-flex items-center justify-center gap-3 rounded-xl sm:rounded-2xl border-2 border-gray-300 px-6 sm:px-8 py-3 sm:py-4 text-gray-700 font-semibold hover:border-emerald-500 hover:bg-emerald-50/50 transition-all duration-300 text-sm sm:text-base"
                >
                  View Portfolio
                  <ChevronRight class="w-4 h-4 sm:w-5 sm:h-5" />
                </Link>
              </div>
              
              <div class="hero-stats grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-6 pt-6 sm:pt-8">
                <div v-for="stat in stats" :key="stat.label" class="text-center sm:text-left">
                  <div class="flex items-center justify-center sm:justify-start gap-1 sm:gap-2 mb-1">
                    <component :is="getIcon(stat.icon)" class="w-4 h-4 sm:w-5 sm:h-5 text-emerald-500" />
                    <p class="text-xl sm:text-2xl font-bold text-gray-900">{{ stat.value }}</p>
                  </div>
                  <p class="text-xs sm:text-sm text-gray-500">{{ stat.label }}</p>
                </div>
              </div>
            </div>
            
            <div class="hero-image relative mt-8 lg:mt-0">
              <div class="relative rounded-2xl sm:rounded-[2.5rem] overflow-hidden shadow-2xl">
                <img 
                  :src="heroImage" 
                  alt="Premium printing showcase" 
                  class="w-full h-auto object-cover transform hover:scale-105 transition-transform duration-700"
                />
                <div class="absolute -bottom-3 sm:-bottom-6 -left-3 sm:-left-6 bg-white/90 rounded-xl sm:rounded-2xl p-3 sm:p-4 shadow-xl backdrop-blur-md">
                  <div class="flex items-center gap-2 sm:gap-3">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 bg-emerald-100 rounded-lg sm:rounded-xl flex items-center justify-center">
                      <component :is="getIcon(hero.qualityBadge.icon)" class="w-4 h-4 sm:w-5 sm:h-5 text-emerald-600" />
                    </div>
                    <div>
                      <p class="text-[10px] sm:text-xs text-gray-500">{{ hero.qualityBadge.title }}</p>
                      <p class="text-xs sm:text-sm font-semibold text-gray-900">{{ hero.qualityBadge.value }}</p>
                    </div>
                  </div>
                </div>
                <div class="absolute -top-3 sm:-top-6 -right-3 sm:-right-6 bg-white/90 rounded-xl sm:rounded-2xl p-3 sm:p-4 shadow-xl backdrop-blur-md">
                  <div class="flex items-center gap-2 sm:gap-3">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 bg-cyan-100 rounded-lg sm:rounded-xl flex items-center justify-center">
                      <component :is="getIcon(hero.deliveryBadge.icon)" class="w-4 h-4 sm:w-5 sm:h-5 text-cyan-600" />
                    </div>
                    <div>
                      <p class="text-[10px] sm:text-xs text-gray-500">{{ hero.deliveryBadge.title }}</p>
                      <p class="text-xs sm:text-sm font-semibold text-gray-900">{{ hero.deliveryBadge.value }}</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Partners Section -->
      <section id="partners" class="opacity-80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <p class="text-center text-sm font-semibold uppercase tracking-wider text-gray-400 mb-8">{{ partnersTitle }}</p>
          <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-8 items-center">
            <div v-for="partner in partnerLogosSafe" :key="partner.name" class="flex justify-center">
              <img :src="partner.logo" :alt="partner.name" class="partners-logo h-8 md:h-10 object-contain grayscale hover:grayscale-0 transition-all duration-300 opacity-60 hover:opacity-100" />
            </div>
          </div>
        </div>
      </section>

      <!-- Services Section -->
      <section id="services">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="text-center mb-12 sm:mb-16">
            <p class="text-sm font-semibold uppercase tracking-wider text-emerald-600 mb-4">What We Offer</p>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-900 mb-4">
              Premium Printing Solutions
            </h2>
            <p class="text-base sm:text-xl text-gray-600 max-w-2xl mx-auto">
              Choose from our wide range of products, all printed with exceptional quality and care
            </p>
          </div>
          
          <div class="grid gap-6 sm:gap-8 md:grid-cols-2 lg:grid-cols-4">
            <div 
              v-for="card in services" 
              :key="card.title" 
              class="service-card group relative bg-white/70 backdrop-blur-sm rounded-2xl sm:rounded-3xl p-6 sm:p-8 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-white/50"
            >
              <div class="absolute inset-0 bg-gradient-to-br opacity-0 group-hover:opacity-5 rounded-2xl sm:rounded-3xl transition-opacity duration-500" :class="card.color"></div>
              
              <div class="relative">
                <div class="w-12 h-12 sm:w-16 sm:h-16 rounded-xl sm:rounded-2xl flex items-center justify-center mb-4 sm:mb-6 transition-all duration-300 group-hover:scale-110" :class="card.bgColor">
                  <component :is="getIcon(card.icon)" class="w-6 h-6 sm:w-8 sm:h-8 text-emerald-600" />
                </div>
                <h3 class="text-xl sm:text-2xl font-bold text-gray-900 mb-2 sm:mb-3">{{ card.title }}</h3>
                <p class="text-sm sm:text-base text-gray-600 leading-relaxed mb-4">{{ card.description }}</p>
                
                <div class="space-y-1.5 sm:space-y-2 mb-4 sm:mb-6">
                  <div v-for="feature in card.features" :key="feature" class="flex items-center gap-2 text-xs sm:text-sm text-gray-500">
                    <CheckCircle class="w-3 h-3 sm:w-4 sm:h-4 text-emerald-500" />
                    <span>{{ feature }}</span>
                  </div>
                </div>
                
                <Link 
                  :href="`/studio?product=${card.slug}`" 
                  class="inline-flex items-center gap-2 text-emerald-600 font-semibold text-sm sm:text-base group-hover:gap-3 transition-all"
                >
                  Start Designing
                  <ArrowRight class="w-3 h-3 sm:w-4 sm:h-4 group-hover:translate-x-1 transition-transform" />
                </Link>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Benefits Section -->
      <section id="benefits">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="text-center mb-12 sm:mb-16">
            <p class="text-sm font-semibold uppercase tracking-wider text-emerald-600 mb-4">Why Choose Us</p>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-900 mb-4">
              The YOHANANE Advantage
            </h2>
            <p class="text-base sm:text-xl text-gray-600 max-w-2xl mx-auto">
              We provide everything you need for perfect prints, every time
            </p>
          </div>
          
          <div class="grid gap-6 sm:gap-8 md:grid-cols-2 lg:grid-cols-3">
            <div v-for="benefit in benefits" :key="benefit.title" class="benefit-card text-center p-6 sm:p-8 rounded-2xl bg-white/60 backdrop-blur-md border border-white/50 shadow-sm hover:shadow-xl transition-all duration-300">
              <div class="w-14 h-14 sm:w-16 sm:h-16 bg-emerald-100 rounded-2xl flex items-center justify-center mx-auto mb-4 sm:mb-6">
                <component :is="getIcon(benefit.icon)" class="w-7 h-7 sm:w-8 sm:h-8 text-emerald-600" />
              </div>
              <h3 class="text-xl sm:text-2xl font-bold text-gray-900 mb-2 sm:mb-3">{{ benefit.title }}</h3>
              <p class="text-sm sm:text-base text-gray-600">{{ benefit.description }}</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Features Section -->
      <section id="features">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
            <div>
              <p class="text-sm font-semibold uppercase tracking-wider text-emerald-600 mb-4">Powerful Features</p>
              <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                {{ features.title }}
              </h2>
              <p class="text-base sm:text-lg text-gray-600 leading-relaxed mb-8">
                {{ features.description }}
              </p>
              
              <div class="space-y-6">
                <div v-for="feature in features.list" :key="feature.title" class="feature-card flex gap-4">
                  <div class="flex-shrink-0 w-12 h-12 rounded-xl flex items-center justify-center" :class="`bg-${feature.color}-100`">
                    <component :is="getIcon(feature.icon)" class="w-6 h-6" :class="`text-${feature.color}-600`" />
                  </div>
                  <div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2">{{ feature.title }}</h3>
                    <p class="text-sm sm:text-base text-gray-600">{{ feature.description }}</p>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="relative">
              <div class="grid grid-cols-2 gap-4">
                <img :src="featureImages[0]" alt="Printing process" class="rounded-2xl sm:rounded-3xl shadow-lg w-full h-48 sm:h-64 object-cover" />
                <img :src="featureImages[1]" alt="Custom products" class="rounded-2xl sm:rounded-3xl shadow-lg w-full h-48 sm:h-64 object-cover mt-4 sm:mt-8" />
                <img :src="featureImages[2]" alt="Packaging" class="rounded-2xl sm:rounded-3xl shadow-lg w-full h-48 sm:h-64 object-cover -mt-4 sm:-mt-8" />
                <img :src="featureImages[3]" alt="Finished products" class="rounded-2xl sm:rounded-3xl shadow-lg w-full h-48 sm:h-64 object-cover" />
              </div>
              <div class="absolute -bottom-4 sm:-bottom-6 left-1/2 transform -translate-x-1/2 bg-white/90 rounded-xl sm:rounded-2xl px-4 sm:px-6 py-2 sm:py-3 shadow-xl backdrop-blur-md whitespace-nowrap">
                <div class="flex items-center gap-2 sm:gap-3">
                  <Star class="w-4 h-4 sm:w-5 sm:h-5 text-yellow-400 fill-yellow-400" />
                  <span class="text-xs sm:text-sm font-semibold text-gray-900">{{ features.ratingBadge.text }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Process Section -->
      <section id="process">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="text-center mb-12 sm:mb-16">
            <p class="text-sm font-semibold uppercase tracking-wider text-emerald-600 mb-4">Simple Process</p>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-900 mb-4">
              From Design to Delivery in 4 Steps
            </h2>
            <p class="text-base sm:text-xl text-gray-600 max-w-2xl mx-auto">
              Our streamlined process ensures your prints are perfect and delivered on time
            </p>
          </div>
          
          <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">
            <div v-for="step in processSteps" :key="step.step" class="process-step relative bg-white/70 backdrop-blur-sm border border-white/50 rounded-2xl sm:rounded-3xl p-6 sm:p-8 hover:shadow-xl transition-all duration-300">
              <div class="absolute top-4 sm:top-6 right-4 sm:right-6 text-4xl sm:text-6xl font-bold text-gray-200/50">
                {{ step.step }}
              </div>
              <div class="relative">
                <div class="w-12 h-12 sm:w-16 sm:h-16 bg-emerald-100 rounded-xl sm:rounded-2xl flex items-center justify-center mb-4 sm:mb-6">
                  <component :is="getIcon(step.icon)" class="w-6 h-6 sm:w-8 sm:h-8 text-emerald-600" />
                </div>
                <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2 sm:mb-3">{{ step.title }}</h3>
                <p class="text-sm sm:text-base text-gray-600">{{ step.description }}</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Testimonials Section -->
      <section id="testimonials">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="text-center mb-12 sm:mb-16">
            <p class="text-sm font-semibold uppercase tracking-wider text-emerald-600 mb-4">Testimonials</p>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-900 mb-4">
              What Our Clients Say
            </h2>
            <p class="text-base sm:text-xl text-gray-600 max-w-2xl mx-auto">
              Trusted by businesses and creators worldwide
            </p>
          </div>
          
          <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            <div v-for="testimonial in testimonials" :key="testimonial.name" class="testimonial-card bg-white/70 backdrop-blur-sm rounded-2xl sm:rounded-3xl p-6 sm:p-8 shadow-sm border border-white/50 hover:shadow-xl transition-all duration-300">
              <div class="flex items-center gap-1 mb-4">
                <Star v-for="i in testimonial.rating" :key="i" class="w-4 h-4 sm:w-5 sm:h-5 text-yellow-400 fill-yellow-400" />
              </div>
              <p class="text-gray-700 leading-relaxed mb-6 text-sm sm:text-base">"{{ testimonial.content }}"</p>
              <div class="flex items-center gap-4">
                <img :src="`${testimonial.image}?auto=format&fit=crop&q=80&w=100&h=100`" :alt="testimonial.name" class="w-10 h-10 sm:w-12 sm:h-12 rounded-full object-cover shadow-md" />
                <div>
                  <p class="font-semibold text-gray-900 text-sm sm:text-base">{{ testimonial.name }}</p>
                  <p class="text-xs sm:text-sm text-gray-500">{{ testimonial.role }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Portfolio Section -->
      <section id="portfolio">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="text-center mb-12 sm:mb-16">
            <p class="text-sm font-semibold uppercase tracking-wider text-emerald-600 mb-4">Portfolio</p>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-900 mb-4">
              Recent Print Projects
            </h2>
            <p class="text-base sm:text-xl text-gray-600 max-w-2xl mx-auto">
              See examples of our high-quality work across various products
            </p>
          </div>
          
          <div class="grid gap-4 sm:gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <div v-for="item in portfolioSafe" :key="item.title" class="portfolio-card group relative overflow-hidden rounded-2xl sm:rounded-3xl shadow-lg border border-white/50">
              <img :src="item.image" :alt="item.title" class="w-full h-64 sm:h-80 object-cover transition-transform duration-500 group-hover:scale-110" />
              <div class="absolute inset-0 bg-gradient-to-t from-gray-900/80 via-gray-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                <div>
                  <h3 class="text-white font-bold text-lg sm:text-xl">{{ item.title }}</h3>
                  <p class="text-gray-200 text-xs sm:text-sm">{{ item.subtitle }}</p>
                </div>
              </div>
            </div>
          </div>
          
          <div class="mt-10 sm:mt-12 text-center">
            <Link href="/portfolio" class="inline-flex items-center gap-3 rounded-xl sm:rounded-2xl bg-gradient-to-r from-emerald-600 to-cyan-600 px-8 sm:px-10 py-3 sm:py-4 text-white font-semibold shadow-lg shadow-emerald-500/30 hover:shadow-xl hover:shadow-emerald-500/40 transition-all duration-300 hover:scale-105 text-sm sm:text-base">
              View Full Gallery
              <ArrowRight class="w-4 h-4 sm:w-5 sm:h-5" />
            </Link>
          </div>
        </div>
      </section>

      <!-- Blog Section -->
      <section id="blog">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="text-center mb-12 sm:mb-16">
            <p class="text-sm font-semibold uppercase tracking-wider text-emerald-600 mb-4">Latest Insights</p>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-900 mb-4">
              Printing Tips & Inspiration
            </h2>
            <p class="text-base sm:text-xl text-gray-600 max-w-2xl mx-auto">
              Expert advice to help you create amazing prints
            </p>
          </div>
          
          <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            <div v-for="post in blogPostsSafe" :key="post.title" class="blog-card bg-white/80 backdrop-blur-sm rounded-2xl sm:rounded-3xl overflow-hidden shadow-md border border-white/50 hover:shadow-xl transition-all duration-300">
              <img :src="post.image" :alt="post.title" class="w-full h-48 sm:h-56 object-cover" />
              <div class="p-6">
                <p class="text-xs sm:text-sm text-emerald-600 font-medium mb-2">{{ post.date }}</p>
                <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2">{{ post.title }}</h3>
                <p class="text-sm sm:text-base text-gray-600 mb-4">{{ post.excerpt }}</p>
                <Link href="/blog" class="inline-flex items-center gap-2 text-emerald-600 font-semibold text-sm group">
                  Read More
                  <ArrowRight class="w-4 h-4 group-hover:translate-x-1 transition-transform" />
                </Link>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- FAQ Section -->
      <section id="faq">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="text-center mb-12 sm:mb-16">
            <p class="text-sm font-semibold uppercase tracking-wider text-emerald-600 mb-4">FAQ</p>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-900 mb-4">
              Frequently Asked Questions
            </h2>
            <p class="text-base sm:text-xl text-gray-600">
              Everything you need to know about our printing service
            </p>
          </div>
          
          <div class="space-y-4">
            <div v-for="(faq, index) in faqs" :key="index" class="faq-item bg-white/70 backdrop-blur-md border border-white/50 rounded-2xl p-6 hover:shadow-md transition-all duration-300">
              <h3 class="text-base sm:text-lg font-bold text-gray-900 mb-2">{{ faq.q }}</h3>
              <p class="text-sm sm:text-base text-gray-600">{{ faq.a }}</p>
            </div>
          </div>
        </div>
      </section>

    </div> <!-- End of space-y-16 flow -->

    <!-- United Bottom Section (Newsletter + CTA + Footer seamlessly joined) -->
    <div class="relative z-20 flex flex-col mt-0">
      
      <!-- Newsletter Section -->
      <section class="newsletter-panel py-16 sm:py-24 bg-gradient-to-br from-emerald-600 to-cyan-700 relative overflow-hidden">
        <div class="absolute inset-0 mix-blend-overlay opacity-20 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-white via-transparent to-transparent"></div>
        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
          <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-white mb-4">
            {{ newsletter.title }}
          </h2>
          <p class="text-base sm:text-xl text-emerald-50 mb-8">
            {{ newsletter.description }}
          </p>
          <form class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto">
            <input type="email" :placeholder="newsletter.placeholder" class="flex-1 px-6 py-3 rounded-xl border-0 focus:ring-2 focus:ring-emerald-300 text-gray-900 shadow-inner" />
            <button type="submit" class="px-8 py-3 bg-gray-900 text-white font-semibold rounded-xl hover:bg-gray-800 transition-all duration-300 shadow-lg">
              {{ newsletter.buttonText }}
            </button>
          </form>
        </div>
      </section>

      <!-- CTA Section -->
      <section class="cta-section relative py-16 sm:py-24 bg-gray-900 border-b border-gray-800">
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
          <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-3xl h-64 bg-emerald-500/10 rounded-full blur-[100px]"></div>
        </div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
          <p class="text-sm font-semibold uppercase tracking-wider text-emerald-400 mb-4">{{ cta.badge }}</p>
          <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-white mb-6">
            {{ cta.title }}
          </h2>
          <p class="text-base sm:text-xl text-gray-400 max-w-2xl mx-auto mb-8 sm:mb-10">
            {{ cta.description }}
          </p>
          <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4">
            <Link 
              :href="$page.props.auth?.user ? '/order' : route('register', authQuery)" 
              class="group inline-flex items-center gap-3 rounded-xl sm:rounded-2xl bg-gradient-to-r from-emerald-500 to-cyan-500 px-8 sm:px-10 py-3 sm:py-4 text-white font-bold shadow-lg shadow-emerald-500/20 hover:shadow-xl hover:shadow-emerald-500/40 transition-all duration-300 hover:scale-105 text-sm sm:text-base"
            >
              {{ cta.primaryButton }}
              <ArrowRight class="w-4 h-4 sm:w-5 sm:h-5 group-hover:translate-x-1 transition-transform" />
            </Link>
            <Link 
              href="/contact" 
              class="inline-flex items-center gap-3 rounded-xl sm:rounded-2xl border-2 border-gray-700 bg-gray-800/50 px-8 sm:px-10 py-3 sm:py-4 text-white font-bold hover:bg-gray-700 hover:border-gray-600 transition-all duration-300 text-sm sm:text-base backdrop-blur-sm"
            >
              {{ cta.secondaryButton }}
              <ChevronRight class="w-4 h-4 sm:w-5 sm:h-5" />
            </Link>
          </div>
        </div>
      </section>

      <!-- Footer -->
      <footer class="bg-gray-900 text-white pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="grid gap-8 sm:gap-12 md:grid-cols-2 lg:grid-cols-4">
            <div class="text-center md:text-left">
              <div class="flex items-center justify-center md:justify-start gap-3 mb-6">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-white flex items-center justify-center">
                  <ApplicationLogo class="h-8 w-8 sm:h-10 sm:w-10 object-contain" />
                </div>
                <div>
                  <p class="text-base sm:text-lg font-bold uppercase tracking-wider">{{ footer.companyName }}</p>
                  <p class="text-[10px] sm:text-xs uppercase tracking-wider text-emerald-400">{{ footer.tagline }}</p>
                </div>
              </div>
              <p class="text-sm text-gray-400 leading-relaxed">
                {{ footer.description }}
              </p>
            </div>
            
            <div class="text-center md:text-left">
              <p class="text-sm font-semibold uppercase tracking-wider text-gray-500 mb-4">Quick Links</p>
              <div class="space-y-2 sm:space-y-3">
                <Link v-for="link in footer.quickLinks" :key="link.label" :href="link.url" class="block text-sm text-gray-300 hover:text-white hover:translate-x-1 transition-transform">
                  {{ link.label }}
                </Link>
              </div>
            </div>
            
            <div class="text-center md:text-left">
              <p class="text-sm font-semibold uppercase tracking-wider text-gray-500 mb-4">Support</p>
              <div class="space-y-2 sm:space-y-3">
                <Link v-for="link in footer.supportLinks" :key="link.label" :href="link.url" class="block text-sm text-gray-300 hover:text-white hover:translate-x-1 transition-transform">
                  {{ link.label }}
                </Link>
              </div>
            </div>
            
            <div class="text-center md:text-left">
              <p class="text-sm font-semibold uppercase tracking-wider text-gray-500 mb-4">Contact</p>
              <div class="space-y-2 sm:space-y-3 text-sm text-gray-300">
                <div class="flex items-center justify-center md:justify-start gap-3">
                  <Mail class="w-4 h-4 text-emerald-500" />
                  <span>{{ footer.contact.email }}</span>
                </div>
                <div class="flex items-center justify-center md:justify-start gap-3">
                  <Phone class="w-4 h-4 text-emerald-500" />
                  <span>{{ footer.contact.phone }}</span>
                </div>
                <div class="flex items-center justify-center md:justify-start gap-3">
                  <MapPinIcon class="w-4 h-4 text-emerald-500" />
                  <span>{{ footer.contact.address }}</span>
                </div>
              </div>
              <div class="flex items-center justify-center md:justify-start gap-4 mt-6">
                <a v-for="social in footer.socials" :key="social.icon" :href="social.url" class="w-8 h-8 bg-gray-800 rounded-full flex items-center justify-center hover:bg-emerald-500 hover:text-gray-900 transition-all duration-300 transform hover:scale-110">
                  <component :is="getIcon(social.icon)" class="w-4 h-4" />
                </a>
              </div>
            </div>
          </div>
          
          <div class="border-t border-gray-800/50 mt-10 sm:mt-12 pt-6 sm:pt-8 text-center text-gray-500 text-xs sm:text-sm">
            <p>{{ footer.copyright }}</p>
          </div>
        </div>
      </footer>
    </div>
  </div>
</template>

<style scoped>
@keyframes blob {
  0% { transform: translate(0px, 0px) scale(1); }
  33% { transform: translate(30px, -50px) scale(1.1); }
  66% { transform: translate(-20px, 20px) scale(0.9); }
  100% { transform: translate(0px, 0px) scale(1); }
}

.animate-blob { animation: blob 7s infinite; }
.animation-delay-2000 { animation-delay: 2s; }
.animation-delay-4000 { animation-delay: 4s; }

.fade-enter-active, .fade-leave-active { transition: opacity 0.8s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }

html { scroll-behavior: smooth; }

::-webkit-scrollbar { width: 10px; }
::-webkit-scrollbar-track { background: #f1f1f1; }
::-webkit-scrollbar-thumb { background: #10b981; border-radius: 5px; }
::-webkit-scrollbar-thumb:hover { background: #059669; }
</style>