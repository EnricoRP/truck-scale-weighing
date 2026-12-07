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
                    'inline-flex h-8 min-w-[2rem] items-center justify-center rounded px-2.5 text-xs font-semibold transition-colors',
                    link.active
                        ? 'bg-brand text-white border border-brand'
                        : 'border border-line bg-surface-card text-ink hover:bg-surface-hover',
                ]"
            >
                <ChevronLeft v-if="isPrev(link.label)" class="h-3.5 w-3.5" />
                <ChevronRight v-else-if="isNext(link.label)" class="h-3.5 w-3.5" />
                <span v-else v-html="link.label" />
            </Link>
            <span
                v-else
                class="inline-flex h-8 min-w-[2rem] items-center justify-center rounded border border-line bg-surface-subtle px-2.5 text-xs font-medium text-ink-subtle"
            >
                <ChevronLeft v-if="isPrev(link.label)" class="h-3.5 w-3.5" />
                <ChevronRight v-else-if="isNext(link.label)" class="h-3.5 w-3.5" />
                <span v-else v-html="link.label" />
            </span>
        </template>
    </nav>
</template>
