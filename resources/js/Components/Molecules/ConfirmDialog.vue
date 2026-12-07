<script setup>
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue';
import { AlertTriangle, CheckCircle2, Info, XCircle } from 'lucide-vue-next';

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
    info: { icon: Info, bg: 'bg-indigo-100 text-indigo-600', btn: 'bg-indigo-600 hover:bg-indigo-700' },
    success: { icon: CheckCircle2, bg: 'bg-emerald-100 text-emerald-600', btn: 'bg-emerald-600 hover:bg-emerald-700' },
    warning: { icon: AlertTriangle, bg: 'bg-amber-100 text-amber-600', btn: 'bg-amber-600 hover:bg-amber-700' },
    danger: { icon: XCircle, bg: 'bg-rose-100 text-rose-600', btn: 'bg-rose-600 hover:bg-rose-700' },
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
                <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs transition-opacity" />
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
                        <DialogPanel class="w-full max-w-md transform overflow-hidden rounded-2xl bg-white p-6 shadow-xl transition-all border border-slate-200">
                            <div class="flex items-start gap-4">
                                <div :class="['flex h-11 w-11 shrink-0 items-center justify-center rounded-full', (iconConfig[type] || iconConfig.info).bg]">
                                    <component :is="(iconConfig[type] || iconConfig.info).icon" class="h-6 w-6" />
                                </div>
                                <div class="flex-1">
                                    <DialogTitle as="h3" class="text-base font-bold text-slate-900">
                                        {{ title }}
                                    </DialogTitle>
                                    <div v-if="message" class="mt-1.5 text-sm text-slate-600" v-html="message" />
                                    <div class="mt-3">
                                        <slot />
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 flex items-center justify-end gap-2.5">
                                <button
                                    v-if="showCancel"
                                    type="button"
                                    :disabled="processing"
                                    @click="emit('cancel')"
                                    class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                                >
                                    {{ cancelText }}
                                </button>
                                <button
                                    type="button"
                                    :disabled="processing"
                                    @click="emit('confirm')"
                                    :class="[
                                        'rounded-lg px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors disabled:opacity-50',
                                        (iconConfig[type] || iconConfig.info).btn,
                                    ]"
                                >
                                    {{ confirmText }}
                                </button>
                            </div>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>
