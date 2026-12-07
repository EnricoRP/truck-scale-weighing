<script setup>
import { computed } from 'vue';

const props = defineProps({
    name: {
        type: String,
        default: '-',
    },
    size: {
        type: String,
        default: 'sm', // 'xs' | 'sm' | 'md'
    },
    variant: {
        type: String,
        default: 'muted', // 'muted' | 'nav'
    },
});

const initials = computed(() => {
    const words = String(props.name || '-')
        .trim()
        .split(/\s+/)
        .filter(Boolean);
    if (words.length === 0) return '-';
    if (words.length === 1) return words[0].slice(0, 2).toUpperCase();
    return words
        .slice(0, 2)
        .map((w) => w[0])
        .join('')
        .toUpperCase();
});

const sizeClass = {
    xs: 'h-6 w-6 text-[10px]',
    sm: 'h-7 w-7 text-[11px]',
    md: 'h-8 w-8 text-xs',
};

const variantClass = {
    muted: 'bg-line text-ink',
    nav: 'bg-white/20 text-white border-[1.5px] border-white/60',
};
</script>

<template>
    <span
        :class="[
            'inline-flex shrink-0 items-center justify-center rounded-full font-bold tracking-wide',
            sizeClass[size] || sizeClass.sm,
            variantClass[variant] || variantClass.muted,
        ]"
    >
        {{ initials }}
    </span>
</template>
