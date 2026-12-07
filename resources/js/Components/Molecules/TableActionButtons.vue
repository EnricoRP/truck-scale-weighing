<script setup>
import { Link } from '@inertiajs/vue3';
import { Eye, Pencil, Trash2 } from 'lucide-vue-next';

defineProps({
    viewUrl: {
        type: String,
        default: null,
    },
    editUrl: {
        type: String,
        default: null,
    },
    showView: {
        type: Boolean,
        default: false,
    },
    showEdit: {
        type: Boolean,
        default: true,
    },
    showDelete: {
        type: Boolean,
        default: true,
    },
    disabled: {
        type: Boolean,
        default: false,
    },
});

defineEmits(['view', 'edit', 'delete']);
</script>

<template>
    <div class="inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
        <slot name="prepend" />

        <Link
            v-if="showView && viewUrl"
            :href="viewUrl"
            class="inline-flex items-center gap-1 rounded-md border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50"
            title="Detail"
        >
            <Eye class="h-3.5 w-3.5 text-slate-500" />
            <span>Detail</span>
        </Link>

        <template v-if="showEdit">
            <Link
                v-if="editUrl"
                :href="editUrl"
                class="inline-flex items-center gap-1 rounded-md border border-amber-200 bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 hover:bg-amber-100"
                title="Edit Data"
            >
                <Pencil class="h-3.5 w-3.5" />
                <span>Edit</span>
            </Link>
            <button
                v-else
                type="button"
                :disabled="disabled"
                @click="$emit('edit')"
                class="inline-flex items-center gap-1 rounded-md border border-amber-200 bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 hover:bg-amber-100 disabled:opacity-50"
                title="Edit Data"
            >
                <Pencil class="h-3.5 w-3.5" />
                <span>Edit</span>
            </button>
        </template>

        <button
            v-if="showDelete"
            type="button"
            :disabled="disabled"
            @click="$emit('delete')"
            class="inline-flex items-center gap-1 rounded-md border border-rose-200 bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700 hover:bg-rose-100 disabled:opacity-50"
            title="Hapus Data"
        >
            <Trash2 class="h-3.5 w-3.5" />
            <span>Hapus</span>
        </button>

        <slot name="append" />
    </div>
</template>
