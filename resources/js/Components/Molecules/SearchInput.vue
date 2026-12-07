<script setup>
import { Search, X } from 'lucide-vue-next';

defineProps({
    modelValue: {
        type: String,
        default: '',
    },
    placeholder: {
        type: String,
        default: 'Cari...',
    },
});

const emit = defineEmits(['update:modelValue', 'search']);

let debounceTimer = null;
const onInput = (event) => {
    const val = event.target.value;
    emit('update:modelValue', val);
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => emit('search', val), 300);
};

const clear = () => {
    emit('update:modelValue', '');
    emit('search', '');
};
</script>

<template>
    <div class="relative w-full sm:w-64">
        <Search class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
        <input
            type="text"
            :value="modelValue"
            :placeholder="placeholder"
            @input="onInput"
            @keyup.enter="emit('search', modelValue)"
            class="block w-full rounded-lg border border-slate-200 bg-slate-50 py-1.5 pl-9 pr-8 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
        />
        <button
            v-if="modelValue"
            type="button"
            @click="clear"
            aria-label="Hapus pencarian"
            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
        >
            <X class="h-3.5 w-3.5" />
        </button>
    </div>
</template>
