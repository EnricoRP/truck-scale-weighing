<script setup>
import { Link } from '@inertiajs/vue3';
import { ChevronLeft, ChevronRight } from 'lucide-vue-next';

defineProps({
    links: {
        type: Array,
        default: () => [],
    },
});

const isPrev = (label) => {
    const s = String(label || '');
    return s.includes('Previous') || s.includes('&laquo;') || s.includes('«');
};
const isNext = (label) => {
    const s = String(label || '');
    return s.includes('Next') || s.includes('&raquo;') || s.includes('»');
};
</script>

<template>
    <nav v-if="links && links.length > 3" aria-label="Navigasi halaman" class="flex items-center gap-1">
        <template v-for="(link, idx) in links" :key="idx">
            <Link
                v-if="link.url"
                :href="link.url"
                preserve-scroll
                :class="[
                    'inline-flex h-8 min-w-[2rem] items-center justify-center rounded-lg px-2.5 text-xs font-semibold transition-colors',
                    link.active
                        ? 'bg-indigo-600 text-white shadow-sm'
                        : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-100',
                ]"
            >
                <ChevronLeft v-if="isPrev(link.label)" class="h-3.5 w-3.5" />
                <ChevronRight v-else-if="isNext(link.label)" class="h-3.5 w-3.5" />
                <span v-else v-html="link.label" />
            </Link>
            <span
                v-else
                class="inline-flex h-8 min-w-[2rem] items-center justify-center rounded-lg border border-slate-100 bg-slate-50 px-2.5 text-xs font-medium text-slate-400"
            >
                <ChevronLeft v-if="isPrev(link.label)" class="h-3.5 w-3.5" />
                <ChevronRight v-else-if="isNext(link.label)" class="h-3.5 w-3.5" />
                <span v-else v-html="link.label" />
            </span>
        </template>
    </nav>
</template>
