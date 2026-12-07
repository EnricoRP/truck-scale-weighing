<script setup>
import AppButton from './AppButton.vue';

defineProps({
    type: {
        type: String,
        default: 'button',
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
    <AppButton :type="type" :disabled="disabled" :size="size" variant="outline">
        <slot />
    </AppButton>
</template>
