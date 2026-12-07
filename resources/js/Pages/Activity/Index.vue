<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PageHeader from '@/Components/Molecules/PageHeader.vue';
import TableCard from '@/Components/Organisms/TableCard.vue';
import TableEmptyRow from '@/Components/Molecules/TableEmptyRow.vue';

const props = defineProps({
    data: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        default: () => ({ search: '', per_page: 50 }),
    },
});

const search = ref(props.filters.search || '');
const perPage = ref(Number(props.filters.per_page || 50));

const triggerSearch = () => {
    router.get(
        route('home.activity'),
        { search: search.value, per_page: perPage.value },
        { preserveState: true, replace: true, preserveScroll: true, only: ['data', 'filters'] }
    );
};
</script>

<template>
    <AuthenticatedLayout title="Activity List" menu="dashboard">
        <PageHeader
            title="Activity Log"
            :breadcrumbs="[
                { label: 'Home', url: route('home') },
                { label: 'Activity Log', active: true },
            ]"
        />

        <TableCard
            title="Riwayat Aktivitas Sistem"
            v-model:search="search"
            search-placeholder="Cari user atau aktivitas..."
            v-model:per-page="perPage"
            :per-page-options="[15, 25, 50, 100]"
            :pagination="data"
            @search="triggerSearch"
            @change-per-page="triggerSearch"
        >
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500 w-44">Nama User</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Detail Aktivitas</th>
                        <th scope="col" class="px-4 py-3 text-center text-xs font-bold uppercase tracking-wider text-slate-500 w-48">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    <TableEmptyRow v-if="!data.data || data.data.length === 0" :colspan="3" />
                    <tr v-for="item in data.data" :key="item.id" class="hover:bg-slate-50/70">
                        <td class="px-4 py-3 font-semibold text-slate-800 whitespace-nowrap">{{ item.user_name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ item.logs }}</td>
                        <td class="px-4 py-3 text-center text-xs text-slate-500 whitespace-nowrap">{{ item.created_at }}</td>
                    </tr>
                </tbody>
            </table>
        </TableCard>
    </AuthenticatedLayout>
</template>
