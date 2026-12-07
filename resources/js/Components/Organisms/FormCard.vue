<script setup>
import { Link } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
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
    <div class="rounded-xl border border-slate-200/80 border-t-[3px] border-t-[#17a2b8] bg-white shadow-sm">
        <div
            v-if="showHeader && (title || $slots['header-actions'] || (showBack && backUrl))"
            class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-4"
        >
            <h2 class="text-base font-bold text-[#495057]">{{ title }}</h2>
            <div class="flex items-center gap-2">
                <slot name="header-actions" />
                <Link
                    v-if="showBack && backUrl"
                    :href="backUrl"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50"
                >
                    <ArrowLeft class="h-3.5 w-3.5" />
                    <span>Kembali</span>
                </Link>
            </div>
        </div>

        <form @submit.prevent="emit('submit')">
            <div class="p-6">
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
