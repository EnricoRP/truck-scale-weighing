<script setup>
import { ref } from 'vue';

defineProps({
    modelValue: {
        type: [String, Number],
        default: '',
    },
    invalid: {
        type: Boolean,
        default: false,
    },
    controlSize: {
        type: String,
        default: 'md', // 'sm' | 'md'
    },
});

const emit = defineEmits(['update:modelValue']);
const inputRef = ref(null);

defineExpose({
    focus: () => inputRef.value?.focus(),
});
</script>

<template>
    <input
        ref="inputRef"
        :value="modelValue"
        @input="emit('update:modelValue', $event.target.value)"
        :class="[
            'block w-full rounded-md border bg-surface-card text-ink-strong transition-colors placeholder:text-ink-subtle focus:outline-none focus:ring-2 disabled:cursor-not-allowed disabled:bg-surface-hover disabled:text-ink-muted read-only:bg-surface-subtle read-only:text-ink-muted',
            controlSize === 'sm' ? 'px-2.5 py-1.5 text-xs' : 'px-3 py-2 text-sm',
            invalid
                ? 'border-danger focus:border-danger focus:ring-danger/20'
                : 'border-line-strong focus:border-brand focus:ring-brand/20',
        ]"
    />
</template>
