<script setup>
import { ref } from 'vue';
import axios from 'axios';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PageHeader from '@/Components/Molecules/PageHeader.vue';
import ScaleMonitorCard from '@/Components/Organisms/ScaleMonitorCard.vue';
import SearchableSelect from '@/Components/Molecules/SearchableSelect.vue';
import ConfirmDialog from '@/Components/Molecules/ConfirmDialog.vue';
import InputLabel from '@/Components/Atoms/InputLabel.vue';
import TextInput from '@/Components/Atoms/TextInput.vue';
import PrimaryButton from '@/Components/Atoms/PrimaryButton.vue';
import SecondaryButton from '@/Components/Atoms/SecondaryButton.vue';
import BadgeChip from '@/Components/Atoms/BadgeChip.vue';
import { useTruckScaleStream } from '@/Composables/useTruckScaleStream';
import { formatKg } from '@/Utils/numberFormat';
import { CheckCircle2, RotateCcw, Truck } from 'lucide-vue-next';

const props = defineProps({
    todayDate: { type: String, required: true },
    dataNotComplete: { type: Array, default: () => [] },
    companies: { type: Array, default: () => [] },
    materials: { type: Array, default: () => [] },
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
    activeMode,
} = useTruckScaleStream();

const transactionId = ref('');
const transactionDate = ref('');
const truckNo = ref('');
const companyId = ref('');
const materialId = ref('');
const driverName = ref('');
const remark1 = ref('');
const gross = ref(0);
const tare = ref(0);
const nett = ref(0);
const isManualWeightMode = ref(false);

const openTransactions = ref([...props.dataNotComplete]);
const selectedRowId = ref('');
const isSaving = ref(false);
const invalidFields = ref({});
const printHtml = ref('');

const dialog = ref({
    open: false,
    type: 'info',
    title: '',
    message: '',
    showCancel: false,
    confirmText: 'OK',
    onConfirm: null,
});

const showAlert = (type, title, message) => {
    dialog.value = {
        open: true,
        type,
        title,
        message,
        showCancel: false,
        confirmText: 'OK',
        onConfirm: () => { dialog.value.open = false; },
    };
};

const refreshNotComplete = async () => {
    try {
        const res = await axios.get(route('weighing.getNotComplete'));
        if (res.data?.status === 'success' && Array.isArray(res.data.data)) {
            openTransactions.value = res.data.data.map((t) => ({
                id: t.id,
                TransactionID: t.TransactionID,
                TransactionDate: t.TransactionDate,
                TransactionDateFormatted: t.TransactionDate ? new Date(t.TransactionDate).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }) : '-',
                TruckNo: t.TruckNo,
                CompanyName: t.CompanyName || '[invalid company]',
                Gross: Number(t.Gross || 0),
            }));
        } else {
            openTransactions.value = [];
        }
    } catch {
        // Abaikan error refresh minor
    }
};

const resetForm = () => {
    transactionId.value = '';
    transactionDate.value = '';
    truckNo.value = '';
    companyId.value = '';
    materialId.value = '';
    driverName.value = '';
    remark1.value = '';
    gross.value = 0;
    tare.value = 0;
    nett.value = 0;
    isManualWeightMode.value = false;
    selectedRowId.value = '';
    invalidFields.value = {};
};

const applyTransactionData = (d) => {
    transactionId.value = d.TransactionID || '';
    transactionDate.value = d.TransactionDate ? d.TransactionDate.slice(0, 10).split('-').reverse().join('-') : '';
    truckNo.value = d.TruckNo || '';
    companyId.value = d.CompanyID || '';
    materialId.value = d.MaterialID || '';
    driverName.value = d.DriverName || '';
    remark1.value = d.Remark1 || '';
    gross.value = Number(d.Gross || 0);
    tare.value = 0;
    nett.value = 0;
    isManualWeightMode.value = false;
};

