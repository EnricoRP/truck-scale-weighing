<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    title: {
        type: String,
        required: true,
    },
    description: {
        type: String,
        default: '',
    },
    breadcrumbs: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-md border border-line bg-surface-card px-5 py-3.5 shadow-2xs">
        <div>
            <h1 class="text-lg font-bold tracking-tight text-ink">{{ title }}</h1>
            <nav v-if="breadcrumbs && breadcrumbs.length > 0" aria-label="Breadcrumb" class="mt-0.5">
                <ol class="flex flex-wrap items-center gap-1.5 text-[13px]">
                    <li
                        v-for="(crumb, index) in breadcrumbs"
                        :key="index"
                        class="inline-flex items-center gap-1.5"
                    >
                        <span v-if="index > 0" class="text-ink-subtle">/</span>
                        <Link
                            v-if="crumb.url && !crumb.active && index !== breadcrumbs.length - 1"
                            :href="crumb.url"
                            class="font-medium text-brand hover:text-brand-hover hover:underline"
                        >
                            {{ crumb.label }}
                        </Link>
                        <span v-else class="font-medium text-ink-muted">{{ crumb.label }}</span>
                    </li>
                </ol>
            </nav>
            <p v-if="description" class="mt-1 text-xs text-ink-muted">{{ description }}</p>
        </div>

        <div v-if="$slots.actions || $slots.default" class="flex flex-wrap items-center gap-2 ml-auto">
            <slot name="actions">
                <slot />
            </slot>
        </div>
    </div>
</template>
