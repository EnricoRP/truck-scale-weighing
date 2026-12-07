<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useTruckScaleStream } from '@/Composables/useTruckScaleStream';

const props = defineProps({
    stats: {
        type: Object,
        required: true,
    },
    logs: {
        type: Array,
        default: () => [],
    },
    materialChart: {
        type: Array,
        default: () => [],
    },
    companyChart: {
        type: Array,
        default: () => [],
    },
});

const {
    numericWeight,
    formattedWeight,
    weightUnit,
    isStable,
    wsConnected,
    wsStatus,
    plcStatusLabel,
    plcStatusTone,
} = useTruckScaleStream({ autoConnect: true });

const chartPalette = [
    '#17a2b8',
    '#467fcf',
    '#5eba00',
    '#fd9744',
    '#6b7278',
    '#cd201f',
    '#adb5bd',
];

const RADIUS = 42;
const CIRCUMFERENCE = 2 * Math.PI * RADIUS;

const buildSegments = (items) => {
    const total = items.reduce((sum, item) => sum + (Number(item.count) || 0), 0);
    if (total <= 0) return [];

    let offset = 0;
    return items.map((item, idx) => {
        const value = Number(item.count) || 0;
        const pct = value / total;
        const dash = pct * CIRCUMFERENCE;
        const segment = {
            label: item.label,
            count: value,
            percent: Math.round(pct * 100),
            color: chartPalette[idx % chartPalette.length],
            dasharray: `${dash} ${CIRCUMFERENCE - dash}`,
            dashoffset: -offset,
        };
        offset += dash;
        return segment;
    });
};

const materialSegments = computed(() => buildSegments(props.materialChart));
const companySegments = computed(() => buildSegments(props.companyChart));

const materialTotal = computed(() =>
    props.materialChart.reduce((sum, item) => sum + (Number(item.count) || 0), 0)
);
const companyTotal = computed(() =>
    props.companyChart.reduce((sum, item) => sum + (Number(item.count) || 0), 0)
);

const weightProgressPercent = computed(() => {
    const val = Math.max(0, Number(numericWeight.value || 0));
    return Math.min(100, Math.round((val / 60000) * 100));
});

const getInitials = (name) => {
    const words = String(name || '-')
        .trim()
        .split(/\s+/)
        .filter(Boolean);
    if (words.length === 0) return '-';
    return words
        .slice(0, 2)
        .map((w) => w[0])
        .join('')
        .toUpperCase();
};
</script>

