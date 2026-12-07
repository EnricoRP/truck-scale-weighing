<script setup>
import { ref, computed } from 'vue';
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
    currentData: { type: Object, required: true },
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

const draftTransactionId = ref(props.currentData?.TransactionID || '');
const draftTransactionDate = ref(props.todayDate);

const transactionId = ref(props.currentData?.TransactionID || '');
const transactionIdWeight2 = ref('');
const transactionDate = ref(props.todayDate);
const truckNo = ref('');
const companyId = ref('');
const materialId = ref('');
const driverName = ref('');
const remark1 = ref('');
const gross = ref(0);
const tare = ref(0);
const nett = ref(0);

const openTransactions = ref([...props.dataNotComplete]);
const selectedRowId = ref('');
const isSaving = ref(false);
const duplicateTruckBlocked = ref(false);
const invalidFields = ref({});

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

const isTimbang2Mode = computed(() => Boolean(transactionIdWeight2.value));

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
    transactionId.value = draftTransactionId.value;
    transactionIdWeight2.value = '';
    transactionDate.value = draftTransactionDate.value;
    truckNo.value = '';
    companyId.value = '';
    materialId.value = '';
    driverName.value = '';
    remark1.value = '';
    gross.value = 0;
    tare.value = 0;
    nett.value = 0;
    selectedRowId.value = '';
    duplicateTruckBlocked.value = false;
    invalidFields.value = {};
};

const selectOpenRow = async (item) => {
    resetForm();
    selectedRowId.value = item.TransactionID;
    try {
        const res = await axios.post(route('weighing.show'), { TransactionID: item.TransactionID });
        if (res.data?.status === 'success' && res.data.data) {
            const d = res.data.data;
            transactionId.value = d.TransactionID;
            transactionIdWeight2.value = d.TransactionID;
            transactionDate.value = d.TransactionDate ? d.TransactionDate.slice(0, 10).split('-').reverse().join('-') : props.todayDate;
            truckNo.value = d.TruckNo || '';
            companyId.value = d.CompanyID || '';
            materialId.value = d.MaterialID || '';
            driverName.value = d.DriverName || '';
            remark1.value = d.Remark1 || '';
            gross.value = Number(d.Gross || 0);
        }
    } catch {
        showAlert('danger', 'Gagal', 'Gagal mengambil data transaksi.');
    }
};

let truckCheckTimer = null;
const onTruckNoInput = () => {
    truckNo.value = truckNo.value.toUpperCase();
    clearTimeout(truckCheckTimer);
    const val = truckNo.value.trim();
    if (!val || isTimbang2Mode.value) {
        duplicateTruckBlocked.value = false;
        return;
    }

    truckCheckTimer = setTimeout(async () => {
        try {
            const res = await axios.post(route('weighing.checkByTruckNum'), { TruckNo: val });
            if (res.data?.status === 'success' && res.data.data_count > 0) {
                duplicateTruckBlocked.value = true;
                showAlert('warning', 'Perhatian!', 'Kendaraan dengan nomor polisi ini sudah melakukan timbang 1!');
            } else {
                duplicateTruckBlocked.value = false;
            }
        } catch {
            duplicateTruckBlocked.value = false;
        }
    }, 350);
};

