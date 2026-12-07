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
            'block w-full rounded-lg border bg-white px-3.5 py-2 text-sm text-slate-900 shadow-sm transition-colors placeholder:text-slate-400 focus:outline-none focus:ring-2 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-500 read-only:bg-slate-50 read-only:text-slate-600',
            invalid
                ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20'
                : 'border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/20',
        ]"
    />
</template>
