<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, usePage, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { Doughnut } from 'vue-chartjs';
import { Chart as ChartJS, Title, Tooltip, Legend, ArcElement, CategoryScale } from 'chart.js';

ChartJS.register(Title, Tooltip, Legend, ArcElement, CategoryScale);

const props = defineProps({
    subAccounts: Array,
});

const page = usePage();
const flashSuccess = computed(() => page.props.flash?.success);
const flashError = computed(() => page.props.flash?.error);

const deleteGoal = (id) => {
    if (confirm('Are you sure you want to delete this goal? This cannot be undone.')) {
        router.delete(route('sub-accounts.destroy', id), {
            preserveScroll: true,
            onError: (errors) => {
                alert(Object.values(errors)[0] || 'Could not delete goal.');
            }
        });
    }
};

const createForm = useForm({
    name: '',
    target_amount: '',
    target_date: '',
    type: 'Savings',
    split_percentage: 0,
    is_locked: false,
});

const splitsForm = useForm({
    splits: props.subAccounts.map(sub => ({
        id: sub.id,
        name: sub.name,
        percentage: parseFloat(sub.split_percentage)
    })),
});

const handleCreate = () => {
    createForm.post(route('sub-accounts.store'), {
        preserveScroll: true,
        onSuccess: () => {
            createForm.reset();
            splitsForm.splits = props.subAccounts.map(sub => ({
                id: sub.id,
                name: sub.name,
                percentage: parseFloat(sub.split_percentage)
            }));
        },
    });
};

const handleUpdateSplits = () => {
    splitsForm.put(route('sub-accounts.splits'), {
        preserveScroll: true,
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
            position: 'right',
            labels: { color: '#e5e7eb' }
        }
    }
};

</script>

<template>
    <Head title="Goals" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-bold tracking-tight text-white">
                Goals & Splits
            </h2>
        </template>

        <div class="px-4 py-6 md:py-10 mx-auto max-w-7xl sm:px-6 lg:px-8 space-y-8">
            
            <div v-if="flashSuccess" class="bg-green-900/50 border border-green-500/50 text-green-400 px-4 py-3 rounded-xl">
                {{ flashSuccess }}
            </div>
            <div v-if="flashError" class="bg-red-900/50 border border-red-500/50 text-red-400 px-4 py-3 rounded-xl">
                {{ flashError }}
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                
                <!-- Smart Split Engine -->
                <div class="bg-gray-900 rounded-3xl border border-gray-800 p-6 md:p-8 shadow-2xl">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold text-white">Smart Split Engine</h3>
                        <span class="px-3 py-1 bg-indigo-900/50 text-indigo-400 text-xs rounded-full border border-indigo-500/30">Auto-Balance On</span>
                    </div>
                    
                    <p class="text-sm text-gray-400 mb-6">Allocate incoming deposits automatically to your goals.</p>
                    
                    <div v-if="subAccounts.length === 0" class="text-gray-500 text-sm py-10 text-center">No goals created yet.</div>
                    
                    <div v-else class="flex flex-col space-y-8">
                        <div class="h-48 w-full flex justify-center">
                            <Doughnut :data="chartData" :options="chartOptions" />
                        </div>

                        <form @submit.prevent="handleUpdateSplits">
                            <div class="space-y-4 max-h-64 overflow-y-auto pr-2 custom-scrollbar">
                                <div v-for="split in splitsForm.splits" :key="split.id" class="flex items-center space-x-4 group">
                                    <div class="w-1/3 text-sm font-medium text-gray-300 truncate">
                                        {{ split.name }}
                                    </div>
                                    <input type="range" v-model="split.percentage" min="0" max="100" step="1" class="flex-grow h-1.5 bg-gray-800 rounded-lg appearance-none cursor-pointer">
                                    <input type="number" v-model="split.percentage" class="w-16 bg-gray-950 text-white text-sm rounded-lg border-gray-800 py-1 text-center" min="0" max="100">
                                    <button @click.prevent="deleteGoal(split.id)" class="opacity-0 group-hover:opacity-100 p-1.5 text-gray-600 hover:text-red-500 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="mt-8 pt-6 border-t border-gray-800 flex justify-between items-center">
                                <div class="text-sm font-medium" :class="totalSplit > 100 ? 'text-red-500' : 'text-gray-300'">
                                    Total: {{ totalSplit }}%
                                    <span v-if="totalSplit > 100" class="block text-xs font-normal">Exceeds 100%</span>
                                    <span v-else-if="totalSplit < 100" class="block text-xs font-normal text-gray-500">{{ 100 - totalSplit }}% unallocated</span>
                                </div>
                                <button type="submit" class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl font-semibold shadow-lg shadow-indigo-600/20 hover:bg-indigo-500 transition disabled:opacity-50" :disabled="splitsForm.processing || totalSplit > 100">Save Rules</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Create New Goal -->
                <div class="bg-gray-900 rounded-3xl border border-gray-800 p-6 md:p-8 shadow-2xl">
                    <h3 class="text-xl font-bold text-white mb-6">Create New Goal</h3>
                    <form @submit.prevent="handleCreate" class="space-y-5">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="col-span-2">
                                <label class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1.5">Goal Name</label>
                                <input v-model="createForm.name" type="text" class="w-full bg-gray-950 border-gray-800 rounded-xl text-white focus:ring-indigo-500 focus:border-indigo-500" required placeholder="e.g. Maldives Trip">
                                <div v-if="createForm.errors.name" class="text-red-500 text-xs mt-1">{{ createForm.errors.name }}</div>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1.5">Category</label>
                                <select v-model="createForm.type" class="w-full bg-gray-950 border-gray-800 rounded-xl text-white focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="Savings">💰 Savings</option>
                                    <option value="Travel Fund">✈️ Travel Fund</option>
                                    <option value="Rent Fund">🏠 Rent Fund</option>
                                    <option value="Education">🎓 Education</option>
                                    <option value="Emergency Fund">🚨 Emergency</option>
                                    <option value="Custom">🎯 Custom</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1.5">Target Amount</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">₵</span>
                                    <input v-model="createForm.target_amount" type="number" step="0.01" class="w-full bg-gray-950 border-gray-800 rounded-xl text-white pl-8 focus:ring-indigo-500 focus:border-indigo-500" placeholder="0.00">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1.5">Target Date</label>
                                <input v-model="createForm.target_date" type="date" class="w-full bg-gray-950 border-gray-800 rounded-xl text-white focus:ring-indigo-500 focus:border-indigo-500">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1.5">Auto-split %</label>
                                <input v-model="createForm.split_percentage" type="number" step="0.01" min="0" max="100" class="w-full bg-gray-950 border-gray-800 rounded-xl text-white focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                        </div>

                        <div class="mt-4 p-4 bg-gray-950 rounded-xl border border-gray-800 flex items-start space-x-3">
                            <div class="flex items-center h-5">
                                <input v-model="createForm.is_locked" type="checkbox" class="w-5 h-5 bg-gray-900 border-gray-700 rounded text-indigo-600 focus:ring-indigo-500 focus:ring-offset-gray-950">
                            </div>
                            <div class="text-sm">
                                <label class="font-medium text-white">Smart Lock</label>
                                <p class="text-gray-500 text-xs mt-0.5">Prevent withdrawals until target amount or date is reached.</p>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-white text-black font-bold py-3.5 rounded-xl hover:bg-gray-100 transition mt-6" :disabled="createForm.processing">Create Goal</button>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background-color: #374151;
    border-radius: 10px;
}
</style>
