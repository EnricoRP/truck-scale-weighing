<script setup>
import { computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import AppButton from '@/Components/Atoms/AppButton.vue';
import UserAvatar from '@/Components/Atoms/UserAvatar.vue';
import BaseCard from '@/Components/Molecules/BaseCard.vue';
import StatCard from '@/Components/Molecules/StatCard.vue';
import DonutChartCard from '@/Components/Organisms/DonutChartCard.vue';
import { useTruckScaleStream } from '@/Composables/useTruckScaleStream';

defineProps({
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

const weightProgressPercent = computed(() => {
    const val = Math.max(0, Number(numericWeight.value || 0));
    return Math.min(100, Math.round((val / 60000) * 100));
});

const plcToneClass = {
    good: 'text-scale-plcGood',
    warn: 'text-warning-ink',
    error: 'text-scale-plcError',
    neutral: 'text-ink-muted',
};
</script>

<template>
    <AuthenticatedLayout title="Dashboard" menu="dashboard">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <h1 class="text-xl font-semibold text-ink">Dashboard</h1>
        </div>

        <!-- Row 1: Summary Counters + Realtime Weight + PLC Server Status -->
        <div class="grid grid-cols-12 gap-4">
            <div class="col-span-6 sm:col-span-4 lg:col-span-2">
                <StatCard :value="stats.count_material" label="Material" />
            </div>

            <div class="col-span-6 sm:col-span-4 lg:col-span-2">
                <StatCard :value="stats.count_company" label="Perusahaan" />
            </div>

            <div class="col-span-6 sm:col-span-4 lg:col-span-2">
                <StatCard :value="stats.count_user" label="User" />
            </div>

            <div class="col-span-12 sm:col-span-8 lg:col-span-4">
                <BaseCard class="h-full">
                    <div class="flex h-full flex-col justify-between text-center">
                        <div class="flex items-center justify-between text-xs text-ink-muted">
                            <span class="font-medium">Realtime Weight</span>
                            <span :class="['font-semibold', isStable ? 'text-success' : 'text-ink-subtle']">
                                {{ isStable ? 'Stabil' : 'Live' }}
                            </span>
                        </div>
                        <div class="my-2 font-mono text-3xl font-bold text-ink tabular-nums">
                            {{ formattedWeight }} <span class="text-base font-semibold text-ink-muted">{{ weightUnit }}</span>
                        </div>
                        <div class="h-1.5 w-full overflow-hidden rounded-full bg-surface-hover">
                            <div
                                :class="['h-full transition-all duration-150', isStable ? 'bg-success' : 'bg-brand']"
                                :style="{ width: `${weightProgressPercent}%` }"
                            />
                        </div>
                    </div>
                </BaseCard>
            </div>

            <div class="col-span-6 sm:col-span-4 lg:col-span-2">
                <BaseCard class="h-full">
                    <div class="flex h-full flex-col justify-between text-center">
                        <div class="text-left text-[11px] text-ink-muted">
                            Status PLC :
                            <span :class="['font-bold', plcToneClass[plcStatusTone] || plcToneClass.neutral]">
                                {{ plcStatusLabel }}
                            </span>
                        </div>
                        <div :class="['my-1.5 text-sm font-bold leading-tight', wsConnected ? 'text-scale-wsConnected' : 'text-scale-wsDisconnected']">
                            {{ wsStatus }}
                        </div>
                        <div class="text-xs text-ink-muted">Status Server</div>
                    </div>
                </BaseCard>
            </div>
        </div>

        <!-- Row 2: Operational Counters & Charts (Left) + Activity Table (Right) -->
        <div class="mt-4 grid grid-cols-12 gap-4 items-start">
            <div class="col-span-12 lg:col-span-6 space-y-4">
                <div class="grid grid-cols-3 gap-4">
                    <StatCard :value="stats.count_trans_this_month" label="Penimbangan bulan ini" />
                    <StatCard :value="stats.count_trans" label="Semua penimbangan" />
                    <StatCard :value="stats.count_trans_uncomplete" label="Belum timbang 2" />
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <DonutChartCard title="Material yang ditimbang" :items="materialChart" />
                    <DonutChartCard title="Perusahaan" :items="companyChart" />
                </div>
            </div>

            <div class="col-span-12 lg:col-span-6">
                <BaseCard :padded="false">
                    <template #header>
                        <div class="flex items-baseline gap-2">
                            <AppButton :href="route('home.activity')" variant="link-ink" size="sm">
                                Aktifitas
                            </AppButton>
                            <span class="text-xs text-ink-subtle">(15 terakhir)</span>
                        </div>
                    </template>
                    <template #header-actions>
                        <AppButton :href="route('home.activity')" variant="link" size="xs">
                            Semua log
                        </AppButton>
                    </template>

                    <div class="max-h-[440px] overflow-auto">
                        <table class="ts-table">
                            <thead class="sticky top-0">
                                <tr>
                                    <th class="text-left" colspan="2">User</th>
                                    <th class="text-left">Detail</th>
                                    <th class="text-left">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="logs.length === 0">
                                    <td colspan="4" class="px-4 py-8 text-center text-ink-subtle">-- Belum ada data --</td>
                                </tr>
                                <tr v-for="log in logs" :key="log.id">
                                    <td class="w-9 pr-1">
                                        <UserAvatar :name="log.user_name" size="sm" variant="muted" />
                                    </td>
                                    <td class="pl-1 font-medium text-ink whitespace-nowrap">
                                        {{ log.user_name || '-' }}
                                    </td>
                                    <td class="text-ink-muted">{{ log.logs }}</td>
                                    <td class="text-ink-muted whitespace-nowrap tabular-nums">{{ log.created_at }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </BaseCard>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
