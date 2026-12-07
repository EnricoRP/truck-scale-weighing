<script setup>
import { ref, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';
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
import { useTruckScaleStream } from '@/Composables/useTruckScaleStream';
import { Save, RotateCcw } from 'lucide-vue-next';

const props = defineProps({
    TransactionID: { type: String, required: true },
    todayDate: { type: String, required: true },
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

const transactionId = ref(props.TransactionID);
const transactionDate = ref('');
const truckNo = ref('');
const companyId = ref('');
const materialId = ref('');
const driverName = ref('');
const remark1 = ref('');
const gross = ref(0);
const tare = ref(0);
const nett = ref(0);
const editReason = ref('');

const isSaving = ref(false);
const dialog = ref({ open: false, type: 'info', title: '', message: '', showCancel: false, confirmText: 'OK', onConfirm: null });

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

const loadTransaction = async () => {
    try {
        const res = await axios.post(route('weighing.show'), { TransactionID: props.TransactionID });
        if (res.data?.status === 'success' && res.data.data) {
            const d = res.data.data;
            transactionId.value = d.TransactionID;
            transactionDate.value = d.TransactionDate ? d.TransactionDate.slice(0, 10).split('-').reverse().join('-') : '';
            truckNo.value = d.TruckNo || '';
            companyId.value = d.CompanyID || '';
            materialId.value = d.MaterialID || '';
            driverName.value = d.DriverName || '';
            remark1.value = d.Remark1 || '';
            gross.value = Number(d.Gross || 0);
            tare.value = Number(d.Tare || 0);
            nett.value = Number(d.Nett || 0);
        }
    } catch {
        showAlert('danger', 'Gagal', 'Gagal mengambil detail transaksi.');
    }
};

onMounted(loadTransaction);

const recalcFromWeights = () => {
    nett.value = Math.abs(Number(gross.value || 0) - Number(tare.value || 0));
};

const recalcFromNett = () => {
    tare.value = Math.max(0, Number(gross.value || 0) - Number(nett.value || 0));
};

const saveCorrection = async (buttonType) => {
    dialog.value.open = false;
    isSaving.value = true;
    try {
        const res = await axios.post(route('weighing.editStore'), {
            button: buttonType,
            TransactionID: transactionId.value,
            TruckNo: truckNo.value.toUpperCase(),
            CompanyID: companyId.value,
            MaterialID: materialId.value,
            DriverName: driverName.value,
            Remark1: remark1.value,
            Gross: Number(gross.value || 0),
            Tare: Number(tare.value || 0),
            Nett: Number(nett.value || 0),
            EditReason: editReason.value.trim(),
        });

        if (res.data?.status === 'success') {
            dialog.value = {
                open: true,
                type: 'success',
                title: 'Berhasil',
                message: 'Koreksi transaksi berhasil disimpan.',
                showCancel: false,
                confirmText: 'OK',
                onConfirm: () => {
                    dialog.value.open = false;
                    router.visit(route('weighing.editList'));
                },
            };
        } else {
            showAlert('danger', 'Gagal', res.data?.message || 'Gagal menyimpan koreksi.');
        }
    } catch (e) {
        showAlert('danger', 'Gagal', e.response?.data?.message || 'Gagal menyimpan koreksi.');
    } finally {
        isSaving.value = false;
    }
};

const handleAction = (buttonType) => {
    if (!editReason.value.trim()) {
        showAlert('warning', 'Perhatian!', 'Alasan Edit wajib diisi sebelum menyimpan koreksi.');
        return;
    }
    if (!truckNo.value.trim() || !companyId.value || !materialId.value || !driverName.value.trim()) {
        showAlert('warning', 'Perhatian!', 'Mohon lengkapi No. Polisi, Perusahaan, Material, dan Nama Driver.');
        return;
    }

    const labels = {
        weighing1: 'Koreksi Timbang Masuk',
        weighing2: 'Koreksi Timbang Keluar',
        weighing_note: 'Simpan Koreksi Keterangan',
    };

    dialog.value = {
        open: true,
        type: 'warning',
        title: 'Konfirmasi Koreksi',
        message: `Jalankan <b>${labels[buttonType]}</b> untuk transaksi <b>${transactionId.value}</b>?`,
        showCancel: true,
        confirmText: 'Ya, Simpan',
        onConfirm: () => saveCorrection(buttonType),
    };
};

const useLiveForGross = () => {
    gross.value = Number(numericWeight.value || 0);
    recalcFromWeights();
};

const useLiveForTare = () => {
    tare.value = Number(numericWeight.value || 0);
    recalcFromWeights();
};
</script>

<template>
    <AuthenticatedLayout title="Edit / Koreksi Transaksi" menu="weighing">
        <PageHeader
            title="Edit / Koreksi Transaksi"
            :breadcrumbs="[
                { label: 'Home', url: route('home') },
                { label: 'Edit Penimbangan', url: route('weighing.editList') },
                { label: TransactionID, active: true },
            ]"
        />

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <div class="rounded-2xl border border-slate-200/80 border-t-[3px] border-t-[#17a2b8] bg-white p-6 shadow-sm space-y-4">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div>
                            <InputLabel value="ID Transaksi" />
                            <TextInput v-model="transactionId" readonly class="font-mono font-bold text-[#138496]" />
                        </div>
                        <div>
                            <InputLabel value="Tanggal" />
                            <TextInput v-model="transactionDate" readonly />
                        </div>
                        <div>
                            <InputLabel for-id="TruckNo" value="No. Polisi" required />
                            <TextInput id="TruckNo" v-model="truckNo" @input="truckNo = truckNo.toUpperCase()" class="uppercase font-bold" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <InputLabel value="Nama Perusahaan" required />
                            <SearchableSelect v-model="companyId" :options="companies" />
                        </div>
                        <div>
                            <InputLabel value="Nama Material" required />
                            <SearchableSelect v-model="materialId" :options="materials" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <InputLabel for-id="DriverName" value="Nama Driver" required />
                            <TextInput id="DriverName" v-model="driverName" />
                        </div>
                        <div>
                            <InputLabel for-id="Remark1" value="Keterangan" />
                            <TextInput id="Remark1" v-model="remark1" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 border-t border-slate-100 pt-4 sm:grid-cols-3">
                        <div>
                            <div class="flex items-center justify-between">
                                <InputLabel for-id="Gross" value="Berat 1 (Kg)" />
                                <button type="button" @click="useLiveForGross" class="text-[11px] font-semibold text-[#17a2b8] hover:underline mb-1">Ambil PLC</button>
                            </div>
                            <TextInput id="Gross" type="number" step="0.1" v-model="gross" @input="recalcFromWeights" class="font-mono font-bold" />
                        </div>
                        <div>
                            <div class="flex items-center justify-between">
                                <InputLabel for-id="Tare" value="Berat 2 (Kg)" />
                                <button type="button" @click="useLiveForTare" class="text-[11px] font-semibold text-[#17a2b8] hover:underline mb-1">Ambil PLC</button>
                            </div>
                            <TextInput id="Tare" type="number" step="0.1" v-model="tare" @input="recalcFromWeights" class="font-mono font-bold" />
                        </div>
                        <div>
                            <InputLabel for-id="Nett" value="Berat Netto (Kg)" />
                            <TextInput id="Nett" type="number" step="0.1" v-model="nett" @input="recalcFromNett" class="font-mono font-bold text-[#138496]" />
                        </div>
                    </div>

                    <div>
                        <InputLabel for-id="EditReason" value="Alasan Edit / Koreksi" required />
                        <TextInput id="EditReason" v-model="editReason" placeholder="Tuliskan alasan koreksi data..." />
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-2.5 border-t border-slate-100 pt-4">
                        <SecondaryButton @click="router.visit(route('weighing.editList'))">
                            <RotateCcw class="h-4 w-4" />
                            <span>Kembali</span>
                        </SecondaryButton>
                        <button
                            type="button"
                            :disabled="isSaving"
                            @click="handleAction('weighing_note')"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-[#868e96] px-3.5 py-2 text-xs font-semibold text-white hover:bg-[#727b84] disabled:opacity-50"
                        >
                            <Save class="h-3.5 w-3.5" />
                            <span>Simpan Ket.</span>
                        </button>
                        <PrimaryButton variant="success" :processing="isSaving" @click="handleAction('weighing1')">
                            <span>Timbang Masuk</span>
                        </PrimaryButton>
                        <PrimaryButton variant="primary" :processing="isSaving" @click="handleAction('weighing2')">
                            <span>Timbang Keluar</span>
                        </PrimaryButton>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5">
                <ScaleMonitorCard
                    variant="edit"
                    :formatted-weight="formattedWeight"
                    :unit="weightUnit"
                    :is-stable="isStable"
                    :ws-status="wsStatus"
                    :ws-connected="wsConnected"
                    :plc-status-label="plcStatusLabel"
                    :plc-status-tone="plcStatusTone"
                    :mode="activeMode"
                />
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
