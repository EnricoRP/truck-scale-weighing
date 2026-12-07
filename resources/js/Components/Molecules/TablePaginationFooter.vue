<script setup>
import { computed } from 'vue';
import Pagination from '@/Components/Atoms/Pagination.vue';
import PerPageSelect from '@/Components/Atoms/PerPageSelect.vue';

const props = defineProps({
    pagination: {
        type: Object,
        default: () => ({}),
    },
    unit: {
        type: String,
        default: 'data',
    },
    perPage: {
        type: Number,
        default: 15,
    },
    perPageOptions: {
        type: Array,
        default: () => [10, 15, 25, 50, 100],
    },
    showPerPage: {
        type: Boolean,
        default: true,
    },
});

const emit = defineEmits(['update:perPage', 'changePerPage']);

const from = computed(() => props.pagination?.from ?? props.pagination?.meta?.from ?? 0);
const to = computed(() => props.pagination?.to ?? props.pagination?.meta?.to ?? 0);
const total = computed(() => props.pagination?.total ?? props.pagination?.meta?.total ?? 0);
const links = computed(() => {
    if (Array.isArray(props.pagination?.links)) return props.pagination.links;
    if (Array.isArray(props.pagination?.meta?.links)) return props.pagination.meta.links;
    return [];
});

const handlePerPageChange = (val) => {
    emit('update:perPage', val);
    emit('changePerPage', val);
};
</script>

<template>
    <div
        v-if="total > 0 || links.length > 3"
        class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 bg-slate-50/50 px-5 py-3 rounded-b-xl"
    >
        <div class="flex items-center gap-3">
            <span class="text-xs font-medium text-slate-600">
                Menampilkan <strong class="text-slate-900">{{ from || 0 }}</strong> – <strong class="text-slate-900">{{ to || 0 }}</strong> dari <strong class="text-slate-900">{{ total }}</strong> {{ unit }}
            </span>
            <PerPageSelect
                v-if="showPerPage"
                :model-value="perPage"
                :options="perPageOptions"
                @update:model-value="emit('update:perPage', $event)"
                @change="handlePerPageChange"
            />
        </div>
        <Pagination :links="links" />
    </div>
</template>
