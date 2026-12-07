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
        class="flex flex-wrap items-center justify-between gap-3 border-t border-line bg-surface-subtle/60 px-5 py-3"
    >
        <div class="flex items-center gap-3">
            <span class="text-xs font-medium text-ink-muted">
                Menampilkan <strong class="text-ink-strong">{{ from || 0 }}</strong> – <strong class="text-ink-strong">{{ to || 0 }}</strong> dari <strong class="text-ink-strong">{{ total }}</strong> {{ unit }}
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
