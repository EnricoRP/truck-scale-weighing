<script setup>
import { ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import axios from 'axios';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import AppButton from '@/Components/Atoms/AppButton.vue';
import CodeBadge from '@/Components/Atoms/CodeBadge.vue';
import InputLabel from '@/Components/Atoms/InputLabel.vue';
import TextInput from '@/Components/Atoms/TextInput.vue';
import ConfirmDialog from '@/Components/Molecules/ConfirmDialog.vue';
import PageHeader from '@/Components/Molecules/PageHeader.vue';
import SearchableSelect from '@/Components/Molecules/SearchableSelect.vue';
import TableEmptyRow from '@/Components/Molecules/TableEmptyRow.vue';
import TableCard from '@/Components/Organisms/TableCard.vue';
import { formatKg } from '@/Utils/numberFormat';
import { Download, RefreshCw, Pencil } from 'lucide-vue-next';

const props = defineProps({
    title: { type: String, required: true },
    weighingCount: { type: Number, default: 0 },
    data: { type: Object, required: true },
    companies: { type: Array, default: () => [] },
    materials: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({}) },
});

const page = usePage();
const perPage = ref(Number(props.filters.per_page || 15));
const refreshing = ref(false);
const editModalOpen = ref(false);
const savingEdit = ref(false);
const editForm = ref({
    TransactionID: '',
    TransactionDate: '',
    TruckNo: '',
    CompanyID: '',
    MaterialID: '',
    DriverName: '',
    Remark1: '',
    Gross: 0,
    Tare: 0,
    Nett: 0,
    EditReason: '',
});

const changePerPage = () => {
    router.get(route('report.weighing1'), { per_page: perPage.value }, { preserveState: true, replace: true });
};

const refreshData = () => {
    refreshing.value = true;
    router.reload({
        only: ['data', 'weighingCount'],
        onFinish: () => { refreshing.value = false; },
    });
};

const openEditModal = async (txId) => {
    try {
        const res = await axios.post(route('report.weighing1edit'), { TransactionID: txId });
        if (res.data?.status === 'success' && res.data.data_model) {
            const d = res.data.data_model;
            editForm.value = {
                TransactionID: d.TransactionID,
                TransactionDate: d.TransactionDate || '',
                TruckNo: d.TruckNo || '',
                CompanyID: d.CompanyID || '',
                MaterialID: d.MaterialID || '',
                DriverName: d.DriverName || '',
                Remark1: d.Remark1 || '',
                Gross: Number(d.Gross || 0),
                Tare: Number(d.Tare || 0),
                Nett: Number(d.Nett || 0),
                EditReason: '',
            };
            editModalOpen.value = true;
        }
    } catch {
        // Abaikan error
    }
};

const saveQuickEdit = async () => {
    savingEdit.value = true;
    try {
        const res = await axios.post(route('report.weighing1store'), editForm.value);
        if (res.data?.status === 'success') {
            editModalOpen.value = false;
            router.reload({ only: ['data', 'weighingCount'] });
        }
    } finally {
        savingEdit.value = false;
    }
};

const exportExcel = () => {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = route('report.exportExcel');
    form.target = '_blank';
    Object.entries({ _token: page.props.csrf_token, report: 'weighingOne' }).forEach(([k, v]) => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = k;
        input.value = v;
        form.appendChild(input);
    });
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
};
</script>

<template>
    <AuthenticatedLayout title="Laporan Belum Timbang 2" menu="report">
        <PageHeader
            :title="title"
            :breadcrumbs="[
                { label: 'Home', url: route('home') },
                { label: 'Belum Timbang II', active: true },
            ]"
        />

        <TableCard
            title="Kendaraan Status Open"
            :total="weighingCount"
            total-label="kendaraan"
            :show-search="false"
            v-model:per-page="perPage"
            :pagination="data"
            @change-per-page="changePerPage"
        >
            <template #actions>
                <AppButton variant="outline" size="sm" @click="refreshData">
                    <RefreshCw class="h-3.5 w-3.5" :class="{ 'animate-spin': refreshing }" />
                    <span>Refresh</span>
                </AppButton>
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
                        <th class="text-center">Masuk</th>
                        <th class="text-left">No. Polisi</th>
                        <th class="text-left">Perusahaan</th>
                        <th class="text-left">Material</th>
                        <th class="text-right">Berat 1</th>
                        <th class="text-left">Sopir</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <TableEmptyRow v-if="!data.data || data.data.length === 0" :colspan="9" />
                    <tr v-for="(item, idx) in data.data" :key="item.TransactionID">
                        <td class="text-center text-ink-muted">{{ (data.from || 1) + idx }}</td>
                        <td class="text-center whitespace-nowrap"><CodeBadge>{{ item.TransactionID }}</CodeBadge></td>
                        <td class="text-center text-ink-muted whitespace-nowrap">{{ item.TransactionDate }}</td>
                        <td class="font-bold text-ink-strong whitespace-nowrap">{{ item.TruckNo }}</td>
                        <td class="text-ink whitespace-nowrap">{{ item.CompanyName || '-' }}</td>
                        <td class="text-ink whitespace-nowrap">{{ item.MaterialName || '-' }}</td>
                        <td class="text-right font-mono font-semibold">{{ formatKg(item.Gross) }}</td>
                        <td class="text-ink-muted whitespace-nowrap">{{ item.DriverName || '-' }}</td>
                        <td class="text-center">
                            <AppButton variant="outline-warning" size="xs" @click="openEditModal(item.TransactionID)">
                                <Pencil class="h-3.5 w-3.5" />
                                <span>Edit</span>
                            </AppButton>
                        </td>
                    </tr>
                </tbody>
            </table>
        </TableCard>

        <ConfirmDialog
            :open="editModalOpen"
            type="info"
            :title="`Edit Transaksi ${editForm.TransactionID}`"
            confirm-text="Simpan Perubahan"
            :show-cancel="true"
            :processing="savingEdit"
            @confirm="saveQuickEdit"
            @cancel="editModalOpen = false"
            @close="editModalOpen = false"
        >
            <div class="space-y-3 mt-2">
                <div>
                    <InputLabel value="No. Polisi" />
                    <TextInput v-model="editForm.TruckNo" @input="editForm.TruckNo = editForm.TruckNo.toUpperCase()" />
                </div>
                <div>
                    <InputLabel value="Perusahaan" />
                    <SearchableSelect v-model="editForm.CompanyID" :options="companies" />
                </div>
                <div>
                    <InputLabel value="Material" />
                    <SearchableSelect v-model="editForm.MaterialID" :options="materials" />
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <InputLabel value="Driver" />
                        <TextInput v-model="editForm.DriverName" />
                    </div>
                    <div>
                        <InputLabel value="Berat 1 (Kg)" />
                        <TextInput type="number" step="0.1" v-model="editForm.Gross" />
                    </div>
                </div>
                <div>
                    <InputLabel value="Keterangan" />
                    <TextInput v-model="editForm.Remark1" />
                </div>
                <div>
                    <InputLabel value="Alasan Edit" />
                    <TextInput v-model="editForm.EditReason" placeholder="Alasan perubahan" />
                </div>
            </div>
        </ConfirmDialog>
    </AuthenticatedLayout>
</template>
