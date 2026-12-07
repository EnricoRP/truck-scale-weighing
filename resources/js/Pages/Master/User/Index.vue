<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { Plus, RotateCcw } from 'lucide-vue-next';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import AppButton from '@/Components/Atoms/AppButton.vue';
import BadgeChip from '@/Components/Atoms/BadgeChip.vue';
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
const resetTarget = ref(null);

const triggerSearch = () => {
    router.get(
        route('user'),
        { search: search.value, per_page: perPage.value },
        { preserveState: true, replace: true, preserveScroll: true, only: ['data', 'filters'] }
    );
};

const roleVariant = (level) => {
    if (level === 1) return 'primary';
    if (level === 2) return 'brand';
    return 'slate';
};

const confirmDelete = () => {
    if (!deleteTarget.value) return;
    router.post(
        route('user.delete'),
        { id: deleteTarget.value.id },
        {
            preserveScroll: true,
            onFinish: () => { deleteTarget.value = null; },
        }
    );
};

const confirmReset = () => {
    if (!resetTarget.value) return;
    router.post(
        route('user.resetPassword'),
        { id: resetTarget.value.id },
        {
            preserveScroll: true,
            onFinish: () => { resetTarget.value = null; },
        }
    );
};
</script>

<template>
    <AuthenticatedLayout title="Master User" menu="user">
        <PageHeader
            title="Master User"
            :breadcrumbs="[
                { label: 'Home', url: route('home') },
                { label: 'Master User', active: true },
            ]"
        />

        <TableCard
            title="Daftar Pengguna"
            :total="data.meta?.total ?? data.total ?? data.data?.length ?? 0"
            total-label="Data"
            v-model:search="search"
            search-placeholder="Cari nama atau username..."
            v-model:per-page="perPage"
            :pagination="data.meta || data"
            @search="triggerSearch"
            @change-per-page="triggerSearch"
        >
            <template #actions>
                <AppButton :href="route('user.create')" variant="primary" size="sm">
                    <Plus class="h-3.5 w-3.5" />
                    <span>Tambah User</span>
                </AppButton>
            </template>

            <table class="ts-table">
                <thead>
                    <tr>
                        <th scope="col" class="text-left">Nama User</th>
                        <th scope="col" class="text-center">Level</th>
                        <th scope="col" class="text-center">Username</th>
                        <th scope="col" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <TableEmptyRow v-if="!data.data || data.data.length === 0" :colspan="4" />
                    <tr v-for="item in data.data" :key="item.id">
                        <td class="font-semibold text-ink">{{ item.name }}</td>
                        <td class="text-center">
                            <BadgeChip :variant="roleVariant(item.user_level)">{{ item.role_label }}</BadgeChip>
                        </td>
                        <td class="text-center font-mono text-xs text-ink">{{ item.email }}</td>
                        <td class="text-center">
                            <TableActionButtons
                                :edit-url="route('user.create', item.id)"
                                @delete="deleteTarget = item"
                            >
                                <template #prepend>
                                    <AppButton
                                        variant="outline"
                                        size="xs"
                                        title="Reset Password sama dengan username"
                                        @click="resetTarget = item"
                                    >
                                        <RotateCcw class="h-3.5 w-3.5 text-ink-muted" />
                                        <span>Reset</span>
                                    </AppButton>
                                </template>
                            </TableActionButtons>
                        </td>
                    </tr>
                </tbody>
            </table>
        </TableCard>

        <ConfirmDialog
            :open="Boolean(deleteTarget)"
            type="danger"
            title="Hapus User"
            :message="`Apakah Anda yakin ingin menghapus user <b>${deleteTarget?.name || ''}</b> (${deleteTarget?.email || ''})?`"
            confirm-text="Ya, Hapus"
            :show-cancel="true"
            @confirm="confirmDelete"
            @cancel="deleteTarget = null"
            @close="deleteTarget = null"
        />

        <ConfirmDialog
            :open="Boolean(resetTarget)"
            type="warning"
            title="Reset Password User"
            :message="`Reset password untuk <b>${resetTarget?.name || ''}</b>? Password baru akan disamakan dengan username (<b>${resetTarget?.email || ''}</b>).`"
            confirm-text="Ya, Reset"
            :show-cancel="true"
            @confirm="confirmReset"
            @cancel="resetTarget = null"
            @close="resetTarget = null"
        />
    </AuthenticatedLayout>
</template>
