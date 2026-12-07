<script setup>
import { Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PageHeader from '@/Components/Molecules/PageHeader.vue';
import {
    Building2,
    Package,
    Users,
    Truck,
    CheckCircle2,
    Clock,
    ArrowRight,
    Scale,
    Activity,
} from 'lucide-vue-next';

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

const maxCount = (items) => Math.max(1, ...items.map((i) => i.count || 0));
const barColors = [
    'bg-[#17a2b8]',
    'bg-[#467fcf]',
    'bg-[#5eba00]',
    'bg-[#fd9744]',
    'bg-[#6b7278]',
    'bg-rose-500',
    'bg-slate-400',
];
</script>

<template>
    <AuthenticatedLayout title="Dashboard" menu="dashboard">
        <PageHeader
            title="Dashboard"
            description="Ringkasan operasional Truck Scale PT. Central Motor Wheel Indonesia"
        >
            <template #actions>
                <Link
                    :href="route('weighing')"
                    class="inline-flex items-center gap-2 rounded-lg bg-[#5eba00] px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-[#4b9400]"
                >
                    <Scale class="h-4 w-4" />
                    <span>Timbang Masuk</span>
                </Link>
                <Link
                    :href="route('weighing.2')"
                    class="inline-flex items-center gap-2 rounded-lg bg-[#467fcf] px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-[#316cbe]"
                >
                    <Truck class="h-4 w-4" />
                    <span>Timbang Keluar</span>
                </Link>
            </template>
        </PageHeader>

        <!-- KPI Stat Cards -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-xl border border-slate-200/80 border-t-[3px] border-t-[#17a2b8] bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Material</p>
                        <p class="mt-1.5 text-2xl font-extrabold text-[#495057] tabular-nums">{{ stats.count_material }}</p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#e8f6f8] text-[#17a2b8]">
                        <Package class="h-5 w-5" />
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200/80 border-t-[3px] border-t-[#467fcf] bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Perusahaan</p>
                        <p class="mt-1.5 text-2xl font-extrabold text-[#495057] tabular-nums">{{ stats.count_company }}</p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#eef4fc] text-[#467fcf]">
                        <Building2 class="h-5 w-5" />
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200/80 border-t-[3px] border-t-[#6b7278] bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Pengguna</p>
                        <p class="mt-1.5 text-2xl font-extrabold text-[#495057] tabular-nums">{{ stats.count_user }}</p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-[#6b7278]">
                        <Users class="h-5 w-5" />
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200/80 border-t-[3px] border-t-[#5eba00] bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Transaksi Bulan Ini</p>
                        <p class="mt-1.5 text-2xl font-extrabold text-[#495057] tabular-nums">{{ stats.count_trans_this_month }}</p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#f0f9e8] text-[#5eba00]">
                        <CheckCircle2 class="h-5 w-5" />
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200/80 border-t-[3px] border-t-[#17a2b8] bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Transaksi Selesai</p>
                        <p class="mt-1.5 text-2xl font-extrabold text-[#495057] tabular-nums">{{ stats.count_trans }}</p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#e8f6f8] text-[#17a2b8]">
                        <Truck class="h-5 w-5" />
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#fd9744]/40 border-t-[3px] border-t-[#fd9744] bg-[#fd9744]/10 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-amber-800">Belum Timbang 2 (Open)</p>
                        <p class="mt-1.5 text-2xl font-extrabold text-amber-900 tabular-nums">{{ stats.count_trans_uncomplete }}</p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#fd9744]/20 text-amber-800">
                        <Clock class="h-5 w-5" />
                    </div>
                </div>
            </div>
        </div>

        <!-- Distribution Charts & Activity Logs -->
        <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Material Chart -->
            <div class="rounded-xl border border-slate-200/80 border-t-[3px] border-t-[#17a2b8] bg-white p-5 shadow-sm">
                <h2 class="text-sm font-bold text-[#495057]">Distribusi Penimbangan per Material</h2>
                <div class="mt-4 space-y-3">
                    <p v-if="materialChart.length === 0" class="text-xs text-slate-400">Belum ada data transaksi.</p>
                    <div v-for="(item, idx) in materialChart" :key="item.label" class="space-y-1">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-medium text-slate-700 truncate pr-2">{{ item.label }}</span>
                            <span class="font-bold text-[#495057] tabular-nums">{{ item.count }}</span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-slate-100">
                            <div
                                :class="['h-full rounded-full transition-all', barColors[idx % barColors.length]]"
                                :style="{ width: `${Math.round((item.count / maxCount(materialChart)) * 100)}%` }"
                            />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Company Chart -->
            <div class="rounded-xl border border-slate-200/80 border-t-[3px] border-t-[#17a2b8] bg-white p-5 shadow-sm">
                <h2 class="text-sm font-bold text-[#495057]">Distribusi Penimbangan per Perusahaan</h2>
                <div class="mt-4 space-y-3">
                    <p v-if="companyChart.length === 0" class="text-xs text-slate-400">Belum ada data transaksi.</p>
                    <div v-for="(item, idx) in companyChart" :key="item.label" class="space-y-1">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-medium text-slate-700 truncate pr-2">{{ item.label }}</span>
                            <span class="font-bold text-[#495057] tabular-nums">{{ item.count }}</span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-slate-100">
                            <div
                                :class="['h-full rounded-full transition-all', barColors[idx % barColors.length]]"
                                :style="{ width: `${Math.round((item.count / maxCount(companyChart)) * 100)}%` }"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Logs -->
        <div class="mt-6 rounded-xl border border-slate-200/80 border-t-[3px] border-t-[#17a2b8] bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div class="flex items-center gap-2">
                    <Activity class="h-4 w-4 text-[#17a2b8]" />
                    <h2 class="text-sm font-bold text-[#495057]">Aktivitas Terbaru</h2>
                </div>
                <Link :href="route('home.activity')" class="inline-flex items-center gap-1 text-xs font-semibold text-[#17a2b8] hover:text-[#138496]">
                    <span>Lihat Semua</span>
                    <ArrowRight class="h-3.5 w-3.5" />
                </Link>
            </div>
            <div class="divide-y divide-slate-100">
                <p v-if="logs.length === 0" class="px-5 py-8 text-center text-xs text-slate-400">Belum ada log aktivitas.</p>
                <div v-for="log in logs" :key="log.id" class="flex flex-wrap items-center justify-between gap-2 px-5 py-3 text-xs">
                    <p class="text-slate-700">{{ log.logs }}</p>
                    <span class="shrink-0 text-slate-400 tabular-nums">{{ log.created_at }}</span>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
