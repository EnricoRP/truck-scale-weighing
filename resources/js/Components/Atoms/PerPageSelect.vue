<script setup>
defineProps({
    modelValue: {
        type: Number,
        default: 15,
    },
    options: {
        type: Array,
        default: () => [10, 15, 25, 50, 100],
    },
});

const emit = defineEmits(['update:modelValue', 'change']);

const onChange = (event) => {
    const val = Number(event.target.value);
    emit('update:modelValue', val);
    emit('change', val);
};
</script>

<template>
    <div class="flex items-center gap-2 text-xs text-ink-muted">
        <span>Baris:</span>
        <select
            :value="modelValue"
            @change="onChange"
            class="rounded border border-line bg-surface-card py-1 pl-2.5 pr-7 text-xs font-semibold text-ink focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
        >
            <option v-for="opt in options" :key="opt" :value="opt">{{ opt }}</option>
        </select>
    </div>
</template>
