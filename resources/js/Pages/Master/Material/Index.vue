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
        route('material'),
        { search: search.value, per_page: perPage.value },
        { preserveState: true, replace: true, preserveScroll: true, only: ['data', 'filters'] }
    );
};

const confirmDelete = () => {
    if (!deleteTarget.value) return;
    router.post(
        route('material.delete'),
        { id: deleteTarget.value.MaterialID },
        {
            preserveScroll: true,
            onFinish: () => { deleteTarget.value = null; },
        }
    );
};
</script>

<template>
    <AuthenticatedLayout title="Master Material" menu="material">
        <PageHeader
            title="Master Material"
            :breadcrumbs="[
                { label: 'Home', url: route('home') },
                { label: 'Master Material', active: true },
            ]"
        />

        <TableCard
            title="Daftar Material"
            :total="data.meta?.total ?? data.total ?? data.data?.length ?? 0"
            total-label="Data"
            v-model:search="search"
            search-placeholder="Cari ID, nama, tipe, kategori..."
            v-model:per-page="perPage"
            :pagination="data.meta || data"
            @search="triggerSearch"
            @change-per-page="triggerSearch"
        >
            <template #actions>
                <AppButton :href="route('material.create')" variant="primary" size="sm">
                    <Plus class="h-3.5 w-3.5" />
                    <span>Tambah Material</span>
                </AppButton>
            </template>

            <table class="ts-table">
                <thead>
                    <tr>
                        <th scope="col" class="text-center">ID Material</th>
                        <th scope="col" class="text-left">Nama Material</th>
                        <th scope="col" class="text-center">Tipe</th>
                        <th scope="col" class="text-center">Kategori</th>
                        <th scope="col" class="text-left">Keterangan / Kode</th>
                        <th scope="col" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <TableEmptyRow v-if="!data.data || data.data.length === 0" :colspan="6" />
                    <tr v-for="item in data.data" :key="item.MaterialID">
                        <td class="text-center whitespace-nowrap">
                            <CodeBadge>{{ item.MaterialID }}</CodeBadge>
                        </td>
                        <td class="font-semibold text-ink">{{ item.MaterialName }}</td>
                        <td class="text-center text-ink-muted">{{ item.Type || '-' }}</td>
                        <td class="text-center text-ink-muted">{{ item.Category || '-' }}</td>
                        <td class="text-ink-muted">{{ item.Remark || '-' }}</td>
                        <td class="text-center">
                            <TableActionButtons
                                :show-view="true"
                                :view-url="route('material.show', item.MaterialID)"
                                :edit-url="route('material.create', item.MaterialID)"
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
            title="Hapus Data Material"
            :message="`Apakah Anda yakin ingin menghapus material <b>${deleteTarget?.MaterialName || ''}</b> (${deleteTarget?.MaterialID || ''})?`"
            confirm-text="Ya, Hapus"
            :show-cancel="true"
            @confirm="confirmDelete"
            @cancel="deleteTarget = null"
            @close="deleteTarget = null"
        />
    </AuthenticatedLayout>
</template>
