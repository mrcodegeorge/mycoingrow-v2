<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Log in" />

        <div class="mb-10 text-center lg:text-left">
            <h1 class="text-3xl font-black mb-3">Welcome Back</h1>
            <p class="text-gray-500 text-sm font-medium">Continue your wealth-building journey.</p>
        </div>

        <div v-if="status" class="mb-6 p-4 bg-green-500/10 border border-green-500/20 text-green-500 text-sm rounded-2xl">
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="space-y-6">
            <div>
                <InputLabel for="email" value="Email Address" class="mb-2 text-xs uppercase tracking-widest font-black" />
                <TextInput
                    id="email"
                    type="email"
                    class="block w-full py-4 px-5 text-lg"
                    v-model="form.email"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="name@example.com"
                />
                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div>
                <div class="flex justify-between items-center mb-2">
                    <InputLabel for="password" value="Password" class="text-xs uppercase tracking-widest font-black" />
                    <Link
                        v-if="canResetPassword"
                        :href="route('password.request')"
                        class="text-[10px] font-black uppercase tracking-widest text-indigo-400 hover:text-indigo-300 transition"
                    >
                        Forgot Password?
                    </Link>
                </div>
                <TextInput
                    id="password"
                    type="password"
                    class="block w-full py-4 px-5 text-lg"
                    v-model="form.password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                />
                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center cursor-pointer group">
                    <Checkbox name="remember" v-model:checked="form.remember" />
                    <span class="ms-2 text-xs font-bold text-gray-500 group-hover:text-gray-400 transition">Stay logged in</span>
                </label>
            </div>

            <PrimaryButton
                class="w-full py-5 text-base"
                :class="{ 'opacity-25': form.processing }"
                :disabled="form.processing"
            >
                Secure Login
            </PrimaryButton>

            <div class="text-center pt-4">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-widest">
                    New to Coingrow? 
                    <Link :href="route('register')" class="text-indigo-400 hover:text-indigo-300 ml-1 transition">Create Account</Link>
                </p>
            </div>
        </form>
    </GuestLayout>
</template>
