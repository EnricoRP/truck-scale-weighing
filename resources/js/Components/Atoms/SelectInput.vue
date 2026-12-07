<script setup>
const props = defineProps({
    modelValue: {
        type: [String, Number, Array],
        default: '',
    },
    multiple: {
        type: Boolean,
        default: false,
    },
    size: {
        type: [Number, String],
        default: undefined,
    },
    controlSize: {
        type: String,
        default: 'md', // 'sm' | 'md'
    },
    invalid: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['update:modelValue']);

const onChange = (event) => {
    if (props.multiple) {
        const selected = Array.from(event.target.selectedOptions).map((o) => o.value);
        emit('update:modelValue', selected);
    } else {
        emit('update:modelValue', event.target.value);
    }
};
</script>

<template>
    <select
        :value="modelValue"
        :multiple="multiple"
        :size="size"
        @change="onChange"
        :class="[
            'block w-full rounded-md border bg-surface-card text-ink-strong transition-colors focus:outline-none focus:ring-2 disabled:cursor-not-allowed disabled:bg-surface-hover',
            controlSize === 'sm' ? 'px-2.5 py-1.5 text-xs' : 'px-3 py-2 text-sm',
            invalid
                ? 'border-danger focus:border-danger focus:ring-danger/20'
                : 'border-line-strong focus:border-brand focus:ring-brand/20',
        ]"
    >
        <slot />
    </select>
</template>
