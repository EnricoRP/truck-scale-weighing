<script setup>
import { ref } from 'vue';

defineProps({
    modelValue: {
        type: String,
        default: '',
    },
    invalid: {
        type: Boolean,
        default: false,
    },
    rows: {
        type: [Number, String],
        default: 3,
    },
});

const emit = defineEmits(['update:modelValue']);
const textareaRef = ref(null);

defineExpose({
    focus: () => textareaRef.value?.focus(),
});
</script>

<template>
    <textarea
        ref="textareaRef"
        :rows="rows"
        :value="modelValue"
        @input="emit('update:modelValue', $event.target.value)"
        :class="[
            'block w-full rounded-md border bg-surface-card px-3 py-2 text-sm text-ink-strong transition-colors placeholder:text-ink-subtle focus:outline-none focus:ring-2 disabled:cursor-not-allowed disabled:bg-surface-hover',
            invalid
                ? 'border-danger focus:border-danger focus:ring-danger/20'
                : 'border-line-strong focus:border-brand focus:ring-brand/20',
        ]"
    />
</template>
