<script setup>
import { onMounted, ref } from 'vue';

const model = defineModel({
    type: String,
    required: true,
});

const input = ref(null);

onMounted(() => {
    if (input.value.hasAttribute('autofocus')) {
        input.value.focus();
    }
});

defineExpose({ focus: () => input.value.focus() });
</script>

<template>
    <input
        class="rounded-xl border-gray-800 bg-gray-950 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition-all placeholder:text-gray-600"
        v-model="model"
        ref="input"
    />
</template>
