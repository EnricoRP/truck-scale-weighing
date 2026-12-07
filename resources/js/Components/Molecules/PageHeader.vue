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
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-md border border-slate-200 bg-white px-5 py-3.5 shadow-2xs">
        <div>
            <h1 class="text-lg font-bold tracking-tight text-[#495057]">{{ title }}</h1>
            <nav v-if="breadcrumbs && breadcrumbs.length > 0" aria-label="Breadcrumb" class="mt-0.5">
                <ol class="flex flex-wrap items-center gap-1.5 text-[13px]">
                    <li
                        v-for="(crumb, index) in breadcrumbs"
                        :key="index"
                        class="inline-flex items-center gap-1.5"
                    >
                        <span v-if="index > 0" class="text-slate-400">/</span>
                        <Link
                            v-if="crumb.url && !crumb.active && index !== breadcrumbs.length - 1"
                            :href="crumb.url"
                            class="font-medium text-[#17a2b8] hover:text-[#138496] hover:underline"
                        >
                            {{ crumb.label }}
                        </Link>
                        <span v-else class="font-medium text-slate-500">{{ crumb.label }}</span>
                    </li>
                </ol>
            </nav>
            <p v-if="description" class="mt-1 text-xs text-slate-500">{{ description }}</p>
        </div>

        <div v-if="$slots.actions || $slots.default" class="flex flex-wrap items-center gap-2 ml-auto">
            <slot name="actions">
                <slot />
            </slot>
        </div>
    </div>
</template>