const executeSave = async () => {
    dialog.value.open = false;
    isSaving.value = true;
    try {
        const payload = {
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
        };
        const res = await axios.post(route('weighing.store'), payload);
        if (res.data?.status === 'success') {
            if (res.data.new_data?.TransactionID) {
                draftTransactionId.value = res.data.new_data.TransactionID;
            }
            resetForm();
            await refreshNotComplete();
            showAlert('success', 'Berhasil', 'Data penimbangan telah disimpan.');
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
    const currentLive = Number(numericWeight.value || 0);

    if (isTimbang2Mode.value) {
        tare.value = currentLive;
        nett.value = Math.abs(Number(gross.value || 0) - Number(tare.value || 0));
    } else {
        gross.value = currentLive;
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
        showAlert('warning', 'Perhatian!', 'Mohon periksa kembali input Anda. Semua kolom bertanda (*) wajib diisi.');
        return;
    }

    dialog.value = {
        open: true,
        type: 'success',
        title: 'Konfirmasi Simpan',
        message: 'Apakah yakin akan menyimpan penimbangan ini?',
        showCancel: true,
        confirmText: 'Simpan',
        onConfirm: executeSave,
    };
};
</script>

<template>
    <AuthenticatedLayout title="Penimbangan Masuk" menu="weighing">
        <PageHeader
            title="Transaksi Penimbangan 1 (Masuk)"
            description="Catat berat masuk kendaraan menggunakan pembacaan timbangan PLC realtime"
            :breadcrumbs="[
                { label: 'Home', url: route('home') },
                { label: 'Penimbangan Masuk', active: true },
            ]"
        />

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <!-- Left Form -->
            <div class="lg:col-span-6">
                <div class="rounded-2xl border border-slate-200/80 border-t-[3px] border-t-[#17a2b8] bg-white p-6 shadow-sm space-y-4">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <InputLabel for-id="TransactionID" value="ID Transaksi" />
                            <TextInput id="TransactionID" v-model="transactionId" readonly class="font-mono font-bold text-[#138496]" />
                        </div>
                        <div>
                            <InputLabel for-id="TransactionDate" value="Tanggal" />
                            <TextInput id="TransactionDate" v-model="transactionDate" readonly />
                        </div>
                    </div>

                    <div>
                        <InputLabel for-id="TruckNo" value="No. Polisi" required />
                        <TextInput
                            id="TruckNo"
                            v-model="truckNo"
                            @input="onTruckNoInput"
                            :invalid="Boolean(invalidFields.TruckNo)"
                            placeholder="Contoh: N-1234-AB"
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
                            <TextInput
                                id="DriverName"
                                v-model="driverName"
                                :invalid="Boolean(invalidFields.DriverName)"
                                placeholder="Nama pengemudi"
                            />
                        </div>
                        <div>
                            <InputLabel for-id="Remark1" value="Keterangan" />
                            <TextInput id="Remark1" v-model="remark1" placeholder="Opsional" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-3 border-t border-slate-100 pt-4 sm:grid-cols-3">
                        <div class="rounded-xl bg-slate-50 p-3 border border-slate-200/70">
                            <span class="block text-[11px] font-bold uppercase text-slate-500">Berat 1 (Gross)</span>
                            <span class="mt-1 block font-mono text-lg font-extrabold text-slate-900 tabular-nums">{{ formatKg(gross) }} KG</span>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-3 border border-slate-200/70">
                            <span class="block text-[11px] font-bold uppercase text-slate-500">Berat 2 (Tare)</span>
                            <span class="mt-1 block font-mono text-lg font-extrabold text-slate-500 tabular-nums">{{ formatKg(tare) }} KG</span>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-3 border border-slate-200/70">
                            <span class="block text-[11px] font-bold uppercase text-slate-500">Berat Netto</span>
                            <span class="mt-1 block font-mono text-lg font-extrabold text-[#138496] tabular-nums">{{ formatKg(nett) }} KG</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-4">
                        <SecondaryButton @click="resetForm">
                            <RotateCcw class="h-4 w-4" />
                            <span>Batal</span>
                        </SecondaryButton>
                        <PrimaryButton
                            variant="emerald"
                            :processing="isSaving"
                            :disabled="duplicateTruckBlocked"
                            @click="handleSaveClick"
                        >
                            <CheckCircle2 class="h-4 w-4" />
                            <span>{{ isTimbang2Mode ? 'Simpan Timbang 2' : 'Timbang Masuk' }}</span>
                        </PrimaryButton>
                    </div>
                </div>
            </div>

            <!-- Right: Live Scale + Open Trucks Table -->
            <div class="lg:col-span-6 space-y-5">
                <ScaleMonitorCard
                    variant="masuk"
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
