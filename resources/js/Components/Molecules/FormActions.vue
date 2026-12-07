<script setup>
import { Link } from '@inertiajs/vue3';
import { Save } from 'lucide-vue-next';
import PrimaryButton from '@/Components/Atoms/PrimaryButton.vue';
import SecondaryButton from '@/Components/Atoms/SecondaryButton.vue';

defineProps({
    showCancel: {
        type: Boolean,
        default: true,
    },
    cancelUrl: {
        type: String,
        default: '',
    },
    cancelText: {
        type: String,
        default: 'Batal',
    },
    submitText: {
        type: String,
        default: 'Simpan',
    },
    processing: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['cancel']);
</script>

<template>
    <div class="flex items-center justify-end gap-3 border-t border-slate-100 bg-slate-50/70 px-6 py-4 rounded-b-xl">
        <Link
            v-if="showCancel && cancelUrl"
            :href="cancelUrl"
            class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50"
        >
            {{ cancelText }}
        </Link>
        <SecondaryButton v-else-if="showCancel" @click="emit('cancel')">
            {{ cancelText }}
        </SecondaryButton>

        <PrimaryButton type="submit" :processing="processing">
            <Save class="h-4 w-4" />
            <span>{{ submitText }}</span>
        </PrimaryButton>
    </div>
</template>
