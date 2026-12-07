<script setup>
import { ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import axios from 'axios';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PageHeader from '@/Components/Molecules/PageHeader.vue';
import TableCard from '@/Components/Organisms/TableCard.vue';
import TableEmptyRow from '@/Components/Molecules/TableEmptyRow.vue';
import ConfirmDialog from '@/Components/Molecules/ConfirmDialog.vue';
import SearchableSelect from '@/Components/Molecules/SearchableSelect.vue';
import InputLabel from '@/Components/Atoms/InputLabel.vue';
import TextInput from '@/Components/Atoms/TextInput.vue';
import BadgeChip from '@/Components/Atoms/BadgeChip.vue';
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
                <button
                    type="button"
                    @click="refreshData"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50"
                >
                    <RefreshCw class="h-3.5 w-3.5" :class="{ 'animate-spin': refreshing }" />
                    <span>Refresh</span>
                </button>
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
                        <th class="px-3 py-3 text-center font-bold uppercase text-slate-500">ID Transaksi</th>
                        <th class="px-3 py-3 text-center font-bold uppercase text-slate-500">Masuk</th>
                        <th class="px-3 py-3 text-left font-bold uppercase text-slate-500">No. Polisi</th>
                        <th class="px-3 py-3 text-left font-bold uppercase text-slate-500">Perusahaan</th>
                        <th class="px-3 py-3 text-left font-bold uppercase text-slate-500">Material</th>
                        <th class="px-3 py-3 text-right font-bold uppercase text-slate-500">Berat 1</th>
                        <th class="px-3 py-3 text-left font-bold uppercase text-slate-500">Sopir</th>
                        <th class="px-3 py-3 text-center font-bold uppercase text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    <TableEmptyRow v-if="!data.data || data.data.length === 0" :colspan="9" />
                    <tr v-for="(item, idx) in data.data" :key="item.TransactionID" class="hover:bg-slate-50/70">
                        <td class="px-3 py-2.5 text-center text-slate-500">{{ (data.from || 1) + idx }}</td>
                        <td class="px-3 py-2.5 text-center font-mono font-semibold text-indigo-700 whitespace-nowrap">{{ item.TransactionID }}</td>
                        <td class="px-3 py-2.5 text-center text-slate-600 whitespace-nowrap">{{ item.TransactionDate }}</td>
                        <td class="px-3 py-2.5 font-bold text-slate-900 whitespace-nowrap">{{ item.TruckNo }}</td>
                        <td class="px-3 py-2.5 text-slate-700 whitespace-nowrap">{{ item.CompanyName || '-' }}</td>
                        <td class="px-3 py-2.5 text-slate-700 whitespace-nowrap">{{ item.MaterialName || '-' }}</td>
                        <td class="px-3 py-2.5 text-right font-mono font-semibold">{{ formatKg(item.Gross) }}</td>
                        <td class="px-3 py-2.5 text-slate-600 whitespace-nowrap">{{ item.DriverName || '-' }}</td>
                        <td class="px-3 py-2.5 text-center">
                            <button
                                type="button"
                                @click="openEditModal(item.TransactionID)"
                                class="inline-flex items-center gap-1 rounded-md border border-amber-200 bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 hover:bg-amber-100"
                            >
                                <Pencil class="h-3.5 w-3.5" />
                                <span>Edit</span>
                            </button>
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
