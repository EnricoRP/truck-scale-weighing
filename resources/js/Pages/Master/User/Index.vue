<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { Plus, RotateCcw } from 'lucide-vue-next';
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
const resetTarget = ref(null);

const triggerSearch = () => {
    router.get(
        route('user'),
        { search: search.value, per_page: perPage.value },
        { preserveState: true, replace: true, preserveScroll: true, only: ['data', 'filters'] }
    );
};

const roleVariant = (level) => {
    if (level === 1) return 'indigo';
    if (level === 2) return 'cyan';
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
                <Link
                    :href="route('user.create')"
                    class="inline-flex items-center gap-1.5 rounded bg-[#467fcf] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#316cbe]"
                >
                    <Plus class="h-3.5 w-3.5" />
                    <span>Tambah User</span>
                </Link>
            </template>

            <table class="min-w-full divide-y divide-slate-200 text-[13px]">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-600">Nama User</th>
                        <th scope="col" class="px-4 py-2.5 text-center text-[11px] font-semibold uppercase tracking-wider text-slate-600">Level</th>
                        <th scope="col" class="px-4 py-2.5 text-center text-[11px] font-semibold uppercase tracking-wider text-slate-600">Username</th>
                        <th scope="col" class="px-4 py-2.5 text-center text-[11px] font-semibold uppercase tracking-wider text-slate-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    <TableEmptyRow v-if="!data.data || data.data.length === 0" :colspan="4" />
                    <tr v-for="item in data.data" :key="item.id" class="odd:bg-white even:bg-slate-50/60 hover:bg-slate-100/70">
                        <td class="px-4 py-2.5 font-semibold text-[#495057]">{{ item.name }}</td>
                        <td class="px-4 py-2.5 text-center">
                            <BadgeChip :variant="roleVariant(item.user_level)">{{ item.role_label }}</BadgeChip>
                        </td>
                        <td class="px-4 py-2.5 text-center font-mono text-xs text-slate-700">{{ item.email }}</td>
                        <td class="px-4 py-2.5 text-center">
                            <TableActionButtons
                                :edit-url="route('user.create', item.id)"
                                @delete="deleteTarget = item"
                            >
                                <template #prepend>
                                    <button
                                        type="button"
                                        @click="resetTarget = item"
                                        class="inline-flex items-center gap-1 rounded border border-slate-300 bg-white px-2.5 py-1 text-xs font-medium text-slate-700 hover:bg-slate-50"
                                        title="Reset Password sama dengan username"
                                    >
                                        <RotateCcw class="h-3.5 w-3.5 text-slate-500" />
                                        <span>Reset</span>
                                    </button>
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
