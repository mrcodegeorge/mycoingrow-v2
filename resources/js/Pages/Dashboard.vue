<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DepositWizard from '@/Components/DepositWizard.vue';
import WithdrawModal from '@/Components/WithdrawModal.vue';
import GoalWithdrawModal from '@/Components/GoalWithdrawModal.vue';
import OnboardingOverlay from '@/Components/OnboardingOverlay.vue';
import { Head, usePage, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { 
    Wallet, 
    Plane, 
    AlertTriangle, 
    Home, 
    GraduationCap, 
    Target, 
    TrendingUp, 
    Trash2, 
    Lock,
    Sun,
    Moon,
    Cloud,
    Sunrise,
    Sparkles
} from 'lucide-vue-next';

const props = defineProps({
    wallet: Object,
    subAccounts: Array,
    recentTransactions: Array,
    onboardingCompleted: Boolean,
});

const page = usePage();
const user = computed(() => page.props.auth.user);

const showDepositWizard = ref(false);
const showWithdrawModal = ref(false);
const selectedSubAccount = ref(null);

const deleteGoal = (id) => {
    if (confirm('Are you sure you want to delete this goal? This cannot be undone.')) {
        router.delete(route('sub-accounts.destroy', id), {
            preserveScroll: true,
            onSuccess: () => {
                // Optional: handle success
            },
            onError: (errors) => {
                alert(Object.values(errors)[0] || 'Could not delete goal.');
            }
        });
    }
};

// Calculate AI Insights
const closestGoal = computed(() => {
    if (!props.subAccounts.length) return null;
    const withTargets = props.subAccounts.filter(s => s.target_amount > 0 && s.balance < s.target_amount);
    if (!withTargets.length) return null;
    
    // Find goal closest to completion
    return withTargets.reduce((prev, current) => {
        const prevDiff = prev.target_amount - prev.balance;
        const currDiff = current.target_amount - current.balance;
        return currDiff < prevDiff ? current : prev;
    });
});

const totalSaved = computed(() => {
    return props.subAccounts.reduce((acc, curr) => acc + curr.balance, 0);
});

const greeting = computed(() => {
    const hour = new Date().getHours();
    if (hour < 12) return 'Good morning';
    if (hour < 17) return 'Good afternoon';
    return 'Good evening';
});

const greetingIcon = computed(() => {
    const hour = new Date().getHours();
    if (hour < 12) return Sunrise;
    if (hour < 17) return Sun;
    if (hour < 20) return Cloud;
    return Moon;
});

</script>

<template>
    <Head title="Home" />

    <AuthenticatedLayout>
        <div class="px-4 py-6 md:py-10 mx-auto max-w-7xl sm:px-6 lg:px-8 space-y-8">
            
            <!-- Dynamic AI Greeting -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-white tracking-tight">{{ greeting }}, {{ user.name.split(' ')[0] }}</h1>
                    <p v-if="closestGoal" class="text-indigo-400 text-sm mt-1 flex items-center">
                        <Sparkles class="w-4 h-4 mr-1.5" />
                        You are ₵{{ (closestGoal.target_amount - closestGoal.balance).toFixed(2) }} away from your {{ closestGoal.name }} goal
                    </p>
                    <p v-else class="text-gray-400 text-sm mt-1">Ready to grow your wealth today?</p>
                </div>
                <div class="h-12 w-12 rounded-2xl bg-indigo-600/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400">
                    <component :is="greetingIcon" class="w-6 h-6 animate-pulse" />
                </div>
            </div>

            <!-- Main Wallet Card (Revolut/Apple Card style) -->
            <div class="relative bg-gradient-to-br from-gray-900 to-black rounded-3xl p-6 md:p-8 shadow-2xl border border-gray-800 overflow-hidden">
                <div class="absolute -right-10 -top-10 w-40 h-40 bg-indigo-600 rounded-full blur-3xl opacity-20"></div>
                
                <h3 class="text-gray-400 text-sm font-medium tracking-wide">TOTAL BALANCE</h3>
                <div class="flex items-baseline mt-2">
                    <span class="text-2xl text-gray-400 mr-1">₵</span>
                    <span class="text-4xl md:text-5xl font-bold text-white tracking-tighter">{{ (wallet.balance + totalSaved).toFixed(2) }}</span>
                </div>
                
                <div class="mt-8 flex space-x-4">
                    <button @click="showDepositWizard = true" class="flex-1 bg-white hover:bg-gray-100 text-black font-bold py-3 md:py-4 rounded-xl transition flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        <span>Deposit</span>
                    </button>
                    <button @click="showWithdrawModal = true" class="flex-1 bg-gray-800 hover:bg-gray-700 text-white font-bold py-3 md:py-4 rounded-xl transition flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        <span>Withdraw</span>
                    </button>
                </div>
            </div>

            <!-- Sub-Account Carousel -->
            <div>
                <div class="flex justify-between items-end mb-4 px-1">
                    <h2 class="text-lg font-semibold text-white">Your Goals</h2>
                    <a :href="route('sub-accounts.index')" class="text-sm text-indigo-400 hover:text-indigo-300">View All</a>
                </div>
                
                <div v-if="subAccounts.length === 0" class="bg-gray-900 border border-gray-800 rounded-2xl p-6 text-center text-gray-500 text-sm">
                    No savings goals yet. Start setting aside money!
                </div>
                
                <div v-else class="flex overflow-x-auto pb-4 -mx-4 px-4 space-x-4 snap-x snap-mandatory hide-scrollbar">
                    <div v-for="sub in subAccounts" :key="sub.id" 
                        @click="selectedSubAccount = sub"
                        class="snap-start shrink-0 w-64 bg-gray-900 border border-gray-800 rounded-2xl p-5 flex flex-col relative overflow-hidden group hover:border-indigo-500/50 transition cursor-pointer active:scale-95 transform">
                        <!-- Background progress -->
                        <div v-if="sub.target_amount" class="absolute bottom-0 left-0 h-1 bg-gray-800 w-full">
                            <div class="h-full bg-indigo-500 rounded-r" :style="`width: ${Math.min((sub.balance / sub.target_amount) * 100, 100)}%`"></div>
                        </div>

                        <div class="flex justify-between items-start mb-4">
                            <div class="p-2.5 bg-gray-800 rounded-xl group-hover:bg-indigo-600/20 group-hover:text-indigo-400 text-gray-400 transition-all duration-300">
                                <Plane v-if="sub.type === 'Travel Fund'" class="w-6 h-6 group-hover:animate-bounce" />
                                <AlertTriangle v-else-if="sub.type === 'Emergency Fund'" class="w-6 h-6 group-hover:animate-bounce" />
                                <Home v-else-if="sub.type === 'Rent Fund'" class="w-6 h-6 group-hover:animate-bounce" />
                                <GraduationCap v-else-if="sub.type === 'Education'" class="w-6 h-6 group-hover:animate-bounce" />
                                <Wallet v-else class="w-6 h-6 group-hover:animate-bounce" />
                            </div>
                            <div class="flex items-center space-x-2">
                                <button @click.stop="deleteGoal(sub.id)" class="opacity-0 group-hover:opacity-100 p-2 text-gray-600 hover:text-red-500 transition-all">
                                    <Trash2 class="w-4 h-4" />
                                </button>
                                <Lock v-if="sub.is_locked" class="w-4 h-4 text-red-500/70" />
                            </div>
                        </div>
                        
                        <h3 class="text-gray-400 text-sm mb-1">{{ sub.name }}</h3>
                        <div class="text-2xl font-bold text-white mb-2">₵{{ sub.balance.toFixed(2) }}</div>
                        
                        <div v-if="sub.target_amount" class="mt-auto pt-4 flex justify-between items-center text-xs text-gray-500 border-t border-gray-800">
                            <span>Target: ₵{{ sub.target_amount }}</span>
                            <span class="text-white">{{ Math.round((sub.balance / sub.target_amount) * 100) }}%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Insight Strip -->
            <div class="bg-indigo-900/30 border border-indigo-500/20 rounded-2xl p-5 flex items-center space-x-4">
                <div class="p-3 bg-indigo-500/20 rounded-full text-indigo-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                </div>
                <div>
                    <h4 class="text-white font-medium text-sm">Savings Velocity is High</h4>
                    <p class="text-indigo-200/70 text-xs mt-1">Based on current deposits, you'll hit your goals 12% faster this month.</p>
                </div>
            </div>

        </div>
    </AuthenticatedLayout>

    <!-- Onboarding Overlay -->
    <OnboardingOverlay v-if="!onboardingCompleted" />

    <DepositWizard 
        v-if="showDepositWizard" 
        :subAccounts="subAccounts"
        @close="showDepositWizard = false" 
    />
    
    <WithdrawModal
        v-if="showWithdrawModal"
        @close="showWithdrawModal = false"
    />

    <GoalWithdrawModal
        v-if="selectedSubAccount"
        :subAccount="selectedSubAccount"
        @close="selectedSubAccount = null"
    />
</template>

<style scoped>
.hide-scrollbar::-webkit-scrollbar {
    display: none;
}
.hide-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>
