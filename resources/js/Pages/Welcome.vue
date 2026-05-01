<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});
</script>

<template>
    <Head title="Premium Digital Wallet" />
    <div class="min-h-screen bg-gray-950 text-white font-sans selection:bg-indigo-500/30 overflow-hidden relative">
        <!-- Background Elements -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
            <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] bg-indigo-600/10 rounded-full blur-[120px]"></div>
            <div class="absolute top-[20%] -right-[10%] w-[30%] h-[30%] bg-indigo-500/10 rounded-full blur-[100px]"></div>
            <div class="absolute -bottom-[10%] left-[20%] w-[50%] h-[50%] bg-indigo-700/5 rounded-full blur-[120px]"></div>
        </div>

        <nav class="relative z-10 px-6 py-8 mx-auto max-w-7xl flex justify-between items-center">
            <div class="text-2xl font-black tracking-tighter">
                COINGROW<span class="text-indigo-500">.</span>
            </div>
            
            <div v-if="canLogin" class="flex items-center space-x-6">
                <Link v-if="$page.props.auth.user" :href="route('dashboard')" class="text-sm font-medium text-gray-400 hover:text-white transition">Dashboard</Link>
                <template v-else>
                    <Link :href="route('login')" class="text-sm font-medium text-gray-400 hover:text-white transition">Log in</Link>
                    <Link v-if="canRegister" :href="route('register')" class="px-5 py-2.5 bg-white text-black text-sm font-bold rounded-xl hover:bg-gray-200 transition">Get Started</Link>
                </template>
            </div>
        </nav>

        <main class="relative z-10 mx-auto max-w-7xl px-6 pt-20 pb-32">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="space-y-8">
                    <div class="inline-flex items-center px-4 py-2 bg-indigo-500/10 border border-indigo-500/20 rounded-full text-indigo-400 text-xs font-bold tracking-widest uppercase">
                        Introducing Coingrow 2.0
                    </div>
                    
                    <h1 class="text-6xl md:text-7xl font-black tracking-tight leading-[0.9]">
                        GROW YOUR WEALTH <span class="text-gray-500">AUTOMATICALLY.</span>
                    </h1>
                    
                    <p class="text-xl text-gray-400 max-w-lg leading-relaxed">
                        The first behavioral fintech OS that uses goal intelligence to split your deposits and hit your targets faster.
                    </p>

                    <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4 pt-4">
                        <Link :href="route('register')" class="px-8 py-4 bg-indigo-600 hover:bg-indigo-500 text-white font-black rounded-2xl transition shadow-xl shadow-indigo-600/20 text-center">Open Free Account</Link>
                        <a href="#features" class="px-8 py-4 bg-gray-900 hover:bg-gray-800 text-white font-black rounded-2xl border border-gray-800 transition text-center">See How It Works</a>
                    </div>

                    <div class="flex items-center space-x-8 pt-10">
                        <div class="flex -space-x-4">
                            <div v-for="i in 4" :key="i" class="w-10 h-10 rounded-full border-2 border-gray-950 bg-gray-800 flex items-center justify-center text-xs overflow-hidden">
                                <img :src="`https://api.dicebear.com/7.x/avataaars/svg?seed=${i}`" />
                            </div>
                        </div>
                        <div class="text-sm text-gray-500">
                            <span class="text-white font-bold">12,000+</span> users growing assets
                        </div>
                    </div>
                </div>

                <div class="relative hidden lg:block">
                    <!-- Dashboard Mockup Card -->
                    <div class="bg-gray-900 border border-gray-800 rounded-[2.5rem] p-8 shadow-2xl transform rotate-2 hover:rotate-0 transition duration-700">
                        <div class="flex justify-between items-center mb-10">
                            <div class="space-y-1">
                                <div class="text-xs text-gray-500 uppercase tracking-widest font-bold">Total Balance</div>
                                <div class="text-4xl font-black">₵124,500.00</div>
                            </div>
                            <div class="w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div v-for="(goal, i) in ['Travel', 'Emergency', 'Rent']" :key="goal" class="bg-gray-950/50 border border-gray-800 rounded-2xl p-4 flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <div class="w-10 h-10 bg-gray-800 rounded-xl flex items-center justify-center text-indigo-400">
                                        <PlaneIcon v-if="i === 0" class="w-5 h-5" />
                                        <ShieldCheckIcon v-else-if="i === 1" class="w-5 h-5 text-amber-500" />
                                        <ZapIcon v-else class="w-5 h-5 text-teal-400" />
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold">{{ goal }} Goal</div>
                                        <div class="text-[10px] text-gray-500">75% Completed</div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-sm font-bold text-indigo-400">+20% Split</div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-10 p-4 bg-indigo-600 rounded-2xl text-center font-bold text-sm">
                            Deposit Processed: +₵5,000.00
                        </div>
                    </div>
                    
                    <!-- Decorative Floating Elements -->
                    <div class="absolute -bottom-10 -left-10 bg-gray-900 border border-gray-800 p-6 rounded-3xl shadow-xl transform -rotate-6">
                        <div class="text-xs text-indigo-400 font-bold mb-1">Savings Velocity</div>
                        <div class="text-2xl font-black">12.5% ↑</div>
                    </div>
                </div>
            </div>
        </main>
        
        <section id="features" class="relative z-10 bg-gray-900/50 border-y border-gray-900 py-32">
            <div class="mx-auto max-w-7xl px-6">
                <div class="text-center mb-20 space-y-4">
                    <h2 class="text-4xl font-black tracking-tight">WHY COINGROW?</h2>
                    <p class="text-gray-400 max-w-2xl mx-auto italic">Traditional banking is static. Coingrow is behavioral.</p>
                </div>

                <div class="grid md:grid-cols-3 gap-12">
                    <div v-for="f in features" :key="f.title" class="space-y-4 p-8 bg-gray-950 border border-gray-900 rounded-[2rem] hover:border-indigo-500/50 transition cursor-default group">
                        <div class="w-14 h-14 bg-indigo-500/10 rounded-2xl flex items-center justify-center text-indigo-500 group-hover:scale-110 transition duration-300">
                             <component :is="f.icon" class="w-6 h-6" />
                        </div>
                        <h3 class="text-xl font-bold">{{ f.title }}</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">{{ f.desc }}</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>

<script>
import { 
    TargetIcon, 
    ZapIcon, 
    ShieldCheckIcon,
    PlaneIcon
} from 'lucide-vue-next';

export default {
    data() {
        return {
            features: [
                { title: 'Goal Intelligence', desc: 'Every account is goal-aware. We calculate velocity and risk levels automatically.', icon: TargetIcon },
                { title: 'Smart Splits', desc: 'No more manual transfers. We split your deposits instantly based on your rules.', icon: ZapIcon },
                { title: 'Military-Grade', desc: 'Encrypted ledger, biometric auth ready, and immutable transaction history.', icon: ShieldCheckIcon },
            ]
        }
    },
    components: { TargetIcon, ZapIcon, ShieldCheckIcon, PlaneIcon, AlertTriangle: () => import('lucide-vue-next').then(m => m.AlertTriangle), Home: () => import('lucide-vue-next').then(m => m.Home) }
}
</script>
