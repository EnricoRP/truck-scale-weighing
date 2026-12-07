<script setup>
import { ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import AppButton from '@/Components/Atoms/AppButton.vue';
import BadgeChip from '@/Components/Atoms/BadgeChip.vue';
import CodeBadge from '@/Components/Atoms/CodeBadge.vue';
import TextInput from '@/Components/Atoms/TextInput.vue';
import PageHeader from '@/Components/Molecules/PageHeader.vue';
import TableEmptyRow from '@/Components/Molecules/TableEmptyRow.vue';
import TableCard from '@/Components/Organisms/TableCard.vue';
import { formatKg } from '@/Utils/numberFormat';
import { Download, Search } from 'lucide-vue-next';

const props = defineProps({
    title: { type: String, required: true },
    dateRange: { type: String, required: true },
    weighingCount: { type: Number, default: 0 },
    totalNetto: { type: Number, default: 0 },
    data: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
});

const page = usePage();
const dateStart = ref(props.filters.date_out_start || '');
const dateEnd = ref(props.filters.date_out_end || '');
const perPage = ref(Number(props.filters.per_page || 15));

const applyFilter = () => {
    router.get(
        route('report.daily'),
        { date_out_start: dateStart.value, date_out_end: dateEnd.value, per_page: perPage.value },
        { preserveState: true, replace: true, preserveScroll: true }
    );
};

const exportExcel = () => {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = route('report.exportExcel');
    form.target = '_blank';
    const fields = {
        _token: page.props.csrf_token,
        report: 'daily',
        date_out_start: dateStart.value,
        date_out_end: dateEnd.value,
    };
    Object.entries(fields).forEach(([k, v]) => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = k;
        input.value = v || '';
        form.appendChild(input);
    });
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
};
</script>

<template>
    <AuthenticatedLayout title="Laporan Harian" menu="report">
        <PageHeader
            :title="`${title} — ${dateRange}`"
            :breadcrumbs="[
                { label: 'Home', url: route('home') },
                { label: 'Laporan Harian', active: true },
            ]"
        />

        <TableCard
            title="Data Transaksi"
            :total="weighingCount"
            total-label="transaksi"
            :show-search="false"
            v-model:per-page="perPage"
            :pagination="data"
            @change-per-page="applyFilter"
        >
            <template #summary>
                <BadgeChip variant="success">Total Netto: {{ formatKg(totalNetto) }} Kg</BadgeChip>
            </template>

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

            <template #actions>
                <AppButton variant="success" size="sm" @click="exportExcel">
                    <Download class="h-3.5 w-3.5" />
                    <span>Export Excel</span>
                </AppButton>
            </template>

            <table class="ts-table">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">No Transaksi</th>
                        <th class="text-center">Masuk</th>
                        <th class="text-center">Keluar</th>
                        <th class="text-left">No Polisi</th>
                        <th class="text-left">Perusahaan</th>
                        <th class="text-left">Material</th>
                        <th class="text-left">Keterangan</th>
                        <th class="text-right">Berat 1</th>
                        <th class="text-right">Berat 2</th>
                        <th class="text-right">Netto</th>
                        <th class="text-left">Sopir</th>
                        <th class="text-left">Op. 1</th>
                        <th class="text-left">Op. 2</th>
                    </tr>
                </thead>
                <tbody>
                    <TableEmptyRow v-if="!data.data || data.data.length === 0" :colspan="14" />
                    <tr v-for="(item, idx) in data.data" :key="item.TransactionID">
                        <td class="text-center text-ink-muted">{{ (data.from || 1) + idx }}</td>
                        <td class="text-center whitespace-nowrap"><CodeBadge>{{ item.TransactionID }}</CodeBadge></td>
                        <td class="text-center text-ink-muted whitespace-nowrap">{{ item.TransactionDate }}</td>
                        <td class="text-center text-ink-muted whitespace-nowrap">{{ item.TransactionDateOut }}</td>
                        <td class="font-bold text-ink-strong whitespace-nowrap">{{ item.TruckNo }}</td>
                        <td class="text-ink whitespace-nowrap">{{ item.CompanyName || '[deleted]' }}</td>
                        <td class="text-ink whitespace-nowrap">{{ item.MaterialName || '[deleted]' }}</td>
                        <td class="text-ink-muted max-w-[140px] truncate">{{ item.Remark1 || '-' }}</td>
                        <td class="text-right font-mono">{{ formatKg(item.Gross) }}</td>
                        <td class="text-right font-mono">{{ formatKg(item.Tare) }}</td>
                        <td class="text-right font-mono font-bold text-brand-ink">{{ formatKg(item.Nett) }}</td>
                        <td class="text-ink-muted whitespace-nowrap">{{ item.DriverName || '-' }}</td>
                        <td class="text-ink-muted whitespace-nowrap">{{ item.user_add_name || '-' }}</td>
                        <td class="text-ink-muted whitespace-nowrap">{{ item.user_edit_name || '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </TableCard>
    </AuthenticatedLayout>
</template>
