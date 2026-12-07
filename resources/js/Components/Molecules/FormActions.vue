<script setup>
import { Save } from 'lucide-vue-next';
import AppButton from '@/Components/Atoms/AppButton.vue';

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
    <div class="flex items-center justify-end gap-2.5 border-t border-line bg-surface-subtle/70 px-5 py-3.5">
        <AppButton
            v-if="showCancel && cancelUrl"
            :href="cancelUrl"
            variant="outline"
            size="sm"
        >
            {{ cancelText }}
        </AppButton>
        <AppButton
            v-else-if="showCancel"
            variant="outline"
            size="sm"
            @click="emit('cancel')"
        >
            {{ cancelText }}
        </AppButton>

        <AppButton type="submit" variant="primary" size="sm" :processing="processing">
            <Save class="h-3.5 w-3.5" />
            <span>{{ submitText }}</span>
        </AppButton>
    </div>
</template>
