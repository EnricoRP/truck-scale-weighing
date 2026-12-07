<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    href: {
        type: String,
        default: null,
    },
    type: {
        type: String,
        default: 'button',
    },
    variant: {
        type: String,
        default: 'primary', // 'primary' | 'success' | 'brand' | 'secondary' | 'warning' | 'danger' | 'outline' | 'outline-warning' | 'outline-danger' | 'outline-brand'
    },
    size: {
        type: String,
        default: 'md', // 'xs' | 'sm' | 'md'
    },
    processing: {
        type: Boolean,
        default: false,
    },
    disabled: {
        type: Boolean,
        default: false,
    },
});

const variantClasses = {
    primary: 'bg-primary text-white border border-primary hover:bg-primary-hover focus-visible:ring-primary',
    success: 'bg-success text-white border border-success hover:bg-success-hover focus-visible:ring-success',
    brand: 'bg-brand text-white border border-brand hover:bg-brand-hover focus-visible:ring-brand',
    secondary: 'bg-secondary text-white border border-secondary hover:bg-secondary-hover focus-visible:ring-secondary',
    warning: 'bg-warning text-white border border-warning hover:bg-warning-hover focus-visible:ring-warning',
    danger: 'bg-danger text-white border border-danger hover:bg-danger-hover focus-visible:ring-danger',
    outline: 'bg-surface-card text-ink border border-line-strong hover:bg-surface-subtle focus-visible:ring-brand',
    'outline-warning': 'bg-surface-card text-warning-ink border border-warning hover:bg-warning-soft focus-visible:ring-warning',
    'outline-danger': 'bg-surface-card text-danger border border-danger hover:bg-danger-soft focus-visible:ring-danger',
    'outline-brand': 'bg-brand-soft text-brand-ink border border-brand/30 hover:bg-brand/15 focus-visible:ring-brand',
    link: 'bg-transparent border-0 text-brand hover:text-brand-hover hover:underline !p-0',
    'link-ink': 'bg-transparent border-0 text-ink hover:text-brand !p-0',
};

const sizeClasses = {
    xs: 'px-2.5 py-1 text-xs rounded',
    sm: 'px-3 py-1.5 text-xs rounded',
    md: 'px-4 py-2 text-sm rounded-md',
};
</script>

<template>
    <Link
        v-if="href"
        :href="href"
        :class="[
            'inline-flex items-center justify-center gap-1.5 font-semibold whitespace-nowrap transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2',
            sizeClasses[size] || sizeClasses.md,
            variantClasses[variant] || variantClasses.primary,
            disabled ? 'pointer-events-none opacity-50' : '',
        ]"
    >
        <slot />
    </Link>

    <button
        v-else
        :type="type"
        :disabled="disabled || processing"
        :class="[
            'inline-flex items-center justify-center gap-1.5 font-semibold whitespace-nowrap transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50',
            sizeClasses[size] || sizeClasses.md,
            variantClasses[variant] || variantClasses.primary,
        ]"
    >
        <svg v-if="processing" class="h-3.5 w-3.5 animate-spin" viewBox="0 0 24 24" fill="none">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
        </svg>
        <slot />
    </button>
</template>
