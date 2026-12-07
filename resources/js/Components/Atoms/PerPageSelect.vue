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
    <div class="flex items-center gap-2 text-xs text-slate-600">
        <span>Baris:</span>
        <select
            :value="modelValue"
            @change="onChange"
            class="rounded-lg border border-slate-200 bg-white py-1 pl-2.5 pr-7 text-xs font-semibold text-slate-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
        >
            <option v-for="opt in options" :key="opt" :value="opt">{{ opt }}</option>
        </select>
    </div>
</template>
