<script setup>
defineProps({
    variant: {
        type: String,
        default: 'slate', // 'slate' | 'indigo' | 'emerald' | 'amber' | 'rose' | 'cyan'
    },
});

const styles = {
    slate: 'bg-slate-100 text-slate-700 ring-slate-200',
    indigo: 'bg-[#e8f6f8] text-[#138496] ring-[#17a2b8]/30',
    primary: 'bg-[#eef4fc] text-[#316cbe] ring-[#467fcf]/30',
    emerald: 'bg-[#f0f9e8] text-[#4b9400] ring-[#5eba00]/30',
    amber: 'bg-amber-50 text-amber-700 ring-amber-200',
    rose: 'bg-rose-50 text-rose-700 ring-rose-200',
    cyan: 'bg-[#e8f6f8] text-[#138496] ring-[#17a2b8]/30',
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
