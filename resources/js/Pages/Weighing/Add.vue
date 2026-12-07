<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import axios from 'axios';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PageHeader from '@/Components/Molecules/PageHeader.vue';
import FormCard from '@/Components/Organisms/FormCard.vue';
import SearchableSelect from '@/Components/Molecules/SearchableSelect.vue';
import ConfirmDialog from '@/Components/Molecules/ConfirmDialog.vue';
import InputLabel from '@/Components/Atoms/InputLabel.vue';
import TextInput from '@/Components/Atoms/TextInput.vue';

const props = defineProps({
    todayDate: { type: String, required: true },
    companies: { type: Array, default: () => [] },
    materials: { type: Array, default: () => [] },
});

const transactionDate = ref(props.todayDate);
const truckNo = ref('');
const companyId = ref('');
const materialId = ref('');
const driverName = ref('');
const remark1 = ref('');
const gross = ref(0);
const tare = ref(0);
const nett = computed(() => Math.abs(Number(gross.value || 0) - Number(tare.value || 0)));

const isSaving = ref(false);
const dialog = ref({ open: false, type: 'info', title: '', message: '', onConfirm: null });

const showAlert = (type, title, message, onConfirm = null) => {
    dialog.value = {
        open: true,
        type,
        title,
        message,
        onConfirm: onConfirm || (() => { dialog.value.open = false; }),
    };
};

const submit = async () => {
    if (!truckNo.value.trim() || !companyId.value || !materialId.value || !driverName.value.trim()) {
        showAlert('warning', 'Perhatian!', 'Mohon lengkapi No. Polisi, Perusahaan, Material, dan Nama Driver.');
        return;
    }

    isSaving.value = true;
    try {
        const res = await axios.post(route('weighing.createStore'), {
            TransactionDate: transactionDate.value,
            TruckNo: truckNo.value.toUpperCase(),
            CompanyID: companyId.value,
            MaterialID: materialId.value,
            DriverName: driverName.value,
            Remark1: remark1.value,
            Gross: Number(gross.value || 0),
            Tare: Number(tare.value || 0),
            Nett: Number(nett.value || 0),
        });

        if (res.data?.status === 'success') {
            showAlert('success', 'Berhasil', `Transaksi <b>${res.data.saved_data?.TransactionID || ''}</b> berhasil ditambahkan.`, () => {
                dialog.value.open = false;
                router.visit(route('weighing.editList'));
            });
        } else {
            showAlert('danger', 'Gagal', res.data?.message || 'Gagal menyimpan data.');
        }
    } catch (e) {
        showAlert('danger', 'Gagal', e.response?.data?.message || 'Terjadi kesalahan saat menyimpan data.');
    } finally {
        isSaving.value = false;
    }
};
</script>

<template>
    <AuthenticatedLayout title="Tambah Transaksi Penimbangan" menu="weighing">
        <PageHeader
            title="Tambah Transaksi Penimbangan Manual"
            :breadcrumbs="[
                { label: 'Home', url: route('home') },
                { label: 'Edit Penimbangan', url: route('weighing.editList') },
                { label: 'Tambah Manual', active: true },
            ]"
        />

        <FormCard
            title="Form Transaksi Penimbangan Manual"
            :back-url="route('weighing.editList')"
            :processing="isSaving"
            @submit="submit"
        >
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                <div>
                    <InputLabel value="ID Transaksi" />
                    <TextInput model-value="AUTO" readonly class="font-mono font-bold text-indigo-700" />
                </div>
                <div>
                    <InputLabel for-id="TransactionDate" value="Tanggal (dd-mm-yyyy)" required />
                    <TextInput id="TransactionDate" v-model="transactionDate" placeholder="dd-mm-yyyy" required />
                </div>
                <div>
                    <InputLabel for-id="TruckNo" value="No. Polisi" required />
                    <TextInput id="TruckNo" v-model="truckNo" @input="truckNo = truckNo.toUpperCase()" placeholder="N-1234-AB" class="uppercase font-bold" required />
                </div>

                <div>
                    <InputLabel value="Nama Perusahaan" required />
                    <SearchableSelect v-model="companyId" :options="companies" placeholder="Pilih Perusahaan..." />
                </div>
                <div>
                    <InputLabel value="Nama Material" required />
                    <SearchableSelect v-model="materialId" :options="materials" placeholder="Pilih Material..." />
                </div>
                <div>
                    <InputLabel for-id="DriverName" value="Nama Driver" required />
                    <TextInput id="DriverName" v-model="driverName" required />
                </div>

                <div class="sm:col-span-3">
                    <InputLabel for-id="Remark1" value="Keterangan" />
                    <TextInput id="Remark1" v-model="remark1" placeholder="Keterangan tambahan (opsional)" />
                </div>

                <div>
                    <InputLabel for-id="Gross" value="Berat Penimbangan I (Kg)" required />
                    <TextInput id="Gross" type="number" step="0.01" v-model="gross" class="font-mono font-bold" required />
                </div>
                <div>
                    <InputLabel for-id="Tare" value="Berat Penimbangan II (Kg)" required />
                    <TextInput id="Tare" type="number" step="0.01" v-model="tare" class="font-mono font-bold" required />
                </div>
                <div>
                    <InputLabel value="Berat Netto (Kg)" />
                    <TextInput :model-value="nett" readonly class="font-mono font-bold text-indigo-700" />
                </div>
            </div>
        </FormCard>

        <ConfirmDialog
            :open="dialog.open"
            :type="dialog.type"
            :title="dialog.title"
            :message="dialog.message"
            @confirm="dialog.onConfirm && dialog.onConfirm()"
            @close="dialog.open = false"
        />
    </AuthenticatedLayout>
</template>
