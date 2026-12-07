<script setup>
import { computed, ref, onMounted, onUnmounted } from 'vue';
import { router } from '@inertiajs/vue3';
import SearchInput from '@/Components/Molecules/SearchInput.vue';
import TablePaginationFooter from '@/Components/Molecules/TablePaginationFooter.vue';

const props = defineProps({
    title: {
        type: String,
        default: '',
    },
    total: {
        type: [Number, String],
        default: null,
    },
    totalLabel: {
        type: String,
        default: 'data',
    },
    search: {
        type: String,
        default: '',
    },
    searchPlaceholder: {
        type: String,
        default: 'Cari...',
    },
    showSearch: {
        type: Boolean,
        default: true,
    },
    perPage: {
        type: Number,
        default: 15,
    },
    perPageOptions: {
        type: Array,
        default: () => [10, 15, 25, 50, 100],
    },
    pagination: {
        type: Object,
        default: () => null,
    },
    showPerPage: {
        type: Boolean,
        default: true,
    },
});

const emit = defineEmits(['update:search', 'update:perPage', 'search', 'changePerPage']);

const isFetching = ref(false);
let unbindStart = null;
let unbindFinish = null;

onMounted(() => {
    unbindStart = router.on('start', () => { isFetching.value = true; });
    unbindFinish = router.on('finish', () => { isFetching.value = false; });
});

onUnmounted(() => {
    if (unbindStart) unbindStart();
    if (unbindFinish) unbindFinish();
});

const computedTotal = computed(() => {
    if (props.total !== null && props.total !== undefined) return props.total;
    if (props.pagination) return props.pagination.total ?? props.pagination.meta?.total ?? 0;
    return null;
});

const handleSearch = (val) => {
    emit('update:search', val);
    emit('search', val);
};

const handlePerPageChange = (val) => {
    emit('update:perPage', val);
    emit('changePerPage', val);
};
</script>

<template>
    <div class="rounded-xl border border-slate-200/80 border-t-[3px] border-t-[#17a2b8] bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <div class="flex flex-wrap items-center gap-2.5">
                <h2 v-if="title" class="text-base font-bold text-[#495057]">{{ title }}</h2>
                <span
                    v-if="computedTotal !== null"
                    class="inline-flex items-center rounded-full bg-[#e8f6f8] px-2.5 py-0.5 text-xs font-semibold text-[#138496] ring-1 ring-inset ring-[#17a2b8]/30"
                >
                    Total: {{ computedTotal }} {{ totalLabel }}
                </span>
                <slot name="summary" />
            </div>

            <div class="flex flex-wrap items-center justify-end gap-2.5 ml-auto">
                <slot name="filters" />
                <SearchInput
                    v-if="showSearch"
                    :model-value="search"
                    :placeholder="searchPlaceholder"
                    @update:model-value="emit('update:search', $event)"
                    @search="handleSearch"
                />
                <slot name="actions" />
            </div>
        </div>

        <div class="relative overflow-x-auto">
            <div
                v-if="isFetching"
                class="absolute inset-0 z-10 flex items-center justify-center bg-white/75 backdrop-blur-xs"
            >
                <div class="flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-sm">
                    <span class="h-3.5 w-3.5 animate-spin rounded-full border-2 border-[#17a2b8] border-t-transparent" />
                    <span>Memuat data...</span>
                </div>
            </div>
            <slot />
        </div>

        <TablePaginationFooter
            v-if="pagination"
            :pagination="pagination"
            :unit="totalLabel"
            :per-page="perPage"
            :per-page-options="perPageOptions"
            :show-per-page="showPerPage"
            @update:per-page="emit('update:perPage', $event)"
            @change-per-page="handlePerPageChange"
        />
    </div>
</template>
