<script setup>
import { Link } from '@inertiajs/vue3';
import { ChevronRight } from 'lucide-vue-next';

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
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-xl border border-slate-200/80 border-t-[3px] border-t-[#17a2b8] bg-white px-5 py-4 shadow-sm">
        <div>
            <h1 class="text-xl font-bold tracking-tight text-[#495057]">{{ title }}</h1>
            <nav v-if="breadcrumbs && breadcrumbs.length > 0" aria-label="Breadcrumb" class="mt-1">
                <ol class="flex flex-wrap items-center gap-1.5 text-xs">
                    <li
                        v-for="(crumb, index) in breadcrumbs"
                        :key="index"
                        class="inline-flex items-center gap-1.5"
                    >
                        <ChevronRight v-if="index > 0" class="h-3.5 w-3.5 text-slate-400" />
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

        <div v-if="$slots.actions || $slots.default" class="flex flex-wrap items-center gap-2">
            <slot name="actions">
                <slot />
            </slot>
        </div>
    </div>
</template>
