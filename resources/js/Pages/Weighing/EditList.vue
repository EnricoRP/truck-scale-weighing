<script setup>
import { ref, computed } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import axios from 'axios';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import AppButton from '@/Components/Atoms/AppButton.vue';
import BadgeChip from '@/Components/Atoms/BadgeChip.vue';
import CodeBadge from '@/Components/Atoms/CodeBadge.vue';
import InputLabel from '@/Components/Atoms/InputLabel.vue';
import TextInput from '@/Components/Atoms/TextInput.vue';
import BaseCard from '@/Components/Molecules/BaseCard.vue';
import ConfirmDialog from '@/Components/Molecules/ConfirmDialog.vue';
import PageHeader from '@/Components/Molecules/PageHeader.vue';
import TableEmptyRow from '@/Components/Molecules/TableEmptyRow.vue';
import TableCard from '@/Components/Organisms/TableCard.vue';
import { formatKgInt } from '@/Utils/numberFormat';
import { Plus, Pencil, Trash2, Printer, Ban, Search } from 'lucide-vue-next';

const props = defineProps({
    data: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
});

const page = usePage();
const userLevel = computed(() => Number(page.props.auth?.user?.user_level ?? 3));
const isAdminOrSuper = computed(() => userLevel.value !== 3);

const dateStart = ref(props.filters.date_out_start || '');
const dateEnd = ref(props.filters.date_out_end || '');
const truckNo = ref(props.filters.TruckNo || '');
const perPage = ref(Number(props.filters.per_page || 15));
const selectedId = ref('');

const reasonModal = ref({
    open: false,
    mode: '', // 'delete' | 'print' | 'cancel2'
    title: '',
    type: 'warning',
    reason: '',
    processing: false,
});

const alertModal = ref({ open: false, type: 'warning', title: '', message: '' });
const showAlert = (type, title, message) => {
    alertModal.value = { open: true, type, title, message };
};

const applyFilter = () => {
    router.get(
        route('weighing.editList'),
        {
            date_out_start: dateStart.value,
            date_out_end: dateEnd.value,
            TruckNo: truckNo.value.toUpperCase(),
            per_page: perPage.value,
        },
        { preserveState: true, replace: true, preserveScroll: true }
    );
};

const requireSelection = () => {
    if (!selectedId.value) {
        showAlert('warning', 'Perhatian!', 'Mohon pilih salah satu data transaksi pada tabel terlebih dahulu.');
        return false;
    }
    return true;
};

const openEditPage = () => {
    if (!requireSelection()) return;
    router.get(route('weighing.edit', { TransactionID: selectedId.value }));
};

const openReasonDialog = (mode) => {
    if (!requireSelection()) return;
    const config = {
        delete: { title: 'Hapus Transaksi', type: 'danger' },
        print: { title: 'Cetak Tiket Penimbangan', type: 'info' },
        cancel2: { title: 'Batal Timbang 2', type: 'warning' },
    }[mode];

    reasonModal.value = {
        open: true,
        mode,
        title: config.title,
        type: config.type,
        reason: '',
        processing: false,
    };
};

const submitReasonAction = async () => {
    const mode = reasonModal.value.mode;
    const reason = reasonModal.value.reason.trim();
    if (!reason && mode !== 'print') {
        showAlert('warning', 'Perhatian!', 'Alasan wajib diisi.');
        return;
    }

    if (mode === 'print') {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = route('report.print');
        form.target = '_blank';

        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = page.props.csrf_token;
        form.appendChild(csrf);

        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = 'id';
        idInput.value = selectedId.value;
        form.appendChild(idInput);

        const reasonInput = document.createElement('input');
        reasonInput.type = 'hidden';
        reasonInput.name = 'EditReason';
        reasonInput.value = reason;
        form.appendChild(reasonInput);

        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
        reasonModal.value.open = false;
        return;
    }

    reasonModal.value.processing = true;
    try {
        const targetUrl = mode === 'delete' ? route('weighing.destroy') : route('weighing.editCancelWeighing2');
        const res = await axios.post(targetUrl, {
            TransactionID: selectedId.value,
            EditReason: reason,
        });

        reasonModal.value.open = false;
        if (res.data?.status === 'success') {
            selectedId.value = '';
            router.reload({ only: ['data'] });
            showAlert('success', 'Berhasil', mode === 'delete' ? 'Data transaksi berhasil dihapus.' : 'Timbang 2 berhasil dibatalkan.');
        } else {
            showAlert('danger', 'Gagal', res.data?.message || 'Operasi gagal.');
        }
    } catch {
        showAlert('danger', 'Gagal', 'Terjadi kesalahan saat memproses permintaan.');
    } finally {
        reasonModal.value.processing = false;
    }
};
</script>

