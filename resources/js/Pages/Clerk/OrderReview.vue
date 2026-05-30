<script setup>
import { ref, onMounted } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { ArrowLeft, Check, X, MessageSquare, Paperclip, Send } from 'lucide-vue-next';
import axios from 'axios';

const props = defineProps({
    order: Object,
});

const messages = ref([]);
const newMessage = ref('');
const isRejecting = ref(false);
const rejectForm = useForm({
    reason: '',
});

const fetchMessages = async () => {
    const { data } = await axios.get(`/orders/${props.order.id}/messages`);
    messages.value = data.messages;
};

onMounted(() => {
    fetchMessages();
});

const sendMessage = async () => {
    if (!newMessage.value.trim()) return;
    
    await axios.post(`/orders/${props.order.id}/messages`, {
        body: newMessage.value,
    });
    
    newMessage.value = '';
    fetchMessages();
};

const approveOrder = () => {
    if (confirm('Are you sure you want to approve this order?')) {
        useForm({}).post(`/clerk/orders/${props.order.id}/approve`);
    }
};

const rejectOrder = () => {
    rejectForm.post(`/clerk/orders/${props.order.id}/reject`, {
        onSuccess: () => { isRejecting.value = false; rejectForm.reset(); }
    });
};
</script>

<template>
    <Head title="Review Order" />

    <AuthenticatedLayout>
        <div class="bg-[#FDFEFA] min-h-screen py-10">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="mb-6 flex items-center gap-4">
                    <Link href="/clerk/dashboard" class="inline-flex h-10 w-10 items-center justify-center rounded-md border border-slate-200 bg-white text-slate-500 hover:text-[#1f6416] transition">
                        <ArrowLeft class="h-5 w-5" />
                    </Link>
                    <div>
                        <h1 class="text-3xl font-black text-[#1f6416]">Order {{ order.order_number }}</h1>
                        <p class="text-sm text-slate-500">Customer: {{ order.user?.name }} • Status: <span class="uppercase font-bold">{{ order.status }}</span></p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Order Details -->
                    <div class="lg:col-span-2 space-y-6">
                        <div class="bg-white rounded-md border border-slate-200 shadow-sm p-6">
                            <h2 class="text-xl font-black text-slate-900 mb-4">Design & Items</h2>
                            <div class="bg-slate-50 rounded-md p-4 border border-slate-100">
                                <pre class="text-xs text-slate-600 overflow-auto whitespace-pre-wrap">{{ JSON.stringify(order.items, null, 2) }}</pre>
                                <!-- In a real app, parse order.items and show preview images here -->
                                <div class="mt-4 p-4 border border-dashed border-slate-300 rounded text-center">
                                    <p class="text-slate-500 text-sm">Design Preview will render here.</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-md border border-slate-200 shadow-sm p-6">
                            <h2 class="text-xl font-black text-slate-900 mb-4">Payment Proof</h2>
                            <div v-if="order.payment_proof_path" class="border rounded-md p-2 bg-slate-50 text-center">
                                <img :src="`/storage/${order.payment_proof_path}`" alt="Payment Proof" class="max-h-64 mx-auto" />
                            </div>
                            <div v-else class="text-slate-500 text-sm p-4 bg-slate-50 border border-dashed rounded text-center">
                                No payment proof uploaded yet.
                            </div>
                        </div>
                    </div>

                    <!-- Actions & Chat -->
                    <div class="space-y-6">
                        <div class="bg-white rounded-md border border-slate-200 shadow-sm p-6">
                            <h2 class="text-lg font-black text-slate-900 mb-4">Review Actions</h2>
                            <div v-if="!isRejecting" class="flex flex-col gap-3">
                                <button @click="approveOrder" class="w-full inline-flex h-11 items-center justify-center gap-2 rounded-md bg-[#64b70c] px-4 text-sm font-black uppercase tracking-[0.1em] text-white transition hover:bg-[#1f6416]">
                                    <Check class="h-4 w-4" /> Approve Order
                                </button>
                                <button @click="isRejecting = true" class="w-full inline-flex h-11 items-center justify-center gap-2 rounded-md border border-rose-200 bg-rose-50 px-4 text-sm font-black uppercase tracking-[0.1em] text-rose-700 transition hover:bg-rose-100">
                                    <X class="h-4 w-4" /> Reject & Request Changes
                                </button>
                            </div>
                            <div v-else class="space-y-3">
                                <textarea v-model="rejectForm.reason" rows="3" placeholder="Reason for rejection..." class="w-full rounded-md border-slate-300 text-sm focus:border-[#64b70c] focus:ring-[#64b70c]"></textarea>
                                <div class="flex gap-2">
                                    <button @click="rejectOrder" :disabled="rejectForm.processing" class="flex-1 inline-flex h-9 items-center justify-center rounded-md bg-rose-600 text-xs font-black uppercase tracking-[0.1em] text-white transition hover:bg-rose-700">Submit</button>
                                    <button @click="isRejecting = false" class="flex-1 inline-flex h-9 items-center justify-center rounded-md border border-slate-300 bg-white text-xs font-black uppercase tracking-[0.1em] text-slate-600 transition hover:bg-slate-50">Cancel</button>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-md border border-slate-200 shadow-sm flex flex-col h-[500px]">
                            <div class="p-4 border-b border-slate-100 font-black text-slate-900 flex items-center gap-2">
                                <MessageSquare class="h-4 w-4 text-[#64b70c]" /> Discussion
                            </div>
                            
                            <div class="flex-1 p-4 overflow-y-auto space-y-4 bg-slate-50">
                                <div v-for="msg in messages" :key="msg.id" class="flex flex-col" :class="msg.sender_id === $page.props.auth.user.id ? 'items-end' : 'items-start'">
                                    <div class="max-w-[85%] rounded-md p-3 text-sm" :class="msg.sender_id === $page.props.auth.user.id ? 'bg-[#1f6416] text-white' : 'bg-white border border-slate-200 text-slate-700'">
                                        {{ msg.body }}
                                    </div>
                                    <span class="text-[10px] text-slate-400 mt-1">{{ msg.sender.name }}</span>
                                </div>
                                <div v-if="messages.length === 0" class="text-center text-sm text-slate-400 mt-10">No messages yet.</div>
                            </div>
                            
                            <div class="p-3 border-t border-slate-100 bg-white">
                                <form @submit.prevent="sendMessage" class="flex items-center gap-2">
                                    <input v-model="newMessage" type="text" placeholder="Type a message..." class="flex-1 h-10 rounded-full border-slate-200 text-sm focus:border-[#64b70c] focus:ring-[#64b70c]" />
                                    <button type="submit" :disabled="!newMessage.trim()" class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#64b70c] text-white transition hover:bg-[#1f6416] disabled:opacity-50">
                                        <Send class="h-4 w-4 ml-1" />
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
