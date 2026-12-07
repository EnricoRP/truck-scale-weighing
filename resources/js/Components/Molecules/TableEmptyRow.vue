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
        <td :colspan="colspan" class="px-6 py-12 text-center">
            <div class="flex flex-col items-center justify-center text-slate-400">
                <Inbox class="mb-2 h-8 w-8 stroke-1" />
                <p class="text-sm font-medium text-slate-500">{{ message }}</p>
            </div>
        </td>
    </tr>
</template>
