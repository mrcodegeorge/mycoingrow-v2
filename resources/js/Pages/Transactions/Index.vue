<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
    transactions: Object,
    filters: Object,
});

const filterType = ref(props.filters.type || '');
const filterAccountType = ref(props.filters.account_type || '');

watch([filterType, filterAccountType], () => {
    router.get(route('transactions.index'), {
        type: filterType.value,
        account_type: filterAccountType.value,
    }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
});

</script>

<template>
    <Head title="Insights & Ledger" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-bold tracking-tight text-white">
                Insights & Activity
            </h2>
        </template>

        <div class="px-4 py-6 md:py-10 mx-auto max-w-4xl sm:px-6 lg:px-8 space-y-8">
            
            <div class="flex space-x-4 mb-6 bg-gray-900 p-2 rounded-2xl border border-gray-800">
                <select v-model="filterType" class="bg-gray-950 text-white border-none focus:ring-0 rounded-xl text-sm flex-1">
                    <option value="">All Types</option>
                    <option value="DEPOSIT">Deposits</option>
                    <option value="WITHDRAWAL">Withdrawals</option>
                    <option value="AUTO-SPLIT">Smart Splits</option>
                </select>
                <div class="w-px bg-gray-800"></div>
                <select v-model="filterAccountType" class="bg-gray-950 text-white border-none focus:ring-0 rounded-xl text-sm flex-1">
                    <option value="">All Accounts</option>
                    <option value="MAIN">Main Wallet</option>
                    <option value="SUB">Goals</option>
                </select>
            </div>

            <!-- Timeline Feed -->
            <div class="relative">
                <!-- Timeline Line -->
                <div class="absolute left-6 top-0 bottom-0 w-px bg-gray-800"></div>

                <div class="space-y-6">
                    <div v-for="tx in transactions.data" :key="tx.id" class="relative pl-16 pr-4">
                        <!-- Icon -->
                        <div class="absolute left-2.5 top-1 w-7 h-7 rounded-full flex items-center justify-center ring-4 ring-gray-950 z-10"
                            :class="{
                                'bg-green-500/20 text-green-500': tx.type === 'DEPOSIT',
                                'bg-blue-500/20 text-blue-500': tx.type === 'AUTO-SPLIT',
                                'bg-red-500/20 text-red-500': tx.type === 'WITHDRAWAL',
                                'bg-gray-500/20 text-gray-500': !['DEPOSIT','AUTO-SPLIT','WITHDRAWAL'].includes(tx.type)
                            }">
                            <svg v-if="tx.type === 'DEPOSIT'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                            <svg v-else-if="tx.type === 'WITHDRAWAL'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                            <svg v-else-if="tx.type === 'AUTO-SPLIT'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                            <div v-else class="w-2 h-2 rounded-full bg-current"></div>
                        </div>

                        <!-- Card -->
                        <div class="bg-gray-900 border border-gray-800 rounded-2xl p-4 hover:border-gray-700 transition">
                            <div class="flex justify-between items-start mb-1">
                                <span class="text-xs font-semibold uppercase tracking-wider"
                                    :class="{
                                        'text-green-400': tx.type === 'DEPOSIT',
                                        'text-blue-400': tx.type === 'AUTO-SPLIT',
                                        'text-red-400': tx.type === 'WITHDRAWAL'
                                    }">
                                    {{ tx.type }}
                                </span>
                                <span class="text-xs text-gray-500">{{ new Date(tx.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}) }}</span>
                            </div>

                            <div class="flex justify-between items-end">
                                <div>
                                    <h4 class="text-white font-medium text-sm">{{ tx.description }}</h4>
                                    <p class="text-gray-500 text-xs mt-1">{{ tx.account_type }} • {{ new Date(tx.created_at).toLocaleDateString() }}</p>
                                </div>
                                <div class="text-right">
                                    <div class="text-lg font-bold" :class="tx.amount > 0 ? 'text-white' : 'text-white'">
                                        {{ tx.amount > 0 ? '+' : '' }}₵{{ Math.abs(tx.amount).toFixed(2) }}
                                    </div>
                                    <div class="text-gray-600 text-xs mt-0.5">Balance: ₵{{ tx.balance_after }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div v-if="transactions.data.length === 0" class="pl-16 text-gray-500 py-10">
                        No activity found.
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-8 flex justify-center" v-if="transactions.total > 0">
                <div class="flex space-x-1 bg-gray-900 p-1 rounded-xl border border-gray-800">
                    <button @click="router.get(link.url)" v-for="(link, i) in transactions.links" :key="i" v-html="link.label"
                        class="px-4 py-2 rounded-lg text-sm font-medium transition"
                        :class="[
                            link.active ? 'bg-indigo-600 text-white shadow-md' : 'text-gray-400 hover:text-white hover:bg-gray-800',
                            !link.url ? 'opacity-30 cursor-not-allowed hover:bg-transparent hover:text-gray-400' : ''
                        ]"
                        :disabled="!link.url">
                    </button>
                </div>
            </div>

        </div>
    </AuthenticatedLayout>
</template>
