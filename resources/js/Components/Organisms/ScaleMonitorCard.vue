<script setup>
import { Wifi, WifiOff, CheckCircle2, AlertCircle, Activity } from 'lucide-vue-next';

defineProps({
    formattedWeight: {
        type: String,
        default: '0,0',
    },
    unit: {
        type: String,
        default: 'Kg',
    },
    isStable: {
        type: Boolean,
        default: false,
    },
    wsStatus: {
        type: String,
        default: 'Connecting...',
    },
    wsConnected: {
        type: Boolean,
        default: false,
    },
    plcStatusLabel: {
        type: String,
        default: '-',
    },
    plcStatusTone: {
        type: String,
        default: 'neutral', // 'good' | 'warn' | 'error' | 'neutral'
    },
    mode: {
        type: String,
        default: 'WEBSOCKET', // 'WEBSOCKET' | 'POLLING'
    },
    variant: {
        type: String,
        default: 'masuk', // 'masuk' | 'keluar' | 'edit'
    },
});

const cardVariantClass = {
    masuk: 'bg-scale-masuk border-success/40',
    keluar: 'bg-scale-keluar border-primary/40',
    edit: 'bg-scale-edit border-warning/40',
};

const plcToneClass = {
    good: 'bg-scale-plcGood text-white border-scale-plcGood',
    warn: 'bg-scale-plcWarn text-ink-strong border-scale-plcWarn',
    error: 'bg-scale-plcError text-white border-scale-plcError',
    neutral: 'bg-surface-card/85 text-ink border-line-strong',
};
</script>

<template>
    <div
        :class="[
            'overflow-hidden rounded-md border p-4 text-ink',
            cardVariantClass[variant] || cardVariantClass.masuk,
        ]"
    >
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-black/10 pb-2.5">
            <div class="flex items-center gap-2">
                <span
                    :class="[
                        'inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-bold text-white',
                        wsConnected ? 'bg-scale-wsConnected' : 'bg-scale-wsDisconnected',
                    ]"
                >
                    <Wifi v-if="wsConnected" class="h-3.5 w-3.5" />
                    <WifiOff v-else class="h-3.5 w-3.5" />
                    <span>{{ wsStatus }}</span>
                </span>
                <span class="inline-flex items-center gap-1 rounded-full border border-line bg-surface-card/90 px-2.5 py-0.5 text-[11px] font-semibold text-ink">
                    <Activity class="h-3 w-3 text-brand" />
                    {{ mode === 'WEBSOCKET' ? 'WebSocket Live' : 'Polling DB' }}
                </span>
            </div>

            <div class="flex items-center gap-2 text-xs">
                <span class="font-medium text-ink">Status PLC:</span>
                <span
                    :class="[
                        'inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-bold',
                        plcToneClass[plcStatusTone] || plcToneClass.neutral,
                    ]"
                >
                    {{ plcStatusLabel }}
                </span>
            </div>
        </div>

        <div class="mt-4 flex flex-wrap items-center justify-between gap-4">
            <div>
                <div
                    :class="[
                        'inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-extrabold uppercase tracking-wider transition-colors',
                        isStable
                            ? 'bg-surface-card text-success border-success/40'
                            : 'bg-surface-card/90 text-warning-ink border-warning/40',
                    ]"
                    aria-live="polite"
                >
                    <CheckCircle2 v-if="isStable" class="h-4 w-4" />
                    <AlertCircle v-else class="h-4 w-4" />
                    <span>{{ isStable ? 'STABIL' : 'BELUM STABIL' }}</span>
                </div>
                <p class="mt-2 text-xs font-medium text-ink/80">Pembacaan Timbangan Realtime</p>
            </div>

            <div class="rounded-md border border-line bg-surface-card px-5 py-2.5 text-right shadow-inner" aria-live="polite">
                <span class="font-mono text-4xl font-extrabold tracking-tight text-ink tabular-nums sm:text-5xl">
                    {{ formattedWeight }}
                </span>
                <span class="ml-1.5 text-lg font-bold text-neutral">{{ unit }}</span>
            </div>
        </div>
    </div>
</template>
