<script setup>
import { ref, computed } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { Doughnut } from 'vue-chartjs';
import { Chart as ChartJS, Title, Tooltip, Legend, ArcElement, CategoryScale } from 'chart.js';
// Paystack integration
// import paystack from 'vue-paystack'; // Disabled due to package compatibility in mock environment

ChartJS.register(Title, Tooltip, Legend, ArcElement, CategoryScale);

const props = defineProps({
    subAccounts: Array,
});

const emit = defineEmits(['close']);
const page = usePage();
const user = computed(() => page.props.auth.user);

const step = ref(1);
const amount = ref('');
const destination = ref('main'); // 'main' or 'split'
const paystackKey = import.meta.env.VITE_PAYSTACK_PUBLIC_KEY || 'pk_test_mock_123456789';

const form = useForm({
    amount: '',
    reference: '',
});

const splitsForm = useForm({
    amount: '',
    splits: props.subAccounts.map(sub => ({
        id: sub.id,
        percentage: parseFloat(sub.split_percentage)
    })),
});

const nextStep = () => {
    if (step.value === 1 && !amount.value) return;
    if (step.value === 2) {
        if (destination.value === 'main') {
            // Skip to Paystack for main deposit
            step.value = 4;
            return;
        } else {
            splitsForm.amount = amount.value;
            splitsForm.splits = props.subAccounts.map(sub => ({
                id: sub.id,
                percentage: parseFloat(sub.split_percentage),
                name: sub.name,
            }));
        }
    }
    step.value++;
};

const payWithPaystack = () => {
    const handler = window.PaystackPop.setup({
        key: paystackKey,
        email: user.value.email,
        amount: amount.value * 100, // Paystack expects amount in pesewas/kobo
        currency: 'GHS',
        ref: 'CG_' + Math.floor((Math.random() * 1000000000) + 1),
        callback: (response) => {
            handlePaymentSuccess(response);
        },
        onClose: () => {
            handlePaymentCancel();
        }
    });
    handler.openIframe();
};

const handlePaymentSuccess = (response) => {
    form.amount = amount.value;
    form.reference = response.reference;
    
    if (destination.value === 'main') {
        submitMainDeposit();
    } else {
        submitSplitDeposit();
    }
};

const handlePaymentCancel = () => {
    // Optional: add a toast or message
};

const submitMainDeposit = () => {
    form.post(route('deposit'), {
        preserveScroll: true,
        onSuccess: () => emit('close'),
    });
};

const submitSplitDeposit = () => {
    splitsForm.put(route('sub-accounts.splits'), {
        preserveScroll: true,
        onSuccess: () => {
            form.amount = amount.value;
            submitMainDeposit();
        }
    });
};

const totalSplit = computed(() => {
    return splitsForm.splits.reduce((acc, curr) => acc + parseFloat(curr.percentage || 0), 0);
});

const chartData = computed(() => {
    const labels = splitsForm.splits.filter(s => s.percentage > 0).map(s => s.name);
    const data = splitsForm.splits.filter(s => s.percentage > 0).map(s => s.percentage);
    
    if (totalSplit.value < 100) {
        labels.push('Unallocated (Main)');
        data.push(100 - totalSplit.value);
    }
    
    return {
        labels,
        datasets: [
            {
                backgroundColor: ['#6366f1', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#3b82f6', '#4b5563'],
                data,
                borderWidth: 0,
            }
        ]
    };
});

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            position: 'bottom',
            labels: { color: '#e5e7eb' }
        }
    }
};

const reference = computed(() => {
    let text = "";
    let possible = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
    for (let i = 0; i < 10; i++)
        text += possible.charAt(Math.floor(Math.random() * possible.length));
    return text;
});

</script>

