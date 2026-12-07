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
});

const plcToneClass = {
    good: 'bg-emerald-500/15 text-emerald-300 ring-emerald-400/30',
    warn: 'bg-amber-500/15 text-amber-300 ring-amber-400/30',
    error: 'bg-rose-500/15 text-rose-300 ring-rose-400/30',
    neutral: 'bg-slate-700/60 text-slate-300 ring-slate-600',
};
</script>

<template>
    <div class="overflow-hidden rounded-2xl border border-slate-800 bg-gradient-to-br from-slate-900 via-slate-900 to-indigo-950 p-5 text-white shadow-lg">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-800 pb-3">
            <div class="flex items-center gap-2">
                <span
                    :class="[
                        'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset',
                        wsConnected
                            ? 'bg-emerald-500/15 text-emerald-300 ring-emerald-400/30'
                            : 'bg-rose-500/15 text-rose-300 ring-rose-400/30',
                    ]"
                >
                    <Wifi v-if="wsConnected" class="h-3.5 w-3.5" />
                    <WifiOff v-else class="h-3.5 w-3.5" />
                    <span>{{ wsStatus }}</span>
                </span>
                <span class="inline-flex items-center gap-1 rounded-full bg-slate-800 px-2.5 py-1 text-[11px] font-medium text-slate-300">
                    <Activity class="h-3 w-3 text-indigo-400" />
                    {{ mode === 'WEBSOCKET' ? 'WebSocket Live' : 'Polling DB' }}
                </span>
            </div>

            <div class="flex items-center gap-2 text-xs">
                <span class="text-slate-400">Status PLC:</span>
                <span
                    :class="[
                        'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-bold ring-1 ring-inset',
                        plcToneClass[plcStatusTone] || plcToneClass.neutral,
                    ]"
                >
                    {{ plcStatusLabel }}
                </span>
            </div>
        </div>

        <div class="mt-4 flex items-end justify-between gap-4">
            <div>
                <div
                    :class="[
                        'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wider ring-1 ring-inset transition-colors',
                        isStable
                            ? 'bg-emerald-500/20 text-emerald-300 ring-emerald-400/40'
                            : 'bg-amber-500/15 text-amber-300 ring-amber-400/30',
                    ]"
                    aria-live="polite"
                >
                    <CheckCircle2 v-if="isStable" class="h-4 w-4" />
                    <AlertCircle v-else class="h-4 w-4" />
                    <span>{{ isStable ? 'STABIL' : 'BELUM STABIL' }}</span>
                </div>
                <p class="mt-2 text-xs text-slate-400">Pembacaan Timbangan Realtime</p>
            </div>

            <div class="text-right" aria-live="polite">
                <span class="font-mono text-4xl font-extrabold tracking-tight text-white tabular-nums sm:text-5xl">
                    {{ formattedWeight }}
                </span>
                <span class="ml-1.5 text-lg font-bold text-indigo-300">{{ unit }}</span>
            </div>
        </div>
    </div>
</template>
