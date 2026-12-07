<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { ChevronDown, Search, X } from 'lucide-vue-next';

const props = defineProps({
    modelValue: {
        type: [String, Number, null],
        default: '',
    },
    options: {
        type: Array,
        default: () => [], // [{ value: 'C-0001', label: 'PT ABC' }]
    },
    placeholder: {
        type: String,
        default: 'Pilih...',
    },
    invalid: {
        type: Boolean,
        default: false,
    },
    disabled: {
        type: Boolean,
        default: false,
    },
    allowClear: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['update:modelValue', 'change']);

const isOpen = ref(false);
const query = ref('');
const wrapperRef = ref(null);
const searchRef = ref(null);

const selectedOption = computed(() =>
    props.options.find((opt) => String(opt.value) === String(props.modelValue))
);

const filteredOptions = computed(() => {
    const q = query.value.trim().toLowerCase();
    if (!q) return props.options;
    return props.options.filter((opt) =>
        String(opt.label).toLowerCase().includes(q) || String(opt.value).toLowerCase().includes(q)
    );
});

const toggleOpen = () => {
    if (props.disabled) return;
    isOpen.value = !isOpen.value;
    if (isOpen.value) {
        query.value = '';
        setTimeout(() => searchRef.value?.focus(), 20);
    }
};

const selectOption = (val) => {
    emit('update:modelValue', val);
    emit('change', val);
    isOpen.value = false;
};

const handleClickOutside = (e) => {
    if (wrapperRef.value && !wrapperRef.value.contains(e.target)) {
        isOpen.value = false;
    }
};

watch(() => props.disabled, (d) => {
    if (d) isOpen.value = false;
});

onMounted(() => document.addEventListener('click', handleClickOutside));
onUnmounted(() => document.removeEventListener('click', handleClickOutside));
</script>

<template>
    <div ref="wrapperRef" class="relative">
        <button
            type="button"
            :disabled="disabled"
            @click="toggleOpen"
            :class="[
                'flex w-full items-center justify-between rounded-lg border bg-white px-3.5 py-2 text-left text-sm shadow-sm transition-colors focus:outline-none focus:ring-2 disabled:cursor-not-allowed disabled:bg-slate-100',
                invalid
                    ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20'
                    : 'border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/20',
            ]"
        >
            <span :class="selectedOption ? 'text-slate-900 font-medium truncate' : 'text-slate-400 truncate'">
                {{ selectedOption ? selectedOption.label : placeholder }}
            </span>
            <span class="flex items-center gap-1 ml-2 shrink-0">
                <X
                    v-if="allowClear && selectedOption && !disabled"
                    class="h-3.5 w-3.5 text-slate-400 hover:text-slate-700"
                    @click.stop="selectOption('')"
                />
                <ChevronDown class="h-4 w-4 text-slate-400 transition-transform" :class="{ 'rotate-180': isOpen }" />
            </span>
        </button>

        <div
            v-if="isOpen"
            class="absolute z-40 mt-1.5 w-full rounded-xl border border-slate-200 bg-white shadow-lg ring-1 ring-black/5"
        >
            <div class="border-b border-slate-100 p-2">
                <div class="relative">
                    <Search class="pointer-events-none absolute left-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" />
                    <input
                        ref="searchRef"
                        v-model="query"
                        type="text"
                        placeholder="Ketik untuk mencari..."
                        class="block w-full rounded-md border border-slate-200 bg-slate-50 py-1.5 pl-8 pr-2.5 text-xs text-slate-800 focus:border-indigo-500 focus:bg-white focus:outline-none"
                    />
                </div>
            </div>
            <ul class="max-h-56 overflow-y-auto py-1 text-sm">
                <li
                    v-if="filteredOptions.length === 0"
                    class="px-3.5 py-2 text-xs text-slate-400 text-center"
                >
                    Tidak ada hasil cocok
                </li>
                <li
                    v-for="opt in filteredOptions"
                    :key="opt.value"
                    @click="selectOption(opt.value)"
                    :class="[
                        'cursor-pointer px-3.5 py-2 text-sm transition-colors',
                        String(opt.value) === String(modelValue)
                            ? 'bg-indigo-50 font-semibold text-indigo-700'
                            : 'text-slate-700 hover:bg-slate-100',
                    ]"
                >
                    {{ opt.label }}
                </li>
            </ul>
        </div>
    </div>
</template>
