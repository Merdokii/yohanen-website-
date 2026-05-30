<script setup>
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import * as LucideIcons from 'lucide-vue-next';

const props = defineProps({
    settings: Object,
});

// Helper to safely parse JSON if it comes as string, though it should be casted
const safeGet = (key, defaultValue) => {
    return props.settings[key] ?? defaultValue;
};

const form = useForm({
    hero: safeGet('hero', {}),
    stats: safeGet('stats', []),
    partnersTitle: safeGet('partnersTitle', ''),
    partners: safeGet('partners', []),
    services: safeGet('services', []),
    benefits: safeGet('benefits', []),
    features: safeGet('features', { list: [], images: [], ratingBadge: {} }),
    processSteps: safeGet('processSteps', []),
    testimonials: safeGet('testimonials', []),
    portfolio: safeGet('portfolio', []),
    blogPosts: safeGet('blogPosts', []),
    faqs: safeGet('faqs', []),
    newsletter: safeGet('newsletter', {}),
    cta: safeGet('cta', {}),
    footer: safeGet('footer', { quickLinks: [], supportLinks: [], contact: {}, socials: [] }),
});

const activeTab = ref('hero');
const tabs = [
    { id: 'hero', label: 'Hero Section' },
    { id: 'stats', label: 'Statistics' },
    { id: 'partners', label: 'Partners' },
    { id: 'services', label: 'Services' },
    { id: 'benefits', label: 'Benefits' },
    { id: 'features', label: 'Features' },
    { id: 'processSteps', label: 'Process Steps' },
    { id: 'testimonials', label: 'Testimonials' },
    { id: 'portfolio', label: 'Portfolio' },
    { id: 'blogPosts', label: 'Blog Posts' },
    { id: 'faqs', label: 'FAQs' },
    { id: 'newsletter', label: 'Newsletter' },
    { id: 'cta', label: 'Call To Action' },
    { id: 'footer', label: 'Footer' },
];

const saveSettings = () => {
    form.put(route('admin.homepage-settings.update'), {
        preserveScroll: true,
    });
};

const previewUrls = ref({});

const getNestedValue = (obj, path) => {
    return path.split('.').reduce((current, key) => {
        if (current === undefined || current === null) return undefined;
        return current[key];
    }, obj);
};

const setNestedValue = (obj, path, value) => {
    const keys = path.split('.');
    let current = obj;

    keys.slice(0, -1).forEach((key) => {
        if (current[key] === undefined) {
            current[key] = isNaN(Number(key)) ? {} : [];
        }
        current = current[key];
    });

    current[keys[keys.length - 1]] = value;
};

const getUploadPreview = (path) => {
    if (previewUrls.value[path]) {
        return previewUrls.value[path];
    }
    const value = getNestedValue(form, path);
    return typeof value === 'string' && value ? value : null;
};

const handleFileUpload = (path, event) => {
    const file = event.target.files?.[0];
    if (!file) return;

    setNestedValue(form, path, file);
    if (previewUrls.value[path]) {
        URL.revokeObjectURL(previewUrls.value[path]);
    }
    previewUrls.value[path] = URL.createObjectURL(file);
};

// Array manipulation helpers
const addItem = (arrayRef, template) => {
    arrayRef.push(JSON.parse(JSON.stringify(template)));
};
const removeItem = (arrayRef, index) => {
    arrayRef.splice(index, 1);
};
</script>

