<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import axios from 'axios';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PageHeader from '@/Components/Molecules/PageHeader.vue';
import TableCard from '@/Components/Organisms/TableCard.vue';
import TableEmptyRow from '@/Components/Molecules/TableEmptyRow.vue';
import BadgeChip from '@/Components/Atoms/BadgeChip.vue';
import { formatKg } from '@/Utils/numberFormat';
import { Search, History, X } from 'lucide-vue-next';

const props = defineProps({
    title: { type: String, required: true },
    dateRange: { type: String, required: true },
    weighingCount: { type: Number, default: 0 },
    data: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
});

const dateStart = ref(props.filters.date_out_start || '');
const dateEnd = ref(props.filters.date_out_end || '');
const perPage = ref(Number(props.filters.per_page || 15));

const modalOpen = ref(false);
const modalTxId = ref('');
const historyRows = ref([]);
const loadingHistory = ref(false);

const applyFilter = () => {
    router.get(
        route('report.historyEdit'),
        { date_out_start: dateStart.value, date_out_end: dateEnd.value, per_page: perPage.value },
        { preserveState: true, replace: true, preserveScroll: true }
    );
};

const openHistoryDetail = async (txId) => {
    modalTxId.value = txId;
    modalOpen.value = true;
    loadingHistory.value = true;
    historyRows.value = [];
    try {
        const res = await axios.post(route('report.getDataHistory'), { TransactionID: txId });
        if (res.data?.status === 'success' && Array.isArray(res.data.data)) {
            historyRows.value = res.data.data;
        }
    } finally {
        loadingHistory.value = false;
    }
};
</script>

