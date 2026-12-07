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
    title2: { type: String, default: '' },
    dateRange: { type: String, required: true },
    weighingCount: { type: Number, default: 0 },
    totalNetto: { type: Number, default: 0 },
    data: { type: Object, required: true },
    companies: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({}) },
});

const page = usePage();
const selectedCompanies = ref([...(props.filters.CompanyID || [])]);
const dateStart = ref(props.filters.date_out_start || '');
const dateEnd = ref(props.filters.date_out_end || '');
const perPage = ref(Number(props.filters.per_page || 15));

const applyFilter = () => {
    router.get(
        route('report.percompany'),
        {
            CompanyID: selectedCompanies.value,
            date_out_start: dateStart.value,
            date_out_end: dateEnd.value,
            per_page: perPage.value,
        },
        { preserveState: true, replace: true, preserveScroll: true }
    );
};

const exportExcel = () => {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = route('report.exportExcel');
    form.target = '_blank';
    Object.entries({
        _token: page.props.csrf_token,
        report: 'perCompany',
        CompanyID: selectedCompanies.value.join(','),
        date_out_start: dateStart.value,
        date_out_end: dateEnd.value,
    }).forEach(([k, v]) => {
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
    <AuthenticatedLayout title="Laporan Per Perusahaan" menu="report">
        <PageHeader
            :title="`${title} — ${title2 || 'SEMUA'} (${dateRange})`"
            :breadcrumbs="[
                { label: 'Home', url: route('home') },
                { label: 'Laporan Per Perusahaan', active: true },
            ]"
        />

        <!-- Filter Panel -->
        <div class="mb-5 rounded-xl border border-slate-200/80 border-t-[3px] border-t-[#17a2b8] bg-white p-5 shadow-sm">
            <form @submit.prevent="applyFilter" class="grid grid-cols-1 gap-4 md:grid-cols-12 items-end">
                <div class="md:col-span-5">
                    <label class="block text-xs font-semibold uppercase text-slate-500 mb-1.5">Pilih Perusahaan (Ctrl+Klik untuk multi)</label>
                    <select
                        v-model="selectedCompanies"
                        multiple
                        size="3"
                        class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs text-slate-800 focus:border-[#17a2b8] focus:outline-none"
                    >
                        <option v-for="c in companies" :key="c.value" :value="c.value">{{ c.label }}</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold uppercase text-slate-500 mb-1.5">Tanggal Mulai</label>
                    <input type="date" v-model="dateStart" class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-xs" />
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold uppercase text-slate-500 mb-1.5">Tanggal Akhir</label>
                    <input type="date" v-model="dateEnd" class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-xs" />
                </div>
                <div class="md:col-span-3 flex gap-2">
                    <button type="submit" class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-[#467fcf] px-3 py-2 text-xs font-semibold text-white hover:bg-[#316cbe]">
                        <Search class="h-3.5 w-3.5" />
                        <span>Cari</span>
                    </button>
                    <button type="button" @click="exportExcel" class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-[#5eba00] px-3 py-2 text-xs font-semibold text-white hover:bg-[#4b9400]">
                        <Download class="h-3.5 w-3.5" />
                        <span>Excel</span>
                    </button>
                </div>
            </form>
        </div>

        <TableCard
            title="Hasil Laporan"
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
                        <th class="px-3 py-3 text-right font-bold uppercase text-slate-500">Berat 1</th>
                        <th class="px-3 py-3 text-right font-bold uppercase text-slate-500">Berat 2</th>
                        <th class="px-3 py-3 text-right font-bold uppercase text-slate-500">Netto</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    <TableEmptyRow v-if="!data.data || data.data.length === 0" :colspan="10" />
                    <tr v-for="(item, idx) in data.data" :key="item.TransactionID" class="hover:bg-slate-50/70">
                        <td class="px-3 py-2.5 text-center text-slate-500">{{ (data.from || 1) + idx }}</td>
                        <td class="px-3 py-2.5 text-center font-mono font-semibold text-[#138496] whitespace-nowrap">{{ item.TransactionID }}</td>
                        <td class="px-3 py-2.5 text-center text-slate-600 whitespace-nowrap">{{ item.TransactionDate }}</td>
                        <td class="px-3 py-2.5 text-center text-slate-600 whitespace-nowrap">{{ item.TransactionDateOut }}</td>
                        <td class="px-3 py-2.5 font-bold text-slate-900 whitespace-nowrap">{{ item.TruckNo }}</td>
                        <td class="px-3 py-2.5 text-slate-700 whitespace-nowrap">{{ item.CompanyName || '[deleted]' }}</td>
                        <td class="px-3 py-2.5 text-slate-700 whitespace-nowrap">{{ item.MaterialName || '[deleted]' }}</td>
                        <td class="px-3 py-2.5 text-right font-mono">{{ formatKg(item.Gross) }}</td>
                        <td class="px-3 py-2.5 text-right font-mono">{{ formatKg(item.Tare) }}</td>
                        <td class="px-3 py-2.5 text-right font-mono font-bold text-[#138496]">{{ formatKg(item.Nett) }}</td>
                    </tr>
                </tbody>
            </table>
        </TableCard>
    </AuthenticatedLayout>
</template>