<template>
    <Head title="Homepage Settings" />

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex flex-col md:flex-row min-h-[800px]">
                    
                    <!-- Sidebar Tabs -->
                    <div class="w-full md:w-64 bg-gray-50 border-r border-gray-200 flex-shrink-0">
                        <div class="p-4 border-b border-gray-200">
                            <h2 class="text-lg font-bold text-gray-800">Sections</h2>
                        </div>
                        <nav class="flex flex-col p-2 space-y-1 overflow-y-auto max-h-[700px]">
                            <button 
                                v-for="tab in tabs" :key="tab.id"
                                @click="activeTab = tab.id"
                                :class="[
                                    'text-left px-4 py-2.5 rounded-md text-sm font-medium transition-colors',
                                    activeTab === tab.id ? 'bg-emerald-50 text-emerald-700' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'
                                ]"
                            >
                                {{ tab.label }}
                            </button>
                        </nav>
                    </div>

                    <!-- Content Area -->
                    <div class="flex-1 flex flex-col h-full max-h-[800px]">
                        <div class="p-6 border-b border-gray-200 flex justify-between items-center flex-shrink-0">
                            <h3 class="text-xl font-semibold text-gray-800">
                                {{ tabs.find(t => t.id === activeTab)?.label }} Settings
                            </h3>
                            <button 
                                @click="saveSettings" 
                                :disabled="form.processing"
                                class="px-6 py-2 bg-emerald-600 text-white rounded-md font-medium hover:bg-emerald-700 disabled:opacity-50 transition-colors shadow-sm"
                            >
                                {{ form.processing ? 'Saving...' : 'Save All Settings' }}
                            </button>
                        </div>

                        <!-- Form Content -->
                        <div class="p-6 overflow-y-auto flex-1">
                            <form @submit.prevent="saveSettings" class="space-y-6">
                                
                                <!-- Hero Tab -->
                                <div v-if="activeTab === 'hero'" class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Badge Text</label>
                                        <input v-model="form.hero.badge" type="text" class="w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Title Highlight</label>
                                            <input v-model="form.hero.titleHighlight" type="text" class="w-full rounded-md border-gray-300 shadow-sm">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Title Rest</label>
                                            <input v-model="form.hero.titleRest" type="text" class="w-full rounded-md border-gray-300 shadow-sm">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                        <textarea v-model="form.hero.description" rows="3" class="w-full rounded-md border-gray-300 shadow-sm"></textarea>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Hero Image Upload</label>
                                        <input type="file" @change="e => handleFileUpload('hero.image', e)" accept="image/*" class="w-full rounded-md border-gray-300 shadow-sm" />
                                        <div v-if="getUploadPreview('hero.image')" class="mt-3">
                                            <img :src="getUploadPreview('hero.image')" alt="Hero preview" class="w-full max-w-xl rounded-2xl shadow-md object-cover" />
                                        </div>
                                    </div>
                                </div>

                                <!-- Stats Tab -->
                                <div v-if="activeTab === 'stats'" class="space-y-6">
                                    <div v-for="(stat, index) in form.stats" :key="index" class="p-4 bg-gray-50 border border-gray-200 rounded-lg relative">
                                        <button type="button" @click="removeItem(form.stats, index)" class="absolute top-2 right-2 text-red-500 hover:text-red-700 text-sm font-medium">Remove</button>
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                            <div>
                                                <label class="block text-xs font-medium text-gray-700 mb-1">Value</label>
                                                <input v-model="stat.value" type="text" class="w-full text-sm rounded-md border-gray-300 shadow-sm">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium text-gray-700 mb-1">Label</label>
                                                <input v-model="stat.label" type="text" class="w-full text-sm rounded-md border-gray-300 shadow-sm">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium text-gray-700 mb-1">Icon (Lucide)</label>
                                                <input v-model="stat.icon" type="text" class="w-full text-sm rounded-md border-gray-300 shadow-sm">
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" @click="addItem(form.stats, { value: '', label: '', icon: '' })" class="text-sm text-emerald-600 font-medium">+ Add Statistic</button>
                                </div>

                                <!-- Partners Tab -->
                                <div v-if="activeTab === 'partners'" class="space-y-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Partners Section Title</label>
                                        <input v-model="form.partnersTitle" type="text" class="w-full rounded-md border-gray-300 shadow-sm">
                                    </div>
                                    <hr>
                                    <div v-for="(partner, index) in form.partners" :key="index" class="p-4 bg-gray-50 border border-gray-200 rounded-lg relative">
                                        <button type="button" @click="removeItem(form.partners, index)" class="absolute top-2 right-2 text-red-500 hover:text-red-700 text-sm font-medium">Remove</button>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-xs font-medium text-gray-700 mb-1">Company Name</label>
                                                <input v-model="partner.name" type="text" class="w-full text-sm rounded-md border-gray-300 shadow-sm">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium text-gray-700 mb-1">Logo Upload</label>
                                                <input type="file" @change="e => handleFileUpload(`partners.${index}.logo`, e)" accept="image/*" class="w-full text-sm rounded-md border-gray-300 shadow-sm" />
                                                <div v-if="getUploadPreview(`partners.${index}.logo`)" class="mt-2">
                                                    <img :src="getUploadPreview(`partners.${index}.logo`)" :alt="partner.name" class="h-14 object-contain rounded-lg border border-gray-200" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" @click="addItem(form.partners, { name: '', logo: '' })" class="text-sm text-emerald-600 font-medium">+ Add Partner</button>
                                </div>

                                <!-- Services Tab -->
                                <div v-if="activeTab === 'services'" class="space-y-6">
                                    <div v-for="(service, index) in form.services" :key="index" class="p-4 bg-gray-50 border border-gray-200 rounded-lg relative">
                                        <button type="button" @click="removeItem(form.services, index)" class="absolute top-2 right-2 text-red-500 hover:text-red-700 text-sm font-medium">Remove</button>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                            <div>
                                                <label class="block text-xs font-medium text-gray-700 mb-1">Title</label>
                                                <input v-model="service.title" type="text" class="w-full text-sm rounded-md border-gray-300 shadow-sm">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium text-gray-700 mb-1">Icon</label>
                                                <input v-model="service.icon" type="text" class="w-full text-sm rounded-md border-gray-300 shadow-sm">
                                            </div>
                                            <div class="md:col-span-2">
                                                <label class="block text-xs font-medium text-gray-700 mb-1">Description</label>
                                                <textarea v-model="service.description" rows="2" class="w-full text-sm rounded-md border-gray-300 shadow-sm"></textarea>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Features (comma separated)</label>
                                            <input :value="service.features.join(', ')" @input="e => service.features = e.target.value.split(',').map(s=>s.trim())" type="text" class="w-full text-sm rounded-md border-gray-300 shadow-sm">
                                        </div>
                                    </div>
                                    <button type="button" @click="addItem(form.services, { title: '', description: '', icon: '', slug: '', color: 'from-gray-500 to-gray-400', bgColor: 'bg-gray-50', features: [] })" class="text-sm text-emerald-600 font-medium">+ Add Service</button>
                                </div>

                                <!-- FAQs Tab -->
                                <div v-if="activeTab === 'faqs'" class="space-y-6">
                                    <div v-for="(faq, index) in form.faqs" :key="index" class="p-4 bg-gray-50 border border-gray-200 rounded-lg relative">
                                        <button type="button" @click="removeItem(form.faqs, index)" class="absolute top-2 right-2 text-red-500 hover:text-red-700 text-sm font-medium">Remove</button>
                                        <div class="space-y-4">
                                            <div>
                                                <label class="block text-xs font-medium text-gray-700 mb-1">Question</label>
                                                <input v-model="faq.q" type="text" class="w-full text-sm rounded-md border-gray-300 shadow-sm">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium text-gray-700 mb-1">Answer</label>
                                                <textarea v-model="faq.a" rows="3" class="w-full text-sm rounded-md border-gray-300 shadow-sm"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" @click="addItem(form.faqs, { q: '', a: '' })" class="text-sm text-emerald-600 font-medium">+ Add FAQ</button>
                                </div>

                                <!-- Generic List Editor for other sections (Benefits, Process, Testimonials, Blog) -->
                                <div v-if="['benefits', 'processSteps', 'testimonials', 'blogPosts', 'portfolio'].includes(activeTab)" class="space-y-6">
                                    <p class="text-sm text-gray-500 mb-4">You are editing the {{ activeTab }} list. Please ensure JSON structure is respected if editing raw fields.</p>
                                    
                                    <div v-for="(item, index) in form[activeTab]" :key="index" class="p-4 bg-gray-50 border border-gray-200 rounded-lg relative">
                                        <button type="button" @click="removeItem(form[activeTab], index)" class="absolute top-2 right-2 text-red-500 hover:text-red-700 text-sm font-medium z-10">Remove</button>
                                        
                                        <div class="grid gap-4 mt-2" :class="Object.keys(item).length > 2 ? 'md:grid-cols-2' : 'grid-cols-1'">
                                            <div v-for="(val, key) in item" :key="key">
                                                <label class="block text-xs font-medium text-gray-700 mb-1 capitalize">{{ key }}</label>

                                                <template v-if="['image', 'logo'].includes(key)">
                                                    <input type="file" @change="e => handleFileUpload(`${activeTab}.${index}.${key}`, e)" accept="image/*" class="w-full text-sm rounded-md border-gray-300 shadow-sm" />
                                                    <div v-if="getUploadPreview(`${activeTab}.${index}.${key}`)" class="mt-2">
                                                        <img :src="getUploadPreview(`${activeTab}.${index}.${key}`)" alt="Image preview" class="h-20 rounded-lg object-cover border border-gray-200" />
                                                    </div>
                                                </template>

                                                <template v-else-if="key === 'description' || key === 'content' || key === 'excerpt'">
                                                    <textarea v-model="item[key]" rows="2" class="w-full text-sm rounded-md border-gray-300 shadow-sm"></textarea>
                                                </template>

                                                <template v-else>
                                                    <input v-model="item[key]" type="text" class="w-full text-sm rounded-md border-gray-300 shadow-sm">
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" @click="addItem(form[activeTab], form[activeTab][0] ? Object.keys(form[activeTab][0]).reduce((acc, curr) => ({...acc, [curr]: ''}), {}) : {})" class="text-sm text-emerald-600 font-medium">+ Add Item</button>
                                </div>

                                <!-- CTA / Newsletter / Footer Generic Objects -->
                                <div v-if="['cta', 'newsletter', 'footer', 'features'].includes(activeTab)" class="space-y-4">
                                    <p class="text-sm text-gray-500 mb-4">Edit the top-level string fields below. For complex nested fields (like footer links), raw JSON edit is available.</p>
                                    
                                    <div v-for="(val, key) in form[activeTab]" :key="key">
                                        <label class="block text-sm font-medium text-gray-700 mb-1 capitalize">{{ key }}</label>
                                        
                                        <template v-if="key === 'images' && Array.isArray(val)">
                                            <div class="space-y-3">
                                                <div v-for="(imageUrl, index) in val" :key="index" class="space-y-2">
                                                    <label class="block text-xs font-medium text-gray-700">Image {{ index + 1 }}</label>
                                                    <input type="file" @change="e => handleFileUpload(`${activeTab}.images.${index}`, e)" accept="image/*" class="w-full text-sm rounded-md border-gray-300 shadow-sm" />
                                                    <div v-if="getUploadPreview(`${activeTab}.images.${index}`)" class="mt-2">
                                                        <img :src="getUploadPreview(`${activeTab}.images.${index}`)" alt="Image preview" class="h-20 rounded-lg object-cover border border-gray-200" />
                                                    </div>
                                                </div>
                                            </div>
                                        </template>

                                        <template v-else-if="typeof val === 'string' || typeof val === 'number'">
                                            <textarea v-if="key.toLowerCase().includes('description')" v-model="form[activeTab][key]" rows="3" class="w-full text-sm rounded-md border-gray-300 shadow-sm"></textarea>
                                            <input v-else v-model="form[activeTab][key]" type="text" class="w-full text-sm rounded-md border-gray-300 shadow-sm">
                                        </template>
                                        
                                        <template v-else>
                                            <textarea :value="JSON.stringify(val, null, 2)" @input="e => { try { form[activeTab][key] = JSON.parse(e.target.value) } catch (err) {} }" rows="6" class="w-full text-xs font-mono rounded-md border-gray-300 shadow-sm bg-gray-50"></textarea>
                                            <p class="text-xs text-amber-600 mt-1">Must be valid JSON.</p>
                                        </template>
                                    </div>
                                </div>

                                <!-- Display success state inline if needed -->
                                <Transition enter-active-class="transition ease-out duration-300" enter-from-class="opacity-0" enter-to-class="opacity-100" leave-active-class="transition ease-in duration-200" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                    <div v-if="form.recentlySuccessful" class="text-sm text-emerald-600 font-medium p-3 bg-emerald-50 rounded border border-emerald-100 text-center">
                                        Settings saved successfully!
                                    </div>
                                </Transition>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
