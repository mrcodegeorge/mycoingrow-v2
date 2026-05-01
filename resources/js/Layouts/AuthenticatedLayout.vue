<script setup>
import { ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const showingNavigationDropdown = ref(false);
const page = usePage();

const navigation = [
    { name: 'Home', href: route('dashboard'), current: () => route().current('dashboard'), icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6' },
    { name: 'Wallet', href: route('dashboard'), current: () => false, icon: 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z' }, // Placeholder for actual wallet page
    { name: 'Goals', href: route('sub-accounts.index'), current: () => route().current('sub-accounts.*'), icon: 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6' },
    { name: 'Insights', href: route('transactions.index'), current: () => route().current('transactions.*'), icon: 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z' },
    { name: 'Profile', href: route('profile.edit'), current: () => route().current('profile.edit'), icon: 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z' },
];

</script>

<template>
    <div class="min-h-screen bg-gray-950 text-gray-100 flex flex-col font-sans pb-16 md:pb-0">
        
        <!-- Desktop Sidebar / Top Nav (simplified for fintech focus) -->
        <nav class="hidden md:flex border-b border-gray-800 bg-gray-900 shadow-sm sticky top-0 z-50">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 w-full">
                <div class="flex h-16 justify-between items-center">
                    <div class="flex items-center space-x-8">
                        <Link :href="route('dashboard')" class="text-xl font-bold tracking-tighter text-white">
                            COINGROW<span class="text-indigo-500">.</span>
                        </Link>
                        
                        <div class="hidden md:flex space-x-6">
                            <Link v-for="item in navigation" :key="item.name" :href="item.href"
                                  :class="[
                                      item.current() ? 'text-indigo-400 font-semibold' : 'text-gray-400 hover:text-gray-200',
                                      'px-3 py-2 text-sm font-medium transition-colors'
                                  ]">
                                {{ item.name }}
                            </Link>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <Link :href="route('logout')" method="post" as="button" class="text-gray-400 hover:text-gray-200 text-sm font-medium">Log Out</Link>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Heading -->
        <header class="bg-gray-900 border-b border-gray-800" v-if="$slots.header">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <slot name="header" />
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-grow">
            <slot />
        </main>

        <!-- Mobile Bottom Navigation Bar -->
        <div class="md:hidden fixed bottom-0 left-0 z-50 w-full h-16 bg-gray-900 border-t border-gray-800 px-2 pb-safe">
            <div class="grid h-full w-full grid-cols-5 text-gray-400">
                <Link v-for="item in navigation" :key="item.name" :href="item.href"
                      class="inline-flex flex-col items-center justify-center font-medium transition-colors"
                      :class="item.current() ? 'text-indigo-500' : 'hover:text-gray-200'">
                    <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="item.icon"></path>
                    </svg>
                    <span class="text-[10px]">{{ item.name }}</span>
                </Link>
            </div>
        </div>
        
    </div>
</template>

<style>
/* Safe area for iOS bottom bar */
.pb-safe {
    padding-bottom: env(safe-area-inset-bottom);
}
</style>
