<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { Plus } from 'lucide-vue-next';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import AppButton from '@/Components/Atoms/AppButton.vue';
import CodeBadge from '@/Components/Atoms/CodeBadge.vue';
import ConfirmDialog from '@/Components/Molecules/ConfirmDialog.vue';
import PageHeader from '@/Components/Molecules/PageHeader.vue';
import TableActionButtons from '@/Components/Molecules/TableActionButtons.vue';
import TableEmptyRow from '@/Components/Molecules/TableEmptyRow.vue';
import TableCard from '@/Components/Organisms/TableCard.vue';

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
            :total="data.meta?.total ?? data.total ?? data.data?.length ?? 0"
            total-label="Data"
            v-model:search="search"
            search-placeholder="Cari ID, nama, kota, inisial..."
            v-model:per-page="perPage"
            :pagination="data.meta || data"
            @search="triggerSearch"
            @change-per-page="triggerSearch"
        >
            <template #actions>
                <AppButton :href="route('company.create')" variant="primary" size="sm">
                    <Plus class="h-3.5 w-3.5" />
                    <span>Tambah Perusahaan</span>
                </AppButton>
            </template>

            <table class="ts-table">
                <thead>
                    <tr>
                        <th scope="col" class="text-center">ID</th>
                        <th scope="col" class="text-left">Nama Perusahaan</th>
                        <th scope="col" class="text-left">Alamat</th>
                        <th scope="col" class="text-center">Kota</th>
                        <th scope="col" class="text-center">Negara</th>
                        <th scope="col" class="text-center">Inisial</th>
                        <th scope="col" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <TableEmptyRow v-if="!data.data || data.data.length === 0" :colspan="7" />
                    <tr v-for="item in data.data" :key="item.CompanyID">
                        <td class="text-center whitespace-nowrap">
                            <CodeBadge>{{ item.CompanyID }}</CodeBadge>
                        </td>
                        <td class="font-semibold text-ink">{{ item.CompanyName }}</td>
                        <td class="text-ink-muted max-w-xs truncate">{{ item.CompanyAddress || '-' }}</td>
                        <td class="text-center text-ink-muted">{{ item.CompanyCity || '-' }}</td>
                        <td class="text-center text-ink-muted">{{ item.CompanyCountry || '-' }}</td>
                        <td class="text-center font-mono text-xs text-ink">{{ item.CompanyInitial || '-' }}</td>
                        <td class="text-center">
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
