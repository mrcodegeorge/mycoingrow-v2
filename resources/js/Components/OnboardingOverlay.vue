<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { 
    Rocket, 
    Brain, 
    BarChart3, 
    ArrowRight,
    CheckCircle2
} from 'lucide-vue-next';

const step = ref(1);
const steps = [
    {
        title: "Welcome to Coingrow",
        description: "The behavioral fintech OS that helps you grow your wealth automatically.",
        icon: Rocket,
        action: "Next",
        iconColor: "text-indigo-400"
    },
    {
        title: "Smart Split OS",
        description: "Set rules to automatically distribute every deposit across your savings buckets.",
        icon: Brain,
        action: "Next",
        iconColor: "text-purple-400"
    },
    {
        title: "Financial Insights",
        description: "Track your velocity and get AI-driven insights on when you'll hit your goals.",
        icon: BarChart3,
        action: "Get Started",
        iconColor: "text-teal-400"
    }
];

const next = () => {
    if (step.value < steps.length) {
        step.value++;
    } else {
        router.post(route('onboarding.complete'), {}, {
            preserveScroll: true
        });
    }
};
</script>

<template>
    <div class="fixed inset-0 z-[200] flex items-center justify-center bg-gray-950/80 backdrop-blur-xl p-4">
        <!-- Background Glows -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
            <div class="absolute top-[20%] left-[20%] w-[40%] h-[40%] bg-indigo-600/20 rounded-full blur-[120px] animate-pulse"></div>
            <div class="absolute bottom-[20%] right-[20%] w-[40%] h-[40%] bg-indigo-500/20 rounded-full blur-[120px] animate-pulse"></div>
        </div>

        <div class="relative w-full max-w-lg bg-gray-900 border border-gray-800 rounded-[3rem] p-10 md:p-16 shadow-2xl text-center space-y-10 overflow-hidden">
            <!-- Progress Bar -->
            <div class="absolute top-0 left-0 w-full h-1.5 flex">
                <div 
                    v-for="i in steps.length" 
                    :key="i" 
                    class="h-full transition-all duration-500 ease-out"
                    :class="[i <= step ? 'bg-indigo-500' : 'bg-gray-800']"
                    :style="{ width: (100 / steps.length) + '%' }"
                ></div>
            </div>

            <Transition
                mode="out-in"
                enter-active-class="transition duration-500 ease-out"
                enter-from-class="opacity-0 translate-y-8 scale-95"
                enter-to-class="opacity-100 translate-y-0 scale-100"
                leave-active-class="transition duration-300 ease-in"
                leave-from-class="opacity-100 translate-y-0 scale-100"
                leave-to-class="opacity-0 -translate-y-8 scale-95"
            >
                <div :key="step" class="space-y-8">
                    <div class="w-24 h-24 bg-gray-800/50 rounded-[2.5rem] flex items-center justify-center mx-auto shadow-2xl border border-white/5 animate-bounce-slow backdrop-blur-sm">
                        <component 
                            :is="steps[step-1].icon" 
                            class="w-12 h-12" 
                            :class="steps[step-1].iconColor" 
                        />
                    </div>
                    
                    <div class="space-y-3">
                        <h2 class="text-3xl font-black tracking-tight text-white leading-tight">
                            {{ steps[step-1].title }}
                        </h2>
                        <p class="text-gray-400 font-medium text-lg max-w-sm mx-auto">
                            {{ steps[step-1].description }}
                        </p>
                    </div>
                </div>
            </Transition>

            <div class="pt-6">
                <button 
                    @click="next" 
                    class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-black py-5 rounded-2xl transition shadow-xl shadow-indigo-600/20 active:scale-95 transform flex items-center justify-center space-x-3"
                >
                    <span>{{ steps[step-1].action }}</span>
                    <ArrowRight v-if="step < steps.length" class="w-5 h-5" />
                    <CheckCircle2 v-else class="w-5 h-5" />
                </button>
                
                <div class="mt-6 flex justify-center space-x-2">
                    <div 
                        v-for="i in steps.length" 
                        :key="i" 
                        class="w-2 h-2 rounded-full transition-all duration-300"
                        :class="[i === step ? 'bg-indigo-500 w-6' : 'bg-gray-800']"
                    ></div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
@keyframes bounce-slow {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}
.animate-bounce-slow {
    animation: bounce-slow 3s infinite ease-in-out;
}
</style>
