<script setup>
import AppButton from './AppButton.vue';

const props = defineProps({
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
    variant: {
        type: String,
        default: 'primary', // 'primary' | 'indigo' | 'success' | 'emerald' | 'brand' | 'cyan' | 'gray'
    },
    size: {
        type: String,
        default: 'md',
    },
});

const aliasMap = {
    indigo: 'primary',
    emerald: 'success',
    cyan: 'brand',
    gray: 'secondary',
};
</script>

<template>
    <AppButton
        :type="type"
        :processing="processing"
        :disabled="disabled"
        :variant="aliasMap[props.variant] || props.variant"
        :size="size"
    >
        <slot />
    </AppButton>
</template>
