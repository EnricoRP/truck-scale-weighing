<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import axios from 'axios';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import AppButton from '@/Components/Atoms/AppButton.vue';
import BadgeChip from '@/Components/Atoms/BadgeChip.vue';
import CodeBadge from '@/Components/Atoms/CodeBadge.vue';
import TextInput from '@/Components/Atoms/TextInput.vue';
import ModalDialog from '@/Components/Molecules/ModalDialog.vue';
import PageHeader from '@/Components/Molecules/PageHeader.vue';
import TableEmptyRow from '@/Components/Molecules/TableEmptyRow.vue';
import TableCard from '@/Components/Organisms/TableCard.vue';
import { formatKg } from '@/Utils/numberFormat';
import { Search, History } from 'lucide-vue-next';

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
                    <TextInput type="date" v-model="dateStart" control-size="sm" class="w-auto" />
                    <span class="text-xs text-ink-subtle">s/d</span>
                    <TextInput type="date" v-model="dateEnd" control-size="sm" class="w-auto" />
                    <AppButton type="submit" variant="primary" size="sm">
                        <Search class="h-3.5 w-3.5" />
                        <span>Cari</span>
                    </AppButton>
                </form>
            </template>

            <table class="ts-table">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">ID Transaksi</th>
                        <th class="text-left">No Polisi</th>
                        <th class="text-center">Tipe Perubahan</th>
                        <th class="text-left">Alasan Terakhir</th>
                        <th class="text-right">Gross</th>
                        <th class="text-right">Tare</th>
                        <th class="text-right">Nett</th>
                        <th class="text-center">Detail History</th>
                    </tr>
                </thead>
                <tbody>
                    <TableEmptyRow v-if="!data.data || data.data.length === 0" :colspan="9" />
                    <tr v-for="(item, idx) in data.data" :key="item.TransactionID">
                        <td class="text-center text-ink-muted">{{ (data.from || 1) + idx }}</td>
                        <td class="text-center whitespace-nowrap"><CodeBadge>{{ item.TransactionID }}</CodeBadge></td>
                        <td class="font-bold text-ink-strong whitespace-nowrap">{{ item.TruckNo }}</td>
                        <td class="text-center">
                            <BadgeChip variant="warning">{{ item.EditReasonType || '-' }}</BadgeChip>
                        </td>
                        <td class="text-ink">{{ item.EditReason || '-' }}</td>
                        <td class="text-right font-mono">{{ formatKg(item.Gross) }}</td>
                        <td class="text-right font-mono">{{ formatKg(item.Tare) }}</td>
                        <td class="text-right font-mono font-bold text-brand-ink">{{ formatKg(item.Nett) }}</td>
                        <td class="text-center">
                            <AppButton variant="outline-brand" size="xs" @click="openHistoryDetail(item.TransactionID)">
                                <History class="h-3.5 w-3.5" />
                                <span>Lihat Snapshot</span>
                            </AppButton>
                        </td>
                    </tr>
                </tbody>
            </table>
        </TableCard>

        <ModalDialog
            :open="modalOpen"
            :title="`Riwayat Snapshot Transaksi — ${modalTxId}`"
            max-width="5xl"
            @close="modalOpen = false"
        >
            <p v-if="loadingHistory" class="py-8 text-center text-sm text-ink-muted">Memuat riwayat snapshot...</p>
            <p v-else-if="historyRows.length === 0" class="py-8 text-center text-sm text-ink-subtle">Tidak ada snapshot history tersimpan.</p>
            <table v-else class="ts-table">
                <thead>
                    <tr>
                        <th class="text-center">#</th>
                        <th class="text-left">No. Polisi</th>
                        <th class="text-left">Perusahaan</th>
                        <th class="text-left">Material</th>
                        <th class="text-right">Gross</th>
                        <th class="text-right">Tare</th>
                        <th class="text-right">Nett</th>
                        <th class="text-left">Alasan</th>
                        <th class="text-left">User</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="h in historyRows" :key="h.id">
                        <td class="text-center font-bold">{{ h.index }}</td>
                        <td class="font-semibold">{{ h.TruckNo }}</td>
                        <td>{{ h.CompanyName || '-' }}</td>
                        <td>{{ h.MaterialName || '-' }}</td>
                        <td class="text-right font-mono">{{ formatKg(h.Gross) }}</td>
                        <td class="text-right font-mono">{{ formatKg(h.Tare) }}</td>
                        <td class="text-right font-mono font-bold">{{ formatKg(h.Nett) }}</td>
                        <td>{{ h.EditReason || '-' }}</td>
                        <td>{{ h.user_name || '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </ModalDialog>
    </AuthenticatedLayout>
</template>
