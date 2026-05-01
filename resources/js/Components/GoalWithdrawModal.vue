<script setup>
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    subAccount: Object,
});

const emit = defineEmits(['close']);

const form = useForm({
    amount: '',
});

const submitWithdraw = () => {
    form.post(route('sub-accounts.withdraw', props.subAccount.id), {
        preserveScroll: true,
        onSuccess: () => emit('close'),
    });
};
</script>

<template>
    <div class="fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
        <div class="bg-gray-900 border border-gray-800 rounded-2xl shadow-2xl w-full max-w-sm overflow-hidden flex flex-col">
            <div class="p-4 border-b border-gray-800 flex justify-between items-center bg-gray-950/50">
                <h3 class="text-lg font-bold text-white">Withdraw from {{ subAccount.name }}</h3>
                <button @click="$emit('close')" class="text-gray-400 hover:text-white">&times;</button>
            </div>
            
            <div class="p-6">
                <div v-if="subAccount.is_locked" class="mb-4 p-3 bg-red-900/30 border border-red-500/50 rounded-xl text-red-400 text-xs flex items-start space-x-2">
                    <svg class="w-4 h-4 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"></path></svg>
                    <span>This goal is locked. You cannot withdraw until the target is met or it is unlocked by the system.</span>
                </div>

                <form @submit.prevent="submitWithdraw" class="space-y-4">
                    <div class="flex justify-between items-end">
                        <h4 class="text-gray-300 text-sm font-medium">Amount</h4>
                        <span class="text-xs text-gray-500">Available: ₵{{ subAccount.balance }}</span>
                    </div>
                    
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 text-xl font-bold">₵</span>
                        <input v-model="form.amount" type="number" min="0.01" :max="subAccount.balance" step="0.01" class="w-full bg-gray-950 border border-gray-800 rounded-xl py-4 pl-10 pr-4 text-2xl font-bold text-white focus:ring-indigo-500 focus:border-indigo-500 transition" placeholder="0.00" autofocus required :disabled="subAccount.is_locked">
                    </div>
                    <div v-if="form.errors.amount" class="text-red-500 text-sm">{{ form.errors.amount }}</div>
                    
                    <div class="flex space-x-3 mt-6">
                        <button type="button" @click="$emit('close')" class="w-1/3 bg-gray-800 hover:bg-gray-700 text-white font-bold py-3 rounded-xl transition">Cancel</button>
                        <button type="submit" :disabled="!form.amount || form.processing || subAccount.is_locked" class="w-2/3 bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3 rounded-xl transition disabled:opacity-50">
                            {{ form.processing ? 'Processing...' : 'Confirm' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