const selectOpenRow = async (item) => {
    resetForm();
    selectedRowId.value = item.TransactionID;
    try {
        const res = await axios.post(route('weighing.show'), { TransactionID: item.TransactionID });
        if (res.data?.status === 'success' && res.data.data) {
            applyTransactionData(res.data.data);
        }
    } catch {
        showAlert('danger', 'Gagal', 'Gagal mengambil data transaksi.');
    }
};

let truckLookupTimer = null;
const onTruckNoInput = () => {
    truckNo.value = truckNo.value.toUpperCase();
    clearTimeout(truckLookupTimer);
    const val = truckNo.value.trim();
    if (!val) {
        resetForm();
        return;
    }

    truckLookupTimer = setTimeout(async () => {
        try {
            const res = await axios.post(route('weighing.showByTruckNum'), { TruckNo: val });
            if (res.data?.status === 'success' && res.data.data) {
                applyTransactionData(res.data.data);
                selectedRowId.value = res.data.data.TransactionID;
            }
        } catch {
            // Abaikan jika tidak cocok
        }
    }, 350);
};

const onTareInput = () => {
    const t = Number(tare.value || 0);
    if (t > 0) {
        isManualWeightMode.value = true;
        nett.value = Math.abs(Number(gross.value || 0) - t);
    } else {
        isManualWeightMode.value = false;
        nett.value = 0;
    }
};

const onNettInput = () => {
    const n = Number(nett.value || 0);
    if (n > 0) {
        isManualWeightMode.value = true;
        tare.value = Math.max(0, Number(gross.value || 0) - n);
    } else {
        isManualWeightMode.value = false;
    }
};

const printReceiptInline = async (txId) => {
    try {
        const res = await axios.post(route('report.print'), { id: txId, ret: 'json' });
        if (res.data?.status === 'success' && res.data.view) {
            printHtml.value = res.data.view;
            setTimeout(() => window.print(), 400);
        }
    } catch {
        // Abaikan jika gagal auto-print
    }
};

const executeSave = async () => {
    dialog.value.open = false;
    isSaving.value = true;
    try {
        const res = await axios.post(route('weighing.store'), {
            TransactionID: transactionId.value,
            TransactionDate: transactionDate.value,
            TruckNo: truckNo.value,
            CompanyID: companyId.value,
            MaterialID: materialId.value,
            DriverName: driverName.value,
            Remark1: remark1.value,
            Gross: Number(gross.value || 0),
            Tare: Number(tare.value || 0),
            Nett: Number(nett.value || 0),
        });

        if (res.data?.status === 'success') {
            const savedId = res.data.saved_data?.TransactionID;
            resetForm();
            await refreshNotComplete();
            showAlert('success', 'Berhasil', 'Data penimbangan keluar berhasil disimpan.');
            if (savedId) {
                await printReceiptInline(savedId);
            }
        } else {
            showAlert('danger', 'Gagal', res.data?.message || 'Data gagal disimpan.');
        }
    } catch (e) {
        showAlert('danger', 'Gagal', e.response?.data?.message || 'Terjadi kesalahan saat menyimpan data.');
    } finally {
        isSaving.value = false;
    }
};

const handleSaveClick = () => {
    if (!transactionId.value) {
        showAlert('warning', 'Perhatian!', 'Mohon pilih data truk yang belum ditimbang terlebih dahulu!');
        return;
    }

    if (!isManualWeightMode.value) {
        const live = Number(numericWeight.value || 0);
        tare.value = live;
        nett.value = Math.abs(Number(gross.value || 0) - live);
    }

    if (!isStable.value) {
        showAlert('warning', 'Perhatian!', 'Belum stabil!');
        return;
    }

    const errors = {};
    if (!truckNo.value.trim()) errors.TruckNo = true;
    if (!companyId.value) errors.CompanyID = true;
    if (!materialId.value) errors.MaterialID = true;
    if (!driverName.value.trim()) errors.DriverName = true;

    invalidFields.value = errors;
    if (Object.keys(errors).length > 0) {
        showAlert('warning', 'Perhatian!', 'Mohon periksa kembali input Anda.');
        return;
    }

    dialog.value = {
        open: true,
        type: 'success',
        title: 'Konfirmasi Timbang Keluar',
        message: `Simpan timbang keluar untuk <b>${truckNo.value}</b> dengan Netto <b>${formatKg(nett.value)} Kg</b>?`,
        showCancel: true,
        confirmText: 'Simpan',
        onConfirm: executeSave,
    };
};
</script>

