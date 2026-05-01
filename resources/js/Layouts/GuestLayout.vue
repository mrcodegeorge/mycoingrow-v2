<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="min-h-screen bg-gray-950 text-white font-sans selection:bg-indigo-500/30 flex overflow-hidden relative">
        <!-- Visual Sidebar (Hidden on Mobile) -->
        <div class="hidden lg:flex lg:w-1/2 bg-gray-900 relative items-center justify-center p-12 overflow-hidden border-r border-gray-800">
            <!-- Background Glows -->
            <div class="absolute -top-[10%] -left-[10%] w-[60%] h-[60%] bg-indigo-600/10 rounded-full blur-[120px]"></div>
            <div class="absolute -bottom-[10%] -right-[10%] w-[60%] h-[60%] bg-indigo-500/10 rounded-full blur-[120px]"></div>
            
            <div class="relative z-10 max-w-lg space-y-8">
                <div class="inline-flex items-center px-4 py-2 bg-indigo-500/10 border border-indigo-500/20 rounded-full text-indigo-400 text-xs font-bold tracking-widest uppercase">
                    Coingrow Fintech OS
                </div>
                <h2 class="text-5xl font-black tracking-tight leading-[1.1]">
                    Master your <span class="text-gray-500 italic">financial</span> future today.
                </h2>
                <div class="space-y-6">
                    <div v-for="item in ['Smart Goal Tracking', 'Automated Deposit Splitting', 'Real-time Analytics']" :key="item" class="flex items-center space-x-4">
                        <div class="w-6 h-6 rounded-full bg-indigo-600/20 flex items-center justify-center text-indigo-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <span class="text-gray-400 font-medium">{{ item }}</span>
                    </div>
                </div>
            </div>

            <!-- Floating Abstract Card -->
            <div class="absolute bottom-12 right-12 w-64 h-40 bg-gray-800 border border-gray-700 rounded-3xl p-6 shadow-2xl transform rotate-3 blur-[0.5px] opacity-40">
                <div class="w-12 h-2 bg-gray-700 rounded-full mb-4"></div>
                <div class="w-24 h-4 bg-gray-700 rounded-full mb-8"></div>
                <div class="flex justify-between">
                    <div class="w-12 h-12 bg-indigo-600/20 rounded-xl"></div>
                    <div class="w-12 h-12 bg-indigo-600/20 rounded-xl"></div>
                </div>
            </div>
        </div>

        <!-- Form Section -->
        <div class="w-full lg:w-1/2 flex flex-col items-center justify-center p-6 md:p-12 relative overflow-y-auto">
            <!-- Background Glow for Mobile -->
            <div class="lg:hidden absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
                <div class="absolute -top-[10%] -left-[10%] w-[80%] h-[80%] bg-indigo-600/10 rounded-full blur-[120px]"></div>
            </div>

            <div class="w-full max-w-md relative z-10">
                <div class="text-center lg:text-left mb-12">
                    <Link href="/" class="text-3xl font-black tracking-tighter">
                        COINGROW<span class="text-indigo-500">.</span>
                    </Link>
                </div>

                <div class="bg-gray-900 lg:bg-transparent border border-gray-800 lg:border-none rounded-[2rem] lg:rounded-none p-8 lg:p-0 shadow-2xl lg:shadow-none">
                    <slot />
                </div>
                
                <div class="mt-12 text-center lg:text-left text-gray-600 text-[10px] font-bold uppercase tracking-widest">
                    &copy; 2026 Coingrow. Secure & Encrypted.
                </div>
            </div>
        </div>
    </div>
</template>
