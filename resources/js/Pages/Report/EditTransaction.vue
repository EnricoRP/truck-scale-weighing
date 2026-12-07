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
    data: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
});

const page = usePage();
const dateStart = ref(props.filters.date_out_start || '');
const dateEnd = ref(props.filters.date_out_end || '');
const perPage = ref(Number(props.filters.per_page || 15));

const applyFilter = () => {
    router.get(
        route('report.editTransaction'),
        { date_out_start: dateStart.value, date_out_end: dateEnd.value, per_page: perPage.value },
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
        report: 'editTransaction',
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
    <AuthenticatedLayout title="Laporan Koreksi Data" menu="report">
        <PageHeader
            :title="`${title} — ${dateRange}`"
            :breadcrumbs="[
                { label: 'Home', url: route('home') },
                { label: 'Laporan Koreksi Data', active: true },
            ]"
        />

        <TableCard
            title="Riwayat Koreksi Data"
            :total="weighingCount"
            total-label="koreksi"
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
                        <th class="text-center">ID Transaksi</th>
                        <th class="text-center">Seq</th>
                        <th class="text-right">Berat 1</th>
                        <th class="text-right">Berat 2</th>
                        <th class="text-right">Nett</th>
                        <th class="text-center">Tipe Edit</th>
                        <th class="text-left">Alasan Edit</th>
                        <th class="text-center">Waktu Edit</th>
                        <th class="text-left">User</th>
                    </tr>
                </thead>
                <tbody>
                    <TableEmptyRow v-if="!data.data || data.data.length === 0" :colspan="10" />
                    <tr v-for="(item, idx) in data.data" :key="item.id">
                        <td class="text-center text-ink-muted">{{ (data.from || 1) + idx }}</td>
                        <td class="text-center whitespace-nowrap"><CodeBadge>{{ item.TransactionID }}</CodeBadge></td>
                        <td class="text-center font-bold text-ink">{{ item.Sequence }}</td>
                        <td class="text-right font-mono">{{ formatKg(item.Gross) }}</td>
                        <td class="text-right font-mono">{{ formatKg(item.Tare) }}</td>
                        <td class="text-right font-mono font-bold text-brand-ink">{{ formatKg(item.Nett) }}</td>
                        <td class="text-center">
                            <BadgeChip variant="warning">{{ item.EditReasonType || '-' }}</BadgeChip>
                        </td>
                        <td class="text-ink">{{ item.EditReason || '-' }}</td>
                        <td class="text-center text-ink-muted whitespace-nowrap">{{ item.dtModified }}</td>
                        <td class="text-ink-muted whitespace-nowrap">{{ item.name || '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </TableCard>
    </AuthenticatedLayout>
</template>
