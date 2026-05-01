<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});
</script>

<template>
    <Head title="Profile Settings" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-black tracking-tight text-white">
                Account Settings
            </h2>
        </template>

        <div class="py-12 px-4 md:px-0">
            <div class="mx-auto max-w-4xl space-y-8">
                <div class="bg-gray-900 border border-gray-800 rounded-[2rem] p-8 md:p-10 shadow-2xl overflow-hidden relative">
                    <div class="absolute top-0 left-0 w-full h-1 bg-indigo-600"></div>
                    <UpdateProfileInformationForm
                        :must-verify-email="mustVerifyEmail"
                        :status="status"
                        class="max-w-xl"
                    />
                </div>

                <div class="bg-gray-900 border border-gray-800 rounded-[2rem] p-8 md:p-10 shadow-2xl overflow-hidden relative">
                    <div class="absolute top-0 left-0 w-full h-1 bg-indigo-600"></div>
                    <UpdatePasswordForm class="max-w-xl" />
                </div>

                <div class="bg-red-950/20 border border-red-500/20 rounded-[2rem] p-8 md:p-10 shadow-2xl overflow-hidden relative">
                    <div class="absolute top-0 left-0 w-full h-1 bg-red-600"></div>
                    <DeleteUserForm class="max-w-xl" />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
