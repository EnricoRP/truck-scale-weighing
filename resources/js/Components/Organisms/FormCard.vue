<script setup>
import { ArrowLeft } from 'lucide-vue-next';
import AppButton from '@/Components/Atoms/AppButton.vue';
import FormActions from '@/Components/Molecules/FormActions.vue';

defineProps({
    title: {
        type: String,
        default: '',
    },
    showHeader: {
        type: Boolean,
        default: true,
    },
    showBack: {
        type: Boolean,
        default: true,
    },
    backUrl: {
        type: String,
        default: '',
    },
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

const emit = defineEmits(['submit', 'cancel']);
</script>

<template>
    <div class="rounded-md border border-line bg-surface-card shadow-2xs overflow-hidden">
        <div
            v-if="showHeader && (title || $slots['header-actions'] || (showBack && backUrl))"
            class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-5 py-3.5"
        >
            <h2 class="text-sm font-bold text-ink">{{ title }}</h2>
            <div class="flex items-center gap-2">
                <slot name="header-actions" />
                <AppButton
                    v-if="showBack && backUrl"
                    :href="backUrl"
                    variant="outline"
                    size="xs"
                >
                    <ArrowLeft class="h-3.5 w-3.5" />
                    <span>Kembali</span>
                </AppButton>
            </div>
        </div>

        <form @submit.prevent="emit('submit')">
            <div class="p-5">
                <slot />
            </div>

            <slot name="footer">
                <FormActions
                    :show-cancel="showCancel"
                    :cancel-url="cancelUrl || backUrl"
                    :cancel-text="cancelText"
                    :submit-text="submitText"
                    :processing="processing"
                    @cancel="emit('cancel')"
                />
            </slot>
        </form>
    </div>
</template>
