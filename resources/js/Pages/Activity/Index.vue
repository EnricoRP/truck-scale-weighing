<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PageHeader from '@/Components/Molecules/PageHeader.vue';
import TableEmptyRow from '@/Components/Molecules/TableEmptyRow.vue';
import TableCard from '@/Components/Organisms/TableCard.vue';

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
            <table class="ts-table">
                <thead>
                    <tr>
                        <th class="text-left w-44">Nama User</th>
                        <th class="text-left">Detail Aktivitas</th>
                        <th class="text-center w-48">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <TableEmptyRow v-if="!data.data || data.data.length === 0" :colspan="3" />
                    <tr v-for="item in data.data" :key="item.id">
                        <td class="font-semibold text-ink whitespace-nowrap">{{ item.user_name }}</td>
                        <td class="text-ink-muted">{{ item.logs }}</td>
                        <td class="text-center text-xs text-ink-muted whitespace-nowrap tabular-nums">{{ item.created_at }}</td>
                    </tr>
                </tbody>
            </table>
        </TableCard>
    </AuthenticatedLayout>
</template>
