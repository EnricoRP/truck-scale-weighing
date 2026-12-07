<script setup>
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue';
import { X } from 'lucide-vue-next';

defineProps({
    open: {
        type: Boolean,
        default: false,
    },
    title: {
        type: String,
        default: '',
    },
    maxWidth: {
        type: String,
        default: '5xl', // 'md' | 'lg' | '2xl' | '5xl'
    },
});

const emit = defineEmits(['close']);

const widthClass = {
    md: 'max-w-md',
    lg: 'max-w-lg',
    '2xl': 'max-w-2xl',
    '5xl': 'max-w-5xl',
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
                        <DialogPanel
                            :class="[
                                'w-full transform overflow-hidden rounded-md border border-line bg-surface-card shadow-xl transition-all',
                                widthClass[maxWidth] || widthClass['5xl'],
                            ]"
                        >
                            <div class="flex items-center justify-between border-b border-line px-5 py-3">
                                <DialogTitle as="h3" class="text-sm font-bold text-ink">
                                    {{ title }}
                                </DialogTitle>
                                <button
                                    type="button"
                                    @click="emit('close')"
                                    class="rounded p-1 text-ink-subtle hover:bg-surface-hover hover:text-ink"
                                    aria-label="Tutup"
                                >
                                    <X class="h-4 w-4" />
                                </button>
                            </div>
                            <div class="max-h-[75vh] overflow-auto p-5">
                                <slot />
                            </div>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>
