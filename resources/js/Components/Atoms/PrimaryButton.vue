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
        default: 'indigo', // 'indigo' | 'primary' | 'emerald' | 'success' | 'cyan' | 'gray'
    },
});

const variantClass = {
    indigo: 'bg-[#467fcf] hover:bg-[#316cbe] focus-visible:ring-[#467fcf] text-white shadow-sm',
    primary: 'bg-[#467fcf] hover:bg-[#316cbe] focus-visible:ring-[#467fcf] text-white shadow-sm',
    emerald: 'bg-[#5eba00] hover:bg-[#4b9400] focus-visible:ring-[#5eba00] text-white shadow-sm',
    success: 'bg-[#5eba00] hover:bg-[#4b9400] focus-visible:ring-[#5eba00] text-white shadow-sm',
    cyan: 'bg-[#17a2b8] hover:bg-[#138496] focus-visible:ring-[#17a2b8] text-white shadow-sm',
    gray: 'bg-[#868e96] hover:bg-[#727b84] focus-visible:ring-[#868e96] text-white shadow-sm',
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
