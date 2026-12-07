<script setup>
import { Inbox } from 'lucide-vue-next';

defineProps({
    colspan: {
        type: Number,
        default: 5,
    },
    message: {
        type: String,
        default: 'Belum ada data ditemukan.',
    },
});
</script>

<template>
    <tr>
        <td :colspan="colspan" class="px-6 py-10 text-center">
            <div class="flex flex-col items-center justify-center text-ink-subtle">
                <Inbox class="mb-2 h-7 w-7 stroke-1" />
                <p class="text-xs font-medium text-ink-muted">{{ message }}</p>
            </div>
        </td>
    </tr>
</template>
