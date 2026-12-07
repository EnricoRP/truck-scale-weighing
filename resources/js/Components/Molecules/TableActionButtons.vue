<script setup>
import { Eye, Pencil, Trash2 } from 'lucide-vue-next';
import AppButton from '@/Components/Atoms/AppButton.vue';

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

        <AppButton
            v-if="showView && viewUrl"
            :href="viewUrl"
            variant="outline"
            size="xs"
            title="Detail"
        >
            <Eye class="h-3.5 w-3.5 text-ink-muted" />
            <span>Detail</span>
        </AppButton>

        <template v-if="showEdit">
            <AppButton
                v-if="editUrl"
                :href="editUrl"
                variant="outline-warning"
                size="xs"
                title="Edit Data"
            >
                <Pencil class="h-3.5 w-3.5" />
                <span>Edit</span>
            </AppButton>
            <AppButton
                v-else
                variant="outline-warning"
                size="xs"
                :disabled="disabled"
                @click="$emit('edit')"
                title="Edit Data"
            >
                <Pencil class="h-3.5 w-3.5" />
                <span>Edit</span>
            </AppButton>
        </template>

        <AppButton
            v-if="showDelete"
            variant="outline-danger"
            size="xs"
            :disabled="disabled"
            @click="$emit('delete')"
            title="Hapus Data"
        >
            <Trash2 class="h-3.5 w-3.5" />
            <span>Hapus</span>
        </AppButton>

        <slot name="append" />
    </div>
</template>
