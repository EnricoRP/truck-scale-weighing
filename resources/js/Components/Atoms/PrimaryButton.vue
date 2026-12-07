<script setup>
defineProps({
    type: {
        type: String,
        default: 'button',
    },
    processing: {
        type: Boolean,
        default: false,
    },
    disabled: {
        type: Boolean,
        default: false,
    },
    variant: {
        type: String,
        default: 'indigo', // 'indigo' | 'emerald' | 'cyan'
    },
});

const variantClass = {
    indigo: 'bg-indigo-600 hover:bg-indigo-700 focus-visible:ring-indigo-500 text-white shadow-sm shadow-indigo-600/20',
    emerald: 'bg-emerald-600 hover:bg-emerald-700 focus-visible:ring-emerald-500 text-white shadow-sm shadow-emerald-600/20',
    cyan: 'bg-cyan-600 hover:bg-cyan-700 focus-visible:ring-cyan-500 text-white shadow-sm shadow-cyan-600/20',
};
</script>

<template>
    <button
        :type="type"
        :disabled="disabled || processing"
        :class="[
            'inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold transition-all duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50',
            variantClass[variant] || variantClass.indigo,
        ]"
    >
        <svg v-if="processing" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
        </svg>
        <slot />
    </button>
</template>
