<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { Plus } from 'lucide-vue-next';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PageHeader from '@/Components/Molecules/PageHeader.vue';
import TableCard from '@/Components/Organisms/TableCard.vue';
import TableActionButtons from '@/Components/Molecules/TableActionButtons.vue';
import TableEmptyRow from '@/Components/Molecules/TableEmptyRow.vue';
import ConfirmDialog from '@/Components/Molecules/ConfirmDialog.vue';
import BadgeChip from '@/Components/Atoms/BadgeChip.vue';

const props = defineProps({
    data: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        default: () => ({ search: '', per_page: 15 }),
    },
});

const search = ref(props.filters.search || '');
const perPage = ref(Number(props.filters.per_page || 15));
const deleteTarget = ref(null);

const triggerSearch = () => {
    router.get(
        route('company'),
        { search: search.value, per_page: perPage.value },
        { preserveState: true, replace: true, preserveScroll: true, only: ['data', 'filters'] }
    );
};

const confirmDelete = () => {
    if (!deleteTarget.value) return;
    router.post(
        route('company.delete'),
        { id: deleteTarget.value.CompanyID },
        {
            preserveScroll: true,
            onFinish: () => { deleteTarget.value = null; },
        }
    );
};
</script>

<template>
    <AuthenticatedLayout title="Master Perusahaan" menu="company">
        <PageHeader
            title="Master Perusahaan / Supplier"
            :breadcrumbs="[
                { label: 'Home', url: route('home') },
                { label: 'Master Perusahaan', active: true },
            ]"
        />

        <TableCard
            title="Daftar Perusahaan"
            v-model:search="search"
            search-placeholder="Cari ID, nama, kota, inisial..."
            v-model:per-page="perPage"
            :pagination="data.meta || data"
            @search="triggerSearch"
            @change-per-page="triggerSearch"
        >
            <template #actions>
                <Link
                    :href="route('company.create')"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-indigo-700"
                >
                    <Plus class="h-4 w-4" />
                    <span>Tambah Perusahaan</span>
                </Link>
            </template>

            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-center text-xs font-bold uppercase tracking-wider text-slate-500">ID</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Nama Perusahaan</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Alamat</th>
                        <th scope="col" class="px-4 py-3 text-center text-xs font-bold uppercase tracking-wider text-slate-500">Kota</th>
                        <th scope="col" class="px-4 py-3 text-center text-xs font-bold uppercase tracking-wider text-slate-500">Negara</th>
                        <th scope="col" class="px-4 py-3 text-center text-xs font-bold uppercase tracking-wider text-slate-500">Inisial</th>
                        <th scope="col" class="px-4 py-3 text-center text-xs font-bold uppercase tracking-wider text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    <TableEmptyRow v-if="!data.data || data.data.length === 0" :colspan="7" />
                    <tr v-for="item in data.data" :key="item.CompanyID" class="hover:bg-slate-50/70">
                        <td class="px-4 py-3 text-center whitespace-nowrap">
                            <BadgeChip variant="indigo">{{ item.CompanyID }}</BadgeChip>
                        </td>
                        <td class="px-4 py-3 font-semibold text-slate-900">{{ item.CompanyName }}</td>
                        <td class="px-4 py-3 text-slate-600 max-w-xs truncate">{{ item.CompanyAddress || '-' }}</td>
                        <td class="px-4 py-3 text-center text-slate-600">{{ item.CompanyCity || '-' }}</td>
                        <td class="px-4 py-3 text-center text-slate-600">{{ item.CompanyCountry || '-' }}</td>
                        <td class="px-4 py-3 text-center font-mono text-xs text-slate-700">{{ item.CompanyInitial || '-' }}</td>
                        <td class="px-4 py-3 text-center">
                            <TableActionButtons
                                :show-view="true"
                                :view-url="route('company.show', item.CompanyID)"
                                :edit-url="route('company.create', item.CompanyID)"
                                @delete="deleteTarget = item"
                            />
                        </td>
                    </tr>
                </tbody>
            </table>
        </TableCard>

        <ConfirmDialog
            :open="Boolean(deleteTarget)"
            type="danger"
            title="Hapus Data Perusahaan"
            :message="`Apakah Anda yakin ingin menghapus perusahaan <b>${deleteTarget?.CompanyName || ''}</b> (${deleteTarget?.CompanyID || ''})?`"
            confirm-text="Ya, Hapus"
            :show-cancel="true"
            @confirm="confirmDelete"
            @cancel="deleteTarget = null"
            @close="deleteTarget = null"
        />
    </AuthenticatedLayout>
</template>