<template>
    <AuthenticatedLayout title="Laporan History Koreksi" menu="report">
        <PageHeader
            :title="`${title} — ${dateRange}`"
            :breadcrumbs="[
                { label: 'Home', url: route('home') },
                { label: 'History Koreksi', active: true },
            ]"
        />

        <TableCard
            title="Daftar Transaksi Terkoreksi"
            :total="weighingCount"
            total-label="transaksi"
            :show-search="false"
            v-model:per-page="perPage"
            :pagination="data"
            @change-per-page="applyFilter"
        >
            <template #filters>
                <form @submit.prevent="applyFilter" class="flex flex-wrap items-center gap-2">
                    <input type="date" v-model="dateStart" class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs" />
                    <span class="text-xs text-slate-400">s/d</span>
                    <input type="date" v-model="dateEnd" class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs" />
                    <button type="submit" class="inline-flex items-center gap-1 rounded-lg bg-slate-800 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-900">
                        <Search class="h-3.5 w-3.5" />
                        <span>Cari</span>
                    </button>
                </form>
            </template>

            <table class="min-w-full divide-y divide-slate-200 text-xs">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-3 py-3 text-center font-bold uppercase text-slate-500">No</th>
                        <th class="px-3 py-3 text-center font-bold uppercase text-slate-500">ID Transaksi</th>
                        <th class="px-3 py-3 text-left font-bold uppercase text-slate-500">No Polisi</th>
                        <th class="px-3 py-3 text-center font-bold uppercase text-slate-500">Tipe Perubahan</th>
                        <th class="px-3 py-3 text-left font-bold uppercase text-slate-500">Alasan Terakhir</th>
                        <th class="px-3 py-3 text-right font-bold uppercase text-slate-500">Gross</th>
                        <th class="px-3 py-3 text-right font-bold uppercase text-slate-500">Tare</th>
                        <th class="px-3 py-3 text-right font-bold uppercase text-slate-500">Nett</th>
                        <th class="px-3 py-3 text-center font-bold uppercase text-slate-500">Detail History</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    <TableEmptyRow v-if="!data.data || data.data.length === 0" :colspan="9" />
                    <tr v-for="(item, idx) in data.data" :key="item.TransactionID" class="hover:bg-slate-50/70">
                        <td class="px-3 py-2.5 text-center text-slate-500">{{ (data.from || 1) + idx }}</td>
                        <td class="px-3 py-2.5 text-center font-mono font-semibold text-indigo-700 whitespace-nowrap">{{ item.TransactionID }}</td>
                        <td class="px-3 py-2.5 font-bold text-slate-900 whitespace-nowrap">{{ item.TruckNo }}</td>
                        <td class="px-3 py-2.5 text-center">
                            <BadgeChip variant="amber">{{ item.EditReasonType || '-' }}</BadgeChip>
                        </td>
                        <td class="px-3 py-2.5 text-slate-700">{{ item.EditReason || '-' }}</td>
                        <td class="px-3 py-2.5 text-right font-mono">{{ formatKg(item.Gross) }}</td>
                        <td class="px-3 py-2.5 text-right font-mono">{{ formatKg(item.Tare) }}</td>
                        <td class="px-3 py-2.5 text-right font-mono font-bold text-indigo-700">{{ formatKg(item.Nett) }}</td>
                        <td class="px-3 py-2.5 text-center">
                            <button
                                type="button"
                                @click="openHistoryDetail(item.TransactionID)"
                                class="inline-flex items-center gap-1 rounded-md border border-indigo-200 bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100"
                            >
                                <History class="h-3.5 w-3.5" />
                                <span>Lihat Snapshot</span>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </TableCard>

        <!-- Snapshot Modal -->
        <div v-if="modalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-xs">
            <div class="w-full max-w-5xl rounded-2xl border border-slate-200 bg-white shadow-2xl overflow-hidden">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                    <h3 class="text-base font-bold text-slate-900">Riwayat Snapshot Transaksi — {{ modalTxId }}</h3>
                    <button type="button" @click="modalOpen = false" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700">
                        <X class="h-5 w-5" />
                    </button>
                </div>
                <div class="max-h-[70vh] overflow-auto p-5">
                    <p v-if="loadingHistory" class="py-8 text-center text-sm text-slate-500">Memuat riwayat snapshot...</p>
                    <p v-else-if="historyRows.length === 0" class="py-8 text-center text-sm text-slate-400">Tidak ada snapshot history tersimpan.</p>
                    <table v-else class="min-w-full divide-y divide-slate-200 text-xs">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-3 py-2 text-center font-bold text-slate-500">#</th>
                                <th class="px-3 py-2 text-left font-bold text-slate-500">No. Polisi</th>
                                <th class="px-3 py-2 text-left font-bold text-slate-500">Perusahaan</th>
                                <th class="px-3 py-2 text-left font-bold text-slate-500">Material</th>
                                <th class="px-3 py-2 text-right font-bold text-slate-500">Gross</th>
                                <th class="px-3 py-2 text-right font-bold text-slate-500">Tare</th>
                                <th class="px-3 py-2 text-right font-bold text-slate-500">Nett</th>
                                <th class="px-3 py-2 text-left font-bold text-slate-500">Alasan</th>
                                <th class="px-3 py-2 text-left font-bold text-slate-500">User</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="h in historyRows" :key="h.id">
                                <td class="px-3 py-2 text-center font-bold">{{ h.index }}</td>
                                <td class="px-3 py-2 font-semibold">{{ h.TruckNo }}</td>
                                <td class="px-3 py-2">{{ h.CompanyName || '-' }}</td>
                                <td class="px-3 py-2">{{ h.MaterialName || '-' }}</td>
                                <td class="px-3 py-2 text-right font-mono">{{ formatKg(h.Gross) }}</td>
                                <td class="px-3 py-2 text-right font-mono">{{ formatKg(h.Tare) }}</td>
                                <td class="px-3 py-2 text-right font-mono font-bold">{{ formatKg(h.Nett) }}</td>
                                <td class="px-3 py-2">{{ h.EditReason || '-' }}</td>
                                <td class="px-3 py-2">{{ h.user_name || '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
