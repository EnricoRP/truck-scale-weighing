<script setup>
import { ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import AppButton from '@/Components/Atoms/AppButton.vue';
import BadgeChip from '@/Components/Atoms/BadgeChip.vue';
import CodeBadge from '@/Components/Atoms/CodeBadge.vue';
import InputLabel from '@/Components/Atoms/InputLabel.vue';
import SelectInput from '@/Components/Atoms/SelectInput.vue';
import TextInput from '@/Components/Atoms/TextInput.vue';
import BaseCard from '@/Components/Molecules/BaseCard.vue';
import PageHeader from '@/Components/Molecules/PageHeader.vue';
import TableEmptyRow from '@/Components/Molecules/TableEmptyRow.vue';
import TableCard from '@/Components/Organisms/TableCard.vue';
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
        <BaseCard class="mb-4">
            <form @submit.prevent="applyFilter" class="grid grid-cols-1 gap-4 md:grid-cols-12 items-end">
                <div class="md:col-span-5">
                    <InputLabel value="Pilih Perusahaan (Ctrl+Klik untuk multi)" />
                    <SelectInput v-model="selectedCompanies" :multiple="true" :size="3" control-size="sm">
                        <option v-for="c in companies" :key="c.value" :value="c.value">{{ c.label }}</option>
                    </SelectInput>
                </div>
                <div class="md:col-span-2">
                    <InputLabel value="Tanggal Mulai" />
                    <TextInput type="date" v-model="dateStart" control-size="sm" />
                </div>
                <div class="md:col-span-2">
                    <InputLabel value="Tanggal Akhir" />
                    <TextInput type="date" v-model="dateEnd" control-size="sm" />
                </div>
                <div class="md:col-span-3 flex gap-2">
                    <AppButton type="submit" variant="primary" size="sm" class="flex-1">
                        <Search class="h-3.5 w-3.5" />
                        <span>Cari</span>
                    </AppButton>
                    <AppButton variant="success" size="sm" class="flex-1" @click="exportExcel">
                        <Download class="h-3.5 w-3.5" />
                        <span>Excel</span>
                    </AppButton>
                </div>
            </form>
        </BaseCard>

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
                <BadgeChip variant="success">Total Netto: {{ formatKg(totalNetto) }} Kg</BadgeChip>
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
                        <th class="text-right">Berat 1</th>
                        <th class="text-right">Berat 2</th>
                        <th class="text-right">Netto</th>
                    </tr>
                </thead>
                <tbody>
                    <TableEmptyRow v-if="!data.data || data.data.length === 0" :colspan="10" />
                    <tr v-for="(item, idx) in data.data" :key="item.TransactionID">
                        <td class="text-center text-ink-muted">{{ (data.from || 1) + idx }}</td>
                        <td class="text-center whitespace-nowrap"><CodeBadge>{{ item.TransactionID }}</CodeBadge></td>
                        <td class="text-center text-ink-muted whitespace-nowrap">{{ item.TransactionDate }}</td>
                        <td class="text-center text-ink-muted whitespace-nowrap">{{ item.TransactionDateOut }}</td>
                        <td class="font-bold text-ink-strong whitespace-nowrap">{{ item.TruckNo }}</td>
                        <td class="text-ink whitespace-nowrap">{{ item.CompanyName || '[deleted]' }}</td>
                        <td class="text-ink whitespace-nowrap">{{ item.MaterialName || '[deleted]' }}</td>
                        <td class="text-right font-mono">{{ formatKg(item.Gross) }}</td>
                        <td class="text-right font-mono">{{ formatKg(item.Tare) }}</td>
                        <td class="text-right font-mono font-bold text-brand-ink">{{ formatKg(item.Nett) }}</td>
                    </tr>
                </tbody>
            </table>
        </TableCard>
    </AuthenticatedLayout>
</template>
