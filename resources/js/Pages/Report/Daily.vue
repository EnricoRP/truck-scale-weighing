<script setup>
import { ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PageHeader from '@/Components/Molecules/PageHeader.vue';
import TableCard from '@/Components/Organisms/TableCard.vue';
import TableEmptyRow from '@/Components/Molecules/TableEmptyRow.vue';
import BadgeChip from '@/Components/Atoms/BadgeChip.vue';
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
                <BadgeChip variant="emerald">Total Netto: {{ formatKg(totalNetto) }} Kg</BadgeChip>
            </template>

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

            <template #actions>
                <button
                    type="button"
                    @click="exportExcel"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-emerald-700"
                >
                    <Download class="h-4 w-4" />
                    <span>Export Excel</span>
                </button>
            </template>

            <table class="min-w-full divide-y divide-slate-200 text-xs">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-3 py-3 text-center font-bold uppercase text-slate-500">No</th>
                        <th class="px-3 py-3 text-center font-bold uppercase text-slate-500">No Transaksi</th>
                        <th class="px-3 py-3 text-center font-bold uppercase text-slate-500">Masuk</th>
                        <th class="px-3 py-3 text-center font-bold uppercase text-slate-500">Keluar</th>
                        <th class="px-3 py-3 text-left font-bold uppercase text-slate-500">No Polisi</th>
                        <th class="px-3 py-3 text-left font-bold uppercase text-slate-500">Perusahaan</th>
                        <th class="px-3 py-3 text-left font-bold uppercase text-slate-500">Material</th>
                        <th class="px-3 py-3 text-left font-bold uppercase text-slate-500">Keterangan</th>
                        <th class="px-3 py-3 text-right font-bold uppercase text-slate-500">Berat 1</th>
                        <th class="px-3 py-3 text-right font-bold uppercase text-slate-500">Berat 2</th>
                        <th class="px-3 py-3 text-right font-bold uppercase text-slate-500">Netto</th>
                        <th class="px-3 py-3 text-left font-bold uppercase text-slate-500">Sopir</th>
                        <th class="px-3 py-3 text-left font-bold uppercase text-slate-500">Op. 1</th>
                        <th class="px-3 py-3 text-left font-bold uppercase text-slate-500">Op. 2</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    <TableEmptyRow v-if="!data.data || data.data.length === 0" :colspan="14" />
                    <tr v-for="(item, idx) in data.data" :key="item.TransactionID" class="hover:bg-slate-50/70">
                        <td class="px-3 py-2.5 text-center text-slate-500">{{ (data.from || 1) + idx }}</td>
                        <td class="px-3 py-2.5 text-center font-mono font-semibold text-indigo-700 whitespace-nowrap">{{ item.TransactionID }}</td>
                        <td class="px-3 py-2.5 text-center text-slate-600 whitespace-nowrap">{{ item.TransactionDate }}</td>
                        <td class="px-3 py-2.5 text-center text-slate-600 whitespace-nowrap">{{ item.TransactionDateOut }}</td>
                        <td class="px-3 py-2.5 font-bold text-slate-900 whitespace-nowrap">{{ item.TruckNo }}</td>
                        <td class="px-3 py-2.5 text-slate-700 whitespace-nowrap">{{ item.CompanyName || '[deleted]' }}</td>
                        <td class="px-3 py-2.5 text-slate-700 whitespace-nowrap">{{ item.MaterialName || '[deleted]' }}</td>
                        <td class="px-3 py-2.5 text-slate-600 max-w-[140px] truncate">{{ item.Remark1 || '-' }}</td>
                        <td class="px-3 py-2.5 text-right font-mono">{{ formatKg(item.Gross) }}</td>
                        <td class="px-3 py-2.5 text-right font-mono">{{ formatKg(item.Tare) }}</td>
                        <td class="px-3 py-2.5 text-right font-mono font-bold text-indigo-700">{{ formatKg(item.Nett) }}</td>
                        <td class="px-3 py-2.5 text-slate-600 whitespace-nowrap">{{ item.DriverName || '-' }}</td>
                        <td class="px-3 py-2.5 text-slate-600 whitespace-nowrap">{{ item.user_add_name || '-' }}</td>
                        <td class="px-3 py-2.5 text-slate-600 whitespace-nowrap">{{ item.user_edit_name || '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </TableCard>
    </AuthenticatedLayout>
</template>
