<script setup>
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import Modal from '@/Components/Modal.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { useForm } from '@inertiajs/vue3';
import { nextTick, ref } from 'vue';

const confirmingUserDeletion = ref(false);
const passwordInput = ref(null);

const form = useForm({
    password: '',
});

const confirmUserDeletion = () => {
    confirmingUserDeletion.value = true;

    nextTick(() => passwordInput.value.focus());
};

const deleteUser = () => {
    form.delete(route('profile.destroy'), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
        onError: () => passwordInput.value.focus(),
        onFinish: () => form.reset(),
    });
};

const closeModal = () => {
    confirmingUserDeletion.value = false;

    form.clearErrors();
    form.reset();
};
</script>

<template>
    <section class="space-y-6">
        <header>
            <h2 class="text-xl font-bold text-red-500">
                Delete Account
            </h2>

            <p class="mt-1 text-sm text-gray-500 italic">
                Once your account is deleted, all of its resources and data will
                be permanently deleted.
            </p>
        </header>

        <DangerButton @click="confirmUserDeletion" class="px-8">Terminate Account</DangerButton>

        <Modal :show="confirmingUserDeletion" @close="closeModal">
            <div class="p-8">
                <h2 class="text-2xl font-black text-white">
                    Confirm Deletion
                </h2>

                <p class="mt-4 text-sm text-gray-400 leading-relaxed">
                    This action is irreversible. All your buckets, transaction history, and savings data will be wiped. Please enter your password to confirm.
                </p>

                <div class="mt-8">
                    <InputLabel
                        for="password"
                        value="Confirm Password"
                        class="mb-2"
                    />

                    <TextInput
                        id="password"
                        ref="passwordInput"
                        v-model="form.password"
                        type="password"
                        class="block w-full"
                        placeholder="••••••••"
                        @keyup.enter="deleteUser"
                    />

                    <InputError :message="form.errors.password" class="mt-2" />
                </div>

                <div class="mt-10 flex justify-end space-x-4">
                    <SecondaryButton @click="closeModal" class="px-6">
                        Cancel
                    </SecondaryButton>

                    <DangerButton
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                        @click="deleteUser"
                        class="px-6"
                    >
                        Delete Permanently
                    </DangerButton>
                </div>
            </div>
        </Modal>
    </section>
</template>
