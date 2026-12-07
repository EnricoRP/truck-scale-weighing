<script setup>
defineProps({
    variant: {
        type: String,
        default: 'slate', // 'slate' | 'brand' | 'primary' | 'success' | 'warning' | 'danger' | 'indigo' | 'emerald' | 'amber' | 'rose' | 'cyan'
    },
});

const styles = {
    slate: 'bg-surface-hover text-ink border-line',
    brand: 'bg-brand-soft text-brand-ink border-brand/30',
    primary: 'bg-primary-soft text-primary-ink border-primary/30',
    success: 'bg-success-soft text-success-ink border-success/30',
    warning: 'bg-warning-soft text-warning-ink border-warning/30',
    danger: 'bg-danger-soft text-danger-ink border-danger/30',
    indigo: 'bg-brand-soft text-brand-ink border-brand/30',
    emerald: 'bg-success-soft text-success-ink border-success/30',
    amber: 'bg-warning-soft text-warning-ink border-warning/30',
    rose: 'bg-danger-soft text-danger-ink border-danger/30',
    cyan: 'bg-brand-soft text-brand-ink border-brand/30',
};
</script>

<template>
    <span
        :class="[
            'inline-flex items-center gap-1 rounded border px-2 py-0.5 text-xs font-semibold',
            styles[variant] || styles.slate,
        ]"
    >
        <slot />
    </span>
</template>