<template>
    <AuthenticatedLayout title="Penimbangan Keluar" menu="weighing">
        <div class="no-print">
            <PageHeader
                title="Transaksi Penimbangan 2 (Keluar)"
                description="Pilih kendaraan dari daftar atau ketik nomor polisi, lalu simpan berat keluar & cetak tiket"
                :breadcrumbs="[
                    { label: 'Home', url: route('home') },
                    { label: 'Penimbangan Keluar', active: true },
                ]"
            />

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <!-- Left Form -->
                <div class="lg:col-span-6">
                    <div class="rounded-2xl border border-slate-200/80 border-t-[3px] border-t-[#17a2b8] bg-white p-6 shadow-sm space-y-4">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <InputLabel for-id="TransactionID" value="ID Transaksi" />
                                <TextInput id="TransactionID" v-model="transactionId" readonly placeholder="Pilih transaksi" class="font-mono font-bold text-[#138496]" />
                            </div>
                            <div>
                                <InputLabel for-id="TransactionDate" value="Tanggal Masuk" />
                                <TextInput id="TransactionDate" v-model="transactionDate" readonly placeholder="Tanggal" />
                            </div>
                        </div>

                        <div>
                            <InputLabel for-id="TruckNo" value="No. Polisi" required />
                            <TextInput
                                id="TruckNo"
                                v-model="truckNo"
                                @input="onTruckNoInput"
                                :invalid="Boolean(invalidFields.TruckNo)"
                                placeholder="Ketik No. Polisi atau pilih dari tabel kanan"
                                class="text-base font-bold uppercase tracking-wide"
                            />
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <InputLabel value="Nama Perusahaan" required />
                                <SearchableSelect
                                    v-model="companyId"
                                    :options="companies"
                                    :invalid="Boolean(invalidFields.CompanyID)"
                                    placeholder="Pilih Perusahaan..."
                                />
                            </div>
                            <div>
                                <InputLabel value="Nama Material" required />
                                <SearchableSelect
                                    v-model="materialId"
                                    :options="materials"
                                    :invalid="Boolean(invalidFields.MaterialID)"
                                    placeholder="Pilih Material..."
                                />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <InputLabel for-id="DriverName" value="Nama Driver" required />
                                <TextInput id="DriverName" v-model="driverName" :invalid="Boolean(invalidFields.DriverName)" />
                            </div>
                            <div>
                                <InputLabel for-id="Remark1" value="Keterangan" />
                                <TextInput id="Remark1" v-model="remark1" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 border-t border-slate-100 pt-4 sm:grid-cols-3">
                            <div>
                                <InputLabel for-id="Gross" value="Berat 1 (Kg)" />
                                <TextInput id="Gross" :model-value="formatKg(gross)" readonly class="font-mono font-bold" />
                            </div>
                            <div>
                                <InputLabel for-id="Tare" value="Berat 2 (Kg)" />
                                <TextInput id="Tare" type="number" step="0.1" v-model="tare" @input="onTareInput" class="font-mono font-bold" />
                            </div>
                            <div>
                                <InputLabel for-id="Nett" value="Berat Netto (Kg)" />
                                <TextInput id="Nett" type="number" step="0.1" v-model="nett" @input="onNettInput" class="font-mono font-bold text-[#138496]" />
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-4">
                            <SecondaryButton @click="resetForm">
                                <RotateCcw class="h-4 w-4" />
                                <span>Batal</span>
                            </SecondaryButton>
                            <PrimaryButton variant="primary" :processing="isSaving" @click="handleSaveClick">
                                <CheckCircle2 class="h-4 w-4" />
                                <span>Timbang Keluar</span>
                            </PrimaryButton>
                        </div>
                    </div>
                </div>

                <!-- Right: Scale + Open Trucks -->
                <div class="lg:col-span-6 space-y-5">
                    <ScaleMonitorCard
                        variant="keluar"
                        :formatted-weight="formattedWeight"
                        :unit="weightUnit"
                        :is-stable="isStable"
                        :ws-status="wsStatus"
                        :ws-connected="wsConnected"
                        :plc-status-label="plcStatusLabel"
                        :plc-status-tone="plcStatusTone"
                        :mode="activeMode"
                    />

                    <div class="rounded-2xl border border-slate-200/80 border-t-[3px] border-t-[#17a2b8] bg-white shadow-sm overflow-hidden">
                        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5">
                            <div class="flex items-center gap-2">
                                <Truck class="h-4 w-4 text-[#17a2b8]" />
                                <h2 class="text-sm font-bold text-[#495057]">Data Truk Belum Timbang 2</h2>
                            </div>
                            <BadgeChip variant="amber">{{ openTransactions.length }} Open</BadgeChip>
                        </div>
                        <div class="max-h-72 overflow-y-auto">
                            <table class="min-w-full divide-y divide-slate-200 text-xs">
                                <thead class="bg-slate-50 sticky top-0">
                                    <tr>
                                        <th class="px-3 py-2.5 text-left font-bold uppercase text-slate-500">ID Transaksi</th>
                                        <th class="px-3 py-2.5 text-left font-bold uppercase text-slate-500">Tanggal</th>
                                        <th class="px-3 py-2.5 text-left font-bold uppercase text-slate-500">No. Polisi</th>
                                        <th class="px-3 py-2.5 text-left font-bold uppercase text-slate-500">Perusahaan</th>
                                        <th class="px-3 py-2.5 text-right font-bold uppercase text-slate-500">Berat I</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 bg-white">
                                    <tr v-if="openTransactions.length === 0">
                                        <td colspan="5" class="px-4 py-8 text-center text-slate-400">-- Belum ada data --</td>
                                    </tr>
                                    <tr
                                        v-for="row in openTransactions"
                                        :key="row.TransactionID"
                                        @click="selectOpenRow(row)"
                                        :class="[
                                            'cursor-pointer transition-colors',
                                            selectedRowId === row.TransactionID ? 'bg-[#e8f6f8] font-semibold' : 'hover:bg-slate-50',
                                        ]"
                                    >
                                        <td class="px-3 py-2.5 font-mono text-[#138496]">{{ row.TransactionID }}</td>
                                        <td class="px-3 py-2.5 text-slate-600 whitespace-nowrap">{{ row.TransactionDateFormatted }}</td>
                                        <td class="px-3 py-2.5 font-bold text-slate-900 whitespace-nowrap">{{ row.TruckNo }}</td>
                                        <td class="px-3 py-2.5 text-slate-700 truncate max-w-[140px]">{{ row.CompanyName }}</td>
                                        <td class="px-3 py-2.5 text-right font-mono text-slate-800 whitespace-nowrap">{{ formatKg(row.Gross) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Print Container (visible only during window.print) -->
        <div v-if="printHtml" class="hidden print:block" v-html="printHtml" />

        <ConfirmDialog
            :open="dialog.open"
            :type="dialog.type"
            :title="dialog.title"
            :message="dialog.message"
            :show-cancel="dialog.showCancel"
            :confirm-text="dialog.confirmText"
            @confirm="dialog.onConfirm && dialog.onConfirm()"
            @cancel="dialog.open = false"
            @close="dialog.open = false"
        />
    </AuthenticatedLayout>
</template>