<template>
    <AuthenticatedLayout title="Dashboard" menu="dashboard">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <h1 class="text-xl font-semibold text-[#495057]">Dashboard</h1>
        </div>

        <!-- Row 1: Summary Counters + Realtime Weight + PLC Server Status -->
        <div class="grid grid-cols-12 gap-4">
            <div class="col-span-6 sm:col-span-4 lg:col-span-2">
                <div class="flex h-full flex-col items-center justify-center rounded-md border border-slate-200 bg-white px-3 py-4 text-center">
                    <div class="text-2xl font-bold text-[#495057] tabular-nums sm:text-3xl">
                        {{ stats.count_material }}
                    </div>
                    <div class="mt-1 text-xs text-slate-500">Material</div>
                </div>
            </div>

            <div class="col-span-6 sm:col-span-4 lg:col-span-2">
                <div class="flex h-full flex-col items-center justify-center rounded-md border border-slate-200 bg-white px-3 py-4 text-center">
                    <div class="text-2xl font-bold text-[#495057] tabular-nums sm:text-3xl">
                        {{ stats.count_company }}
                    </div>
                    <div class="mt-1 text-xs text-slate-500">Perusahaan</div>
                </div>
            </div>

            <div class="col-span-6 sm:col-span-4 lg:col-span-2">
                <div class="flex h-full flex-col items-center justify-center rounded-md border border-slate-200 bg-white px-3 py-4 text-center">
                    <div class="text-2xl font-bold text-[#495057] tabular-nums sm:text-3xl">
                        {{ stats.count_user }}
                    </div>
                    <div class="mt-1 text-xs text-slate-500">User</div>
                </div>
            </div>

            <div class="col-span-12 sm:col-span-8 lg:col-span-4">
                <div class="flex h-full flex-col justify-between rounded-md border border-slate-200 bg-white px-4 py-3.5 text-center">
                    <div class="flex items-center justify-between text-xs text-slate-500">
                        <span class="font-medium">Realtime Weight</span>
                        <span
                            :class="[
                                'font-semibold',
                                isStable ? 'text-[#5eba00]' : 'text-slate-400',
                            ]"
                        >
                            {{ isStable ? 'Stabil' : 'Live' }}
                        </span>
                    </div>
                    <div class="my-2 font-mono text-3xl font-bold text-[#495057] tabular-nums">
                        {{ formattedWeight }} <span class="text-base font-semibold text-slate-500">{{ weightUnit }}</span>
                    </div>
                    <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                        <div
                            :class="[
                                'h-full transition-all duration-150',
                                isStable ? 'bg-[#5eba00]' : 'bg-[#17a2b8]',
                            ]"
                            :style="{ width: `${weightProgressPercent}%` }"
                        />
                    </div>
                </div>
            </div>

            <div class="col-span-6 sm:col-span-4 lg:col-span-2">
                <div class="flex h-full flex-col justify-between rounded-md border border-slate-200 bg-white px-3.5 py-3 text-center">
                    <div class="text-left text-[11px] text-slate-500">
                        Status PLC :
                        <span
                            :class="[
                                'font-bold',
                                plcStatusTone === 'good'
                                    ? 'text-[#3dc33f]'
                                    : plcStatusTone === 'warn'
                                      ? 'text-amber-600'
                                      : plcStatusTone === 'error'
                                        ? 'text-[#c33d3d]'
                                        : 'text-slate-500',
                            ]"
                        >
                            {{ plcStatusLabel }}
                        </span>
                    </div>
                    <div
                        :class="[
                            'my-1.5 text-sm font-bold leading-tight',
                            wsConnected ? 'text-[#54b56c]' : 'text-[#ad0808]',
                        ]"
                    >
                        {{ wsStatus }}
                    </div>
                    <div class="text-xs text-slate-500">Status Server</div>
                </div>
            </div>
        </div>

        <!-- Row 2: Operational Counters & Charts (Left) + Activity Table (Right) -->
        <div class="mt-4 grid grid-cols-12 gap-4 items-start">
            <!-- Left 6 columns -->
            <div class="col-span-12 lg:col-span-6 space-y-4">
                <div class="grid grid-cols-3 gap-4">
                    <div class="rounded-md border border-slate-200 bg-white px-3 py-4 text-center">
                        <div class="text-2xl font-bold text-[#495057] tabular-nums">
                            {{ stats.count_trans_this_month }}
                        </div>
                        <div class="mt-1 text-xs text-slate-500">Penimbangan bulan ini</div>
                    </div>

                    <div class="rounded-md border border-slate-200 bg-white px-3 py-4 text-center">
                        <div class="text-2xl font-bold text-[#495057] tabular-nums">
                            {{ stats.count_trans }}
                        </div>
                        <div class="mt-1 text-xs text-slate-500">Semua penimbangan</div>
                    </div>

                    <div class="rounded-md border border-slate-200 bg-white px-3 py-4 text-center">
                        <div class="text-2xl font-bold text-[#495057] tabular-nums">
                            {{ stats.count_trans_uncomplete }}
                        </div>
                        <div class="mt-1 text-xs text-slate-500">Belum timbang 2</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <!-- Material Chart -->
                    <div class="rounded-md border border-slate-200 bg-white">
                        <div class="border-b border-slate-200 px-4 py-2.5">
                            <h2 class="text-sm font-semibold text-[#495057]">Material yang ditimbang</h2>
                        </div>
                        <div class="p-4">
                            <p v-if="materialSegments.length === 0" class="py-10 text-center text-xs text-slate-400">
                                Belum ada data transaksi.
                            </p>
                            <template v-else>
                                <div class="flex justify-center py-2">
                                    <div class="relative h-36 w-36">
                                        <svg viewBox="0 0 110 110" class="h-full w-full -rotate-90">
                                            <circle cx="55" cy="55" :r="RADIUS" fill="none" stroke="#f1f5f9" stroke-width="18" />
                                            <circle
                                                v-for="seg in materialSegments"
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
                                            <span class="text-base font-bold text-[#495057] tabular-nums">{{ materialTotal }}</span>
                                            <span class="text-[10px] text-slate-400">Total</span>
                                        </div>
                                    </div>
                                </div>
                                <ul class="mt-3 divide-y divide-slate-100 text-xs">
                                    <li
                                        v-for="seg in materialSegments"
                                        :key="seg.label"
                                        class="flex items-center justify-between gap-2 py-1.5"
                                    >
                                        <span class="flex items-center gap-2 truncate text-slate-600">
                                            <span class="h-2.5 w-2.5 shrink-0 rounded-xs" :style="{ backgroundColor: seg.color }" />
                                            <span class="truncate">{{ seg.label }}</span>
                                        </span>
                                        <span class="shrink-0 font-semibold text-[#495057] tabular-nums">
                                            {{ seg.count }} <span class="font-normal text-slate-400">({{ seg.percent }}%)</span>
                                        </span>
                                    </li>
                                </ul>
                            </template>
                        </div>
                    </div>

                    <!-- Company Chart -->
                    <div class="rounded-md border border-slate-200 bg-white">
                        <div class="border-b border-slate-200 px-4 py-2.5">
                            <h2 class="text-sm font-semibold text-[#495057]">Perusahaan</h2>
                        </div>
                        <div class="p-4">
                            <p v-if="companySegments.length === 0" class="py-10 text-center text-xs text-slate-400">
                                Belum ada data transaksi.
                            </p>
                            <template v-else>
                                <div class="flex justify-center py-2">
                                    <div class="relative h-36 w-36">
                                        <svg viewBox="0 0 110 110" class="h-full w-full -rotate-90">
                                            <circle cx="55" cy="55" :r="RADIUS" fill="none" stroke="#f1f5f9" stroke-width="18" />
                                            <circle
                                                v-for="seg in companySegments"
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
                                            <span class="text-base font-bold text-[#495057] tabular-nums">{{ companyTotal }}</span>
                                            <span class="text-[10px] text-slate-400">Total</span>
                                        </div>
                                    </div>
                                </div>
                                <ul class="mt-3 divide-y divide-slate-100 text-xs">
                                    <li
                                        v-for="seg in companySegments"
                                        :key="seg.label"
                                        class="flex items-center justify-between gap-2 py-1.5"
                                    >
                                        <span class="flex items-center gap-2 truncate text-slate-600">
                                            <span class="h-2.5 w-2.5 shrink-0 rounded-xs" :style="{ backgroundColor: seg.color }" />
                                            <span class="truncate">{{ seg.label }}</span>
                                        </span>
                                        <span class="shrink-0 font-semibold text-[#495057] tabular-nums">
                                            {{ seg.count }} <span class="font-normal text-slate-400">({{ seg.percent }}%)</span>
                                        </span>
                                    </li>
                                </ul>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right 6 columns: Activity Table -->
            <div class="col-span-12 lg:col-span-6">
                <div class="rounded-md border border-slate-200 bg-white overflow-hidden">
                    <div class="flex items-center justify-between border-b border-slate-200 px-4 py-2.5">
                        <div class="flex items-baseline gap-2">
                            <Link :href="route('home.activity')" class="text-sm font-semibold text-[#495057] hover:text-[#17a2b8]">
                                Aktifitas
                            </Link>
                            <span class="text-xs text-slate-400">(15 terakhir)</span>
                        </div>
                        <Link :href="route('home.activity')" class="text-xs font-medium text-[#17a2b8] hover:underline">
                            Semua log
                        </Link>
                    </div>

                    <div class="max-h-[440px] overflow-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-xs">
                            <thead class="bg-slate-50 sticky top-0">
                                <tr>
                                    <th class="px-3 py-2 text-left font-semibold uppercase tracking-wide text-slate-500" colspan="2">User</th>
                                    <th class="px-3 py-2 text-left font-semibold uppercase tracking-wide text-slate-500">Detail</th>
                                    <th class="px-3 py-2 text-left font-semibold uppercase tracking-wide text-slate-500">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                <tr v-if="logs.length === 0">
                                    <td colspan="4" class="px-4 py-8 text-center text-slate-400">-- Belum ada data --</td>
                                </tr>
                                <tr v-for="log in logs" :key="log.id" class="odd:bg-white even:bg-slate-50/50 hover:bg-slate-50">
                                    <td class="w-9 py-2 pl-3 pr-1">
                                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-slate-200 text-[11px] font-semibold text-slate-600">
                                            {{ getInitials(log.user_name) }}
                                        </span>
                                    </td>
                                    <td class="py-2 pl-1 pr-3 font-medium text-[#495057] whitespace-nowrap">
                                        {{ log.user_name || '-' }}
                                    </td>
                                    <td class="px-3 py-2 text-slate-600">{{ log.logs }}</td>
                                    <td class="px-3 py-2 text-slate-500 whitespace-nowrap tabular-nums">{{ log.created_at }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
