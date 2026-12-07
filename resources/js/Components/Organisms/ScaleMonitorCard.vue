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
        default: 'masuk', // 'masuk' (.bg-success-opacity) | 'keluar' (.bg-primary-opacity) | 'edit' (.bg-orange-opacity)
    },
});

const cardVariantClass = {
    masuk: 'bg-[#5eba00]/30 border-[#5eba00]/40',
    keluar: 'bg-[#467fcf]/30 border-[#467fcf]/40',
    edit: 'bg-[#fd9744]/30 border-[#fd9744]/40',
};

const plcToneClass = {
    good: 'bg-[#3dc33f] text-white border-[#34aa36]',
    warn: 'bg-[#e4e829] text-slate-900 border-[#c9cd1c]',
    error: 'bg-[#c33d3d] text-white border-[#a83232]',
    neutral: 'bg-white/80 text-[#495057] border-slate-300',
};
</script>

<template>
    <div
        :class="[
            'overflow-hidden rounded-2xl border p-5 text-[#495057] shadow-sm',
            cardVariantClass[variant] || cardVariantClass.masuk,
        ]"
    >
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-black/10 pb-3">
            <div class="flex items-center gap-2">
                <span
                    :class="[
                        'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-bold shadow-xs',
                        wsConnected
                            ? 'bg-[#54b56c] text-white'
                            : 'bg-[#ad0808] text-white',
                    ]"
                >
                    <Wifi v-if="wsConnected" class="h-3.5 w-3.5" />
                    <WifiOff v-else class="h-3.5 w-3.5" />
                    <span>{{ wsStatus }}</span>
                </span>
                <span class="inline-flex items-center gap-1 rounded-full bg-white/85 px-2.5 py-1 text-[11px] font-semibold text-[#495057] border border-black/10">
                    <Activity class="h-3 w-3 text-[#17a2b8]" />
                    {{ mode === 'WEBSOCKET' ? 'WebSocket Live' : 'Polling DB' }}
                </span>
            </div>

            <div class="flex items-center gap-2 text-xs">
                <span class="font-medium text-[#495057]">Status PLC:</span>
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
                        'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-extrabold uppercase tracking-wider shadow-xs transition-colors',
                        isStable
                            ? 'bg-white text-[#5EBA00] border border-[#5EBA00]/40'
                            : 'bg-white/85 text-amber-700 border border-amber-300',
                    ]"
                    aria-live="polite"
                >
                    <CheckCircle2 v-if="isStable" class="h-4 w-4" />
                    <AlertCircle v-else class="h-4 w-4" />
                    <span>{{ isStable ? 'STABIL' : 'BELUM STABIL' }}</span>
                </div>
                <p class="mt-2 text-xs font-medium text-[#495057]/80">Pembacaan Timbangan Realtime</p>
            </div>

            <!-- White .value-field box matching legacy Tabler card -->
            <div class="rounded-xl border border-black/10 bg-white px-5 py-2.5 text-right shadow-inner" aria-live="polite">
                <span class="font-mono text-4xl font-extrabold tracking-tight text-[#495057] tabular-nums sm:text-5xl">
                    {{ formattedWeight }}
                </span>
                <span class="ml-1.5 text-lg font-bold text-[#6b7278]">{{ unit }}</span>
            </div>
        </div>
    </div>
</template>