<template>
    <AuthenticatedLayout title="Lihat / Edit Data Penimbangan" menu="weighing">
        <PageHeader
            title="Lihat / Edit Data Penimbangan"
            description="Klik baris transaksi untuk memilih data yang akan dikoreksi, dicetak ulang, atau dibatalkan timbang 2"
            :breadcrumbs="[
                { label: 'Home', url: route('home') },
                { label: 'Edit Penimbangan', active: true },
            ]"
        />

        <TableCard
            title="Daftar Transaksi Penimbangan"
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
                    <TextInput
                        type="text"
                        v-model="truckNo"
                        @input="truckNo = truckNo.toUpperCase()"
                        placeholder="No. Polisi"
                        control-size="sm"
                        class="w-32 uppercase"
                    />
                    <AppButton type="submit" variant="primary" size="sm">
                        <Search class="h-3.5 w-3.5" />
                        <span>Cari</span>
                    </AppButton>
                </form>
            </template>

            <table class="ts-table">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">ID</th>
                        <th class="text-center">Masuk</th>
                        <th class="text-center">Keluar</th>
                        <th class="text-left">No. Polisi</th>
                        <th class="text-left">Perusahaan</th>
                        <th class="text-left">Barang</th>
                        <th class="text-left">Keterangan</th>
                        <th class="text-right">Berat 1</th>
                        <th class="text-right">Berat 2</th>
                        <th class="text-right">Netto</th>
                        <th class="text-left">Clerk 1</th>
                        <th class="text-left">Clerk 2</th>
                    </tr>
                </thead>
                <tbody>
                    <TableEmptyRow v-if="!data.data || data.data.length === 0" :colspan="13" />
                    <tr
                        v-for="(item, idx) in data.data"
                        :key="item.TransactionID"
                        @click="selectedId = item.TransactionID"
                        :class="[
                            'cursor-pointer',
                            selectedId === item.TransactionID ? '!bg-brand-soft ring-1 ring-inset ring-brand' : '',
                        ]"
                    >
                        <td class="text-center text-ink-muted">{{ (data.from || 1) + idx }}</td>
                        <td class="text-center whitespace-nowrap"><CodeBadge>{{ item.TransactionID }}</CodeBadge></td>
                        <td class="text-center text-ink-muted whitespace-nowrap">{{ item.TransactionDate }}</td>
                        <td class="text-center text-ink-muted whitespace-nowrap">{{ item.TransactionDateOut }}</td>
                        <td class="font-bold text-ink-strong whitespace-nowrap">{{ item.TruckNo }}</td>
                        <td class="text-ink whitespace-nowrap">
                            <span v-if="item.CompanyName">{{ item.CompanyName }}</span>
                            <BadgeChip v-else variant="danger">[deleted company]</BadgeChip>
                        </td>
                        <td class="text-ink whitespace-nowrap">
                            <span v-if="item.MaterialName">{{ item.MaterialName }}</span>
                            <BadgeChip v-else variant="danger">[deleted material]</BadgeChip>
                        </td>
                        <td class="text-ink-muted max-w-[140px] truncate">{{ item.Remark1 || '-' }}</td>
                        <td class="text-right font-mono text-ink whitespace-nowrap">{{ formatKgInt(item.Gross) }}</td>
                        <td class="text-right font-mono text-ink whitespace-nowrap">{{ formatKgInt(item.Tare) }}</td>
                        <td class="text-right font-mono font-bold text-brand-ink whitespace-nowrap">{{ formatKgInt(item.Nett) }}</td>
                        <td class="text-ink-muted whitespace-nowrap">{{ item.user_add_name || '-' }}</td>
                        <td class="text-ink-muted whitespace-nowrap">{{ item.user_edit_name || '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </TableCard>

        <!-- Action Bar -->
        <BaseCard class="mt-4">
            <div class="flex flex-wrap items-center justify-center gap-3">
                <template v-if="isAdminOrSuper">
                    <AppButton :href="route('weighing.create')" variant="primary" size="sm">
                        <Plus class="h-3.5 w-3.5" />
                        <span>Tambah</span>
                    </AppButton>
                    <AppButton variant="warning" size="sm" @click="openEditPage">
                        <Pencil class="h-3.5 w-3.5" />
                        <span>View / Edit</span>
                    </AppButton>
                    <AppButton variant="danger" size="sm" @click="openReasonDialog('delete')">
                        <Trash2 class="h-3.5 w-3.5" />
                        <span>Hapus</span>
                    </AppButton>
                </template>

                <AppButton variant="brand" size="sm" @click="openReasonDialog('print')">
                    <Printer class="h-3.5 w-3.5" />
                    <span>Cetak</span>
                </AppButton>

                <AppButton variant="outline" size="sm" @click="openReasonDialog('cancel2')">
                    <Ban class="h-3.5 w-3.5" />
                    <span>Batal Timbang 2</span>
                </AppButton>
            </div>
        </BaseCard>

        <ConfirmDialog
            :open="reasonModal.open"
            :type="reasonModal.type"
            :title="reasonModal.title"
            :message="`Transaksi dipilih: <b>${selectedId}</b>`"
            confirm-text="Proses"
            :show-cancel="true"
            :processing="reasonModal.processing"
            @confirm="submitReasonAction"
            @cancel="reasonModal.open = false"
            @close="reasonModal.open = false"
        >
            <div>
                <InputLabel value="Alasan / Keterangan" />
                <TextInput v-model="reasonModal.reason" placeholder="Masukkan alasan..." />
            </div>
        </ConfirmDialog>

        <ConfirmDialog
            :open="alertModal.open"
            :type="alertModal.type"
            :title="alertModal.title"
            :message="alertModal.message"
            @confirm="alertModal.open = false"
            @close="alertModal.open = false"
        />
    </AuthenticatedLayout>
</template>
