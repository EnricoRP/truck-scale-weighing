<script setup>
defineProps({
    variant: {
        type: String,
        default: 'slate', // 'slate' | 'indigo' | 'emerald' | 'amber' | 'rose' | 'cyan'
    },
});

const styles = {
    slate: 'bg-slate-100 text-slate-700 ring-slate-200',
    indigo: 'bg-indigo-50 text-indigo-700 ring-indigo-200',
    emerald: 'bg-emerald-50 text-emerald-700 ring-emerald-200',
    amber: 'bg-amber-50 text-amber-700 ring-amber-200',
    rose: 'bg-rose-50 text-rose-700 ring-rose-200',
    cyan: 'bg-cyan-50 text-cyan-700 ring-cyan-200',
};
</script>

<template>
    <span
        :class="[
            'inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset',
            styles[variant] || styles.slate,
        ]"
    >
        <slot />
    </span>
</template>
