<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Register" />

        <div class="mb-10 text-center lg:text-left">
            <h1 class="text-3xl font-black mb-3">Get Started</h1>
            <p class="text-gray-500 text-sm font-medium">Join 12,000+ users saving with intelligence.</p>
        </div>

        <form @submit.prevent="submit" class="space-y-6">
            <div>
                <InputLabel for="name" value="Full Name" class="mb-2 text-xs uppercase tracking-widest font-black" />
                <TextInput
                    id="name"
                    type="text"
                    class="block w-full py-4 px-5 text-lg"
                    v-model="form.name"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="George Boakye"
                />
                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div>
                <InputLabel for="email" value="Email Address" class="mb-2 text-xs uppercase tracking-widest font-black" />
                <TextInput
                    id="email"
                    type="email"
                    class="block w-full py-4 px-5 text-lg"
                    v-model="form.email"
                    required
                    autocomplete="username"
                    placeholder="name@example.com"
                />
                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <InputLabel for="password" value="Password" class="mb-2 text-xs uppercase tracking-widest font-black" />
                    <TextInput
                        id="password"
                        type="password"
                        class="block w-full py-4 px-5 text-lg"
                        v-model="form.password"
                        required
                        autocomplete="new-password"
                        placeholder="••••••••"
                    />
                </div>
                <div>
                    <InputLabel for="password_confirmation" value="Confirm" class="mb-2 text-xs uppercase tracking-widest font-black" />
                    <TextInput
                        id="password_confirmation"
                        type="password"
                        class="block w-full py-4 px-5 text-lg"
                        v-model="form.password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="••••••••"
                    />
                </div>
                <div class="sm:col-span-2">
                    <InputError class="mt-2" :message="form.errors.password" />
                    <InputError class="mt-2" :message="form.errors.password_confirmation" />
                </div>
            </div>

            <PrimaryButton
                class="w-full py-5 text-base"
                :class="{ 'opacity-25': form.processing }"
                :disabled="form.processing"
            >
                Create Free Account
            </PrimaryButton>

            <div class="text-center pt-4">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-widest">
                    Already a member? 
                    <Link :href="route('login')" class="text-indigo-400 hover:text-indigo-300 ml-1 transition">Secure Login</Link>
                </p>
            </div>
        </form>
    </GuestLayout>
</template>
