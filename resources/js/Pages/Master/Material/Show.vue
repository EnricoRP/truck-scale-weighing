<script setup>
import { ArrowLeft, Pencil } from 'lucide-vue-next';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import AppButton from '@/Components/Atoms/AppButton.vue';
import CodeBadge from '@/Components/Atoms/CodeBadge.vue';
import BaseCard from '@/Components/Molecules/BaseCard.vue';
import PageHeader from '@/Components/Molecules/PageHeader.vue';

defineProps({
    material: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <AuthenticatedLayout title="Detail Material" menu="material">
        <PageHeader
            title="Detail Material"
            :breadcrumbs="[
                { label: 'Home', url: route('home') },
                { label: 'Master Material', url: route('material') },
                { label: material.MaterialID, active: true },
            ]"
        >
            <template #actions>
                <AppButton :href="route('material.create', material.MaterialID)" variant="warning" size="sm">
                    <Pencil class="h-3.5 w-3.5" />
                    <span>Edit</span>
                </AppButton>
                <AppButton :href="route('material')" variant="outline" size="sm">
                    <ArrowLeft class="h-3.5 w-3.5" />
                    <span>Kembali</span>
                </AppButton>
            </template>
        </PageHeader>

        <BaseCard>
            <dl class="grid grid-cols-1 gap-x-6 gap-y-5 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-ink-subtle">ID Material</dt>
                    <dd class="mt-1"><CodeBadge>{{ material.MaterialID }}</CodeBadge></dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-ink-subtle">Nama Material</dt>
                    <dd class="mt-1 text-sm font-semibold text-ink-strong">{{ material.MaterialName }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-ink-subtle">Tipe</dt>
                    <dd class="mt-1 text-sm text-ink">{{ material.Type || '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-ink-subtle">Kategori</dt>
                    <dd class="mt-1 text-sm text-ink">{{ material.Category || '-' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-ink-subtle">Keterangan</dt>
                    <dd class="mt-1 text-sm text-ink">{{ material.Remark || '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-ink-subtle">Dibuat Oleh</dt>
                    <dd class="mt-1 text-xs text-ink-muted">{{ material.user_add_name || '-' }} ({{ material.dtRecord || '-' }})</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-ink-subtle">Diubah Oleh</dt>
                    <dd class="mt-1 text-xs text-ink-muted">{{ material.user_edit_name || '-' }} ({{ material.dtModified || '-' }})</dd>
                </div>
            </dl>
        </BaseCard>
    </AuthenticatedLayout>
</template>
