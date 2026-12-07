<script setup>
import { ref, computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import axios from 'axios';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PageHeader from '@/Components/Molecules/PageHeader.vue';
import TableCard from '@/Components/Organisms/TableCard.vue';
import TableEmptyRow from '@/Components/Molecules/TableEmptyRow.vue';
import ConfirmDialog from '@/Components/Molecules/ConfirmDialog.vue';
import BadgeChip from '@/Components/Atoms/BadgeChip.vue';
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
                    <input
                        type="date"
                        v-model="dateStart"
                        class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs text-slate-800 focus:border-indigo-500 focus:bg-white focus:outline-none"
                    />
                    <span class="text-xs text-slate-400">s/d</span>
                    <input
                        type="date"
                        v-model="dateEnd"
                        class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs text-slate-800 focus:border-indigo-500 focus:bg-white focus:outline-none"
                    />
                    <input
                        type="text"
                        v-model="truckNo"
                        @input="truckNo = truckNo.toUpperCase()"
                        placeholder="No. Polisi"
                        class="w-32 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs uppercase text-slate-800 focus:border-indigo-500 focus:bg-white focus:outline-none"
                    />
                    <button
                        type="submit"
                        class="inline-flex items-center gap-1 rounded-lg bg-slate-800 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-900"
                    >
                        <Search class="h-3.5 w-3.5" />
                        <span>Cari</span>
                    </button>
                </form>
            </template>

            <table class="min-w-full divide-y divide-slate-200 text-xs">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-3 py-3 text-center font-bold uppercase text-slate-500">No</th>
                        <th class="px-3 py-3 text-center font-bold uppercase text-slate-500">ID</th>
                        <th class="px-3 py-3 text-center font-bold uppercase text-slate-500">Masuk</th>
                        <th class="px-3 py-3 text-center font-bold uppercase text-slate-500">Keluar</th>
                        <th class="px-3 py-3 text-left font-bold uppercase text-slate-500">No. Polisi</th>
                        <th class="px-3 py-3 text-left font-bold uppercase text-slate-500">Perusahaan</th>
                        <th class="px-3 py-3 text-left font-bold uppercase text-slate-500">Barang</th>
                        <th class="px-3 py-3 text-left font-bold uppercase text-slate-500">Keterangan</th>
                        <th class="px-3 py-3 text-right font-bold uppercase text-slate-500">Berat 1</th>
                        <th class="px-3 py-3 text-right font-bold uppercase text-slate-500">Berat 2</th>
                        <th class="px-3 py-3 text-right font-bold uppercase text-slate-500">Netto</th>
                        <th class="px-3 py-3 text-left font-bold uppercase text-slate-500">Clerk 1</th>
                        <th class="px-3 py-3 text-left font-bold uppercase text-slate-500">Clerk 2</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    <TableEmptyRow v-if="!data.data || data.data.length === 0" :colspan="13" />
                    <tr
                        v-for="(item, idx) in data.data"
                        :key="item.TransactionID"
                        @click="selectedId = item.TransactionID"
                        :class="[
                            'cursor-pointer transition-colors',
                            selectedId === item.TransactionID ? 'bg-indigo-50 ring-1 ring-inset ring-indigo-300' : 'hover:bg-slate-50',
                        ]"
                    >
                        <td class="px-3 py-2.5 text-center text-slate-500">{{ (data.from || 1) + idx }}</td>
                        <td class="px-3 py-2.5 text-center font-mono font-semibold text-indigo-700 whitespace-nowrap">{{ item.TransactionID }}</td>
                        <td class="px-3 py-2.5 text-center text-slate-600 whitespace-nowrap">{{ item.TransactionDate }}</td>
                        <td class="px-3 py-2.5 text-center text-slate-600 whitespace-nowrap">{{ item.TransactionDateOut }}</td>
                        <td class="px-3 py-2.5 font-bold text-slate-900 whitespace-nowrap">{{ item.TruckNo }}</td>
                        <td class="px-3 py-2.5 text-slate-700 whitespace-nowrap">
                            <span v-if="item.CompanyName">{{ item.CompanyName }}</span>
                            <BadgeChip v-else variant="rose">[deleted company]</BadgeChip>
                        </td>
                        <td class="px-3 py-2.5 text-slate-700 whitespace-nowrap">
                            <span v-if="item.MaterialName">{{ item.MaterialName }}</span>
                            <BadgeChip v-else variant="rose">[deleted material]</BadgeChip>
                        </td>
                        <td class="px-3 py-2.5 text-slate-600 max-w-[140px] truncate">{{ item.Remark1 || '-' }}</td>
                        <td class="px-3 py-2.5 text-right font-mono text-slate-800 whitespace-nowrap">{{ formatKgInt(item.Gross) }}</td>
                        <td class="px-3 py-2.5 text-right font-mono text-slate-800 whitespace-nowrap">{{ formatKgInt(item.Tare) }}</td>
                        <td class="px-3 py-2.5 text-right font-mono font-bold text-indigo-700 whitespace-nowrap">{{ formatKgInt(item.Nett) }}</td>
                        <td class="px-3 py-2.5 text-slate-600 whitespace-nowrap">{{ item.user_add_name || '-' }}</td>
                        <td class="px-3 py-2.5 text-slate-600 whitespace-nowrap">{{ item.user_edit_name || '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </TableCard>

        <!-- Action Bar -->
        <div class="mt-4 flex flex-wrap items-center justify-center gap-3 rounded-xl border border-slate-200/80 bg-white p-4 shadow-sm">
            <template v-if="isAdminOrSuper">
                <Link
                    :href="route('weighing.create')"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-700"
                >
                    <Plus class="h-4 w-4" />
                    <span>Tambah</span>
                </Link>
                <button
                    type="button"
                    @click="openEditPage"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-amber-500 px-4 py-2 text-xs font-semibold text-white hover:bg-amber-600"
                >
                    <Pencil class="h-4 w-4" />
                    <span>View / Edit</span>
                </button>
                <button
                    type="button"
                    @click="openReasonDialog('delete')"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-rose-600 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-700"
                >
                    <Trash2 class="h-4 w-4" />
                    <span>Hapus</span>
                </button>
            </template>

            <button
                type="button"
                @click="openReasonDialog('print')"
                class="inline-flex items-center gap-1.5 rounded-lg bg-cyan-600 px-4 py-2 text-xs font-semibold text-white hover:bg-cyan-700"
            >
                <Printer class="h-4 w-4" />
                <span>Cetak</span>
            </button>

            <button
                type="button"
                @click="openReasonDialog('cancel2')"
                class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50"
            >
                <Ban class="h-4 w-4" />
                <span>Batal Timbang 2</span>
            </button>
        </div>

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
                <label class="block text-xs font-semibold text-slate-600 mb-1">Alasan / Keterangan</label>
                <input
                    v-model="reasonModal.reason"
                    type="text"
                    placeholder="Masukkan alasan..."
                    class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                />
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
