<script setup>
import { computed } from 'vue';
import BaseCard from '@/Components/Molecules/BaseCard.vue';
import { THEME_TOKENS } from '@/tokens/theme';

const props = defineProps({
    title: {
        type: String,
        required: true,
    },
    items: {
        type: Array,
        default: () => [],
    },
    emptyText: {
        type: String,
        default: 'Belum ada data transaksi.',
    },
});

const RADIUS = 42;
const CIRCUMFERENCE = 2 * Math.PI * RADIUS;

const total = computed(() =>
    props.items.reduce((sum, item) => sum + (Number(item.count) || 0), 0)
);

const segments = computed(() => {
    if (total.value <= 0) return [];
    let offset = 0;
    return props.items.map((item, idx) => {
        const value = Number(item.count) || 0;
        const pct = value / total.value;
        const dash = pct * CIRCUMFERENCE;
        const segment = {
            label: item.label,
            count: value,
            percent: Math.round(pct * 100),
            color: THEME_TOKENS.chartPalette[idx % THEME_TOKENS.chartPalette.length],
            dasharray: `${dash} ${CIRCUMFERENCE - dash}`,
            dashoffset: -offset,
        };
        offset += dash;
        return segment;
    });
});
</script>

<template>
    <BaseCard :title="title">
        <p v-if="segments.length === 0" class="py-10 text-center text-xs text-ink-subtle">
            {{ emptyText }}
        </p>
        <template v-else>
            <div class="flex justify-center py-2">
                <div class="relative h-36 w-36">
                    <svg viewBox="0 0 110 110" class="h-full w-full -rotate-90">
                        <circle cx="55" cy="55" :r="RADIUS" fill="none" :stroke="THEME_TOKENS.track" stroke-width="18" />
                        <circle
                            v-for="seg in segments"
                            :key="seg.label"
                            cx="55"
                            cy="55"
                            :r="RADIUS"
                            fill="none"
                            :stroke="seg.color"
                            stroke-width="18"
                            :stroke-dasharray="seg.dasharray"
                            :stroke-dashoffset="seg.dashoffset"
                        />
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-base font-bold text-ink tabular-nums">{{ total }}</span>
                        <span class="text-[10px] text-ink-subtle">Total</span>
                    </div>
                </div>
            </div>
            <ul class="mt-3 divide-y divide-line/60 text-xs">
                <li
                    v-for="seg in segments"
                    :key="seg.label"
                    class="flex items-center justify-between gap-2 py-1.5"
                >
                    <span class="flex items-center gap-2 truncate text-ink-muted">
                        <span class="h-2.5 w-2.5 shrink-0 rounded-xs" :style="{ backgroundColor: seg.color }" />
                        <span class="truncate">{{ seg.label }}</span>
                    </span>
                    <span class="shrink-0 font-semibold text-ink tabular-nums">
                        {{ seg.count }} <span class="font-normal text-ink-subtle">({{ seg.percent }}%)</span>
                    </span>
                </li>
            </ul>
        </template>
    </BaseCard>
</template>
