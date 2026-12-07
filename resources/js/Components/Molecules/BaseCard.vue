<script setup>
defineProps({
    title: {
        type: String,
        default: '',
    },
    subtitle: {
        type: String,
        default: '',
    },
    padded: {
        type: Boolean,
        default: true,
    },
});
</script>

<template>
    <div class="rounded-md border border-line bg-surface-card overflow-hidden">
        <div
            v-if="title || $slots.header || $slots['header-actions']"
            class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-4 py-2.5"
        >
            <slot name="header">
                <div class="flex items-baseline gap-2">
                    <h2 v-if="title" class="text-sm font-semibold text-ink">{{ title }}</h2>
                    <span v-if="subtitle" class="text-xs text-ink-subtle">{{ subtitle }}</span>
                </div>
            </slot>
            <div v-if="$slots['header-actions']" class="flex flex-wrap items-center gap-2 ml-auto">
                <slot name="header-actions" />
            </div>
        </div>

        <div :class="padded ? 'p-4' : ''">
            <slot />
        </div>

        <div v-if="$slots.footer" class="border-t border-line bg-surface-subtle/60 px-4 py-3">
            <slot name="footer" />
        </div>
    </div>
</template>
