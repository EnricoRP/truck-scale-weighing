<script setup>
defineProps({
    forId: {
        type: String,
        default: undefined,
    },
    value: {
        type: String,
        default: '',
    },
    required: {
        type: Boolean,
        default: false,
    },
});
</script>

<template>
    <label :for="forId" class="block text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
        <span v-if="value">{{ value }}</span>
        <slot v-else />
        <span v-if="required" class="text-danger ml-0.5">*</span>
    </label>
</template>
