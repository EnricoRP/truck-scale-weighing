<script setup>
import { CheckCircle2, AlertTriangle, Info } from 'lucide-vue-next';

defineProps({
    variant: {
        type: String,
        default: 'info', // 'success' | 'danger' | 'warning' | 'info'
    },
    html: {
        type: String,
        default: '',
    },
});

const styles = {
    success: 'border-success/30 bg-success-soft text-success-ink',
    danger: 'border-danger/30 bg-danger-soft text-danger-ink',
    warning: 'border-warning/40 bg-warning-soft text-warning-ink',
    info: 'border-brand/30 bg-brand-soft text-brand-ink',
};

const iconColor = {
    success: 'text-success',
    danger: 'text-danger',
    warning: 'text-warning-ink',
    info: 'text-brand',
};

const icons = {
    success: CheckCircle2,
    danger: AlertTriangle,
    warning: AlertTriangle,
    info: Info,
};
</script>

<template>
    <div
        :class="[
            'no-print flex items-center gap-2.5 rounded-md border px-4 py-2.5 text-sm font-medium',
            styles[variant] || styles.info,
        ]"
    >
        <component :is="icons[variant] || Info" :class="['h-4 w-4 shrink-0', iconColor[variant] || iconColor.info]" />
        <span v-if="html" v-html="html" />
        <slot v-else />
    </div>
</template>
