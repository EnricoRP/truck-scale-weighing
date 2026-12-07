<script setup>
defineProps({
    value: {
        type: [String, Number],
        required: true,
    },
    label: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <div class="flex h-full flex-col items-center justify-center rounded-md border border-line bg-surface-card px-3 py-4 text-center">
        <div class="text-2xl font-bold text-ink tabular-nums sm:text-3xl">
            {{ value }}
        </div>
        <div class="mt-1 text-xs text-ink-muted">
            {{ label }}
        </div>
    </div>
</template>