<template>
    <div class="fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
        <div class="bg-gray-900 border border-gray-800 rounded-[2.5rem] shadow-2xl w-full max-w-md overflow-hidden flex flex-col relative">
            <!-- Header -->
            <div class="p-6 border-b border-gray-800 flex justify-between items-center bg-gray-950/50">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white font-black text-xs italic">CG</div>
                    <h3 class="text-lg font-black text-white tracking-tight">Deposit Funds</h3>
                </div>
                <button @click="$emit('close')" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-800 text-gray-400 hover:text-white transition">&times;</button>
            </div>
            
            <div class="p-8 flex-grow">
                <!-- Step 1: Amount -->
                <div v-if="step === 1" class="space-y-6">
                    <div class="space-y-1">
                        <h4 class="text-white font-black text-xl">How much?</h4>
                        <p class="text-gray-500 text-sm">Enter the amount you want to add to your wallet.</p>
                    </div>
                    
                    <div class="relative group">
                        <span class="absolute left-6 top-1/2 -translate-y-1/2 text-gray-500 text-3xl font-black">₵</span>
                        <input v-model="amount" type="number" min="1" step="0.01" class="w-full bg-gray-950 border-2 border-gray-800 rounded-3xl py-6 pl-14 pr-6 text-4xl font-black text-white focus:ring-indigo-500 focus:border-indigo-500 transition-all placeholder:text-gray-800" placeholder="0.00" autofocus>
                    </div>
                    
                    <button @click="nextStep" :disabled="!amount" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-black py-5 rounded-2xl transition shadow-xl shadow-indigo-600/20 disabled:opacity-50">Continue</button>
                </div>

                <!-- Step 2: Destination -->
                <div v-else-if="step === 2" class="space-y-6">
                    <div class="space-y-1">
                        <h4 class="text-white font-black text-xl">Where to?</h4>
                        <p class="text-gray-500 text-sm">Decide how this deposit should be handled.</p>
                    </div>
                    
                    <label class="flex items-center space-x-4 bg-gray-950 border-2 border-gray-800 p-6 rounded-3xl cursor-pointer hover:border-indigo-500/50 transition group" :class="{'border-indigo-600 ring-2 ring-indigo-600/20': destination === 'main'}">
                        <input type="radio" v-model="destination" value="main" class="w-5 h-5 text-indigo-600 focus:ring-indigo-500 bg-gray-900 border-gray-700">
                        <div>
                            <div class="text-white font-black">Main Wallet Only</div>
                            <div class="text-gray-500 text-xs font-medium">Keep 100% of the funds in your primary balance.</div>
                        </div>
                    </label>

                    <label class="flex items-center space-x-4 bg-gray-950 border-2 border-gray-800 p-6 rounded-3xl cursor-pointer hover:border-indigo-500/50 transition group" :class="{'border-indigo-600 ring-2 ring-indigo-600/20': destination === 'split'}">
                        <input type="radio" v-model="destination" value="split" class="w-5 h-5 text-indigo-600 focus:ring-indigo-500 bg-gray-900 border-gray-700">
                        <div>
                            <div class="text-white font-black italic">Smart Split OS</div>
                            <div class="text-gray-500 text-xs font-medium">Auto-distribute based on your behavioral rules.</div>
                        </div>
                    </label>

                    <div class="flex space-x-4 pt-4">
                        <button @click="step--" class="w-1/3 bg-gray-800 hover:bg-gray-700 text-white font-black py-5 rounded-2xl transition">Back</button>
                        <button @click="nextStep" class="w-2/3 bg-indigo-600 hover:bg-indigo-500 text-white font-black py-5 rounded-2xl transition shadow-xl shadow-indigo-600/20">
                            {{ destination === 'main' ? 'Proceed to Pay' : 'Preview Splits' }}
                        </button>
                    </div>
                </div>

                <!-- Step 3: Split Preview -->
                <div v-else-if="step === 3" class="space-y-6">
                    <div class="space-y-1 text-center">
                        <h4 class="text-white font-black text-xl tracking-tight">Split Distribution</h4>
                        <p class="text-gray-500 text-xs font-bold uppercase tracking-widest">₵{{ amount }} Allocation</p>
                    </div>
                    
                    <div class="h-40 w-full flex justify-center">
                        <Doughnut :data="chartData" :options="chartOptions" />
                    </div>

                    <div class="space-y-3 max-h-32 overflow-y-auto pr-2 custom-scrollbar">
                        <div v-for="split in splitsForm.splits" :key="split.id" class="flex items-center space-x-3 bg-gray-950 p-3 rounded-xl border border-gray-800">
                            <span class="text-[10px] font-black uppercase text-gray-500 w-1/3 truncate">{{ split.name }}</span>
                            <input type="range" v-model="split.percentage" min="0" max="100" class="flex-grow h-1 bg-gray-800 rounded-lg appearance-none cursor-pointer">
                            <span class="text-xs font-black text-indigo-400 w-10 text-right">{{ split.percentage }}%</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center text-xs font-black uppercase tracking-widest pt-4 border-t border-gray-800">
                        <span class="text-gray-500">Unallocated</span>
                        <span :class="totalSplit > 100 ? 'text-red-500' : 'text-indigo-400'">{{ 100 - totalSplit }}%</span>
                    </div>

                    <div class="flex space-x-4">
                        <button @click="step--" class="w-1/3 bg-gray-800 hover:bg-gray-700 text-white font-black py-5 rounded-2xl transition">Back</button>
                        <button @click="step = 4" :disabled="totalSplit > 100" class="w-2/3 bg-indigo-600 hover:bg-indigo-500 text-white font-black py-5 rounded-2xl transition shadow-xl shadow-indigo-600/20 disabled:opacity-50">Confirm Splits</button>
                    </div>
                </div>

                <!-- Step 4: Paystack Gateway -->
                <div v-else-if="step === 4" class="space-y-8 text-center py-4">
                    <div class="space-y-2">
                        <div class="w-20 h-20 bg-indigo-600/10 rounded-full flex items-center justify-center mx-auto mb-4">
                             <svg class="w-10 h-10 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <h4 class="text-white font-black text-2xl tracking-tight">Ready to Pay</h4>
                        <p class="text-gray-500 text-sm">Secure payment via <span class="text-teal-400 font-bold tracking-tight">Paystack</span></p>
                    </div>

                    <div class="bg-gray-950 border-2 border-gray-800 rounded-3xl p-6 space-y-2">
                        <div class="text-[10px] font-black uppercase tracking-widest text-gray-500">Total Due</div>
                        <div class="text-4xl font-black text-white">₵{{ amount }}</div>
                    </div>

                    <div class="flex space-x-4">
                        <button @click="step = 2" class="w-1/3 bg-gray-800 hover:bg-gray-700 text-white font-black py-5 rounded-2xl transition">Back</button>
                        
                        <div class="w-2/3">
                            <button 
                                @click="payWithPaystack"
                                class="w-full bg-teal-600 hover:bg-teal-500 text-white font-black py-5 rounded-2xl transition shadow-xl shadow-teal-600/20 flex items-center justify-center space-x-2"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.040L3 20l9 2 9-2-1.382-14.016z"></path></svg>
                                <span>Pay ₵{{ amount }}</span>
                            </button>
                            <p class="text-[9px] text-gray-600 mt-2 font-bold uppercase tracking-widest italic">Secured by Paystack</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background-color: #374151;
    border-radius: 10px;
}
</style>
