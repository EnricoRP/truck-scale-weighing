<script setup>
import AppButton from './AppButton.vue';

defineProps({
    type: {
        type: String,
        default: 'button',
    },
    processing: {
        type: Boolean,
        default: false,
    },
    disabled: {
        type: Boolean,
        default: false,
    },
    size: {
        type: String,
        default: 'md',
    },
});
</script>

<template>
    <AppButton :type="type" :processing="processing" :disabled="disabled" :size="size" variant="danger">
        <slot />
    </AppButton>
</template>
