<script setup>
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue';
import { AlertTriangle, CheckCircle2, Info, XCircle } from 'lucide-vue-next';
import AppButton from '@/Components/Atoms/AppButton.vue';

defineProps({
    open: {
        type: Boolean,
        default: false,
    },
    type: {
        type: String,
        default: 'info', // 'info' | 'success' | 'warning' | 'danger'
    },
    title: {
        type: String,
        default: 'Konfirmasi',
    },
    message: {
        type: String,
        default: '',
    },
    confirmText: {
        type: String,
        default: 'OK',
    },
    cancelText: {
        type: String,
        default: 'Batal',
    },
    showCancel: {
        type: Boolean,
        default: false,
    },
    processing: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['confirm', 'cancel', 'close']);

const iconConfig = {
    info: { icon: Info, bg: 'bg-brand-soft text-brand', btnVariant: 'primary' },
    success: { icon: CheckCircle2, bg: 'bg-success-soft text-success', btnVariant: 'success' },
    warning: { icon: AlertTriangle, bg: 'bg-warning-soft text-warning-ink', btnVariant: 'warning' },
    danger: { icon: XCircle, bg: 'bg-danger-soft text-danger', btnVariant: 'danger' },
};
</script>

<template>
    <TransitionRoot as="template" :show="open">
        <Dialog as="div" class="relative z-50" @close="emit('close')">
            <TransitionChild
                as="template"
                enter="ease-out duration-200"
                enter-from="opacity-0"
                enter-to="opacity-100"
                leave="ease-in duration-150"
                leave-from="opacity-100"
                leave-to="opacity-0"
            >
                <div class="fixed inset-0 bg-ink-strong/45 backdrop-blur-xs transition-opacity" />
            </TransitionChild>

            <div class="fixed inset-0 z-10 overflow-y-auto">
                <div class="flex min-h-full items-center justify-center p-4">
                    <TransitionChild
                        as="template"
                        enter="ease-out duration-200"
                        enter-from="opacity-0 scale-95"
                        enter-to="opacity-100 scale-100"
                        leave="ease-in duration-150"
                        leave-from="opacity-100 scale-100"
                        leave-to="opacity-0 scale-95"
                    >
                        <DialogPanel class="w-full max-w-md transform overflow-hidden rounded-md border border-line bg-surface-card p-5 shadow-xl transition-all">
                            <div class="flex items-start gap-3.5">
                                <div :class="['flex h-10 w-10 shrink-0 items-center justify-center rounded-full', (iconConfig[type] || iconConfig.info).bg]">
                                    <component :is="(iconConfig[type] || iconConfig.info).icon" class="h-5 w-5" />
                                </div>
                                <div class="flex-1">
                                    <DialogTitle as="h3" class="text-sm font-bold text-ink-strong">
                                        {{ title }}
                                    </DialogTitle>
                                    <div v-if="message" class="mt-1 text-xs text-ink-muted leading-relaxed" v-html="message" />
                                    <div class="mt-3">
                                        <slot />
                                    </div>
                                </div>
                            </div>

                            <div class="mt-5 flex items-center justify-end gap-2">
                                <AppButton
                                    v-if="showCancel"
                                    variant="outline"
                                    size="sm"
                                    :disabled="processing"
                                    @click="emit('cancel')"
                                >
                                    {{ cancelText }}
                                </AppButton>
                                <AppButton
                                    :variant="(iconConfig[type] || iconConfig.info).btnVariant"
                                    size="sm"
                                    :processing="processing"
                                    @click="emit('confirm')"
                                >
                                    {{ confirmText }}
                                </AppButton>
                            </div>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>
