<script setup>
import { ArrowLeft, Pencil } from 'lucide-vue-next';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import AppButton from '@/Components/Atoms/AppButton.vue';
import CodeBadge from '@/Components/Atoms/CodeBadge.vue';
import BaseCard from '@/Components/Molecules/BaseCard.vue';
import PageHeader from '@/Components/Molecules/PageHeader.vue';

defineProps({
    company: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <AuthenticatedLayout title="Detail Perusahaan" menu="company">
        <PageHeader
            title="Detail Perusahaan / Supplier"
            :breadcrumbs="[
                { label: 'Home', url: route('home') },
                { label: 'Master Perusahaan', url: route('company') },
                { label: company.CompanyID, active: true },
            ]"
        >
            <template #actions>
                <AppButton :href="route('company.create', company.CompanyID)" variant="warning" size="sm">
                    <Pencil class="h-3.5 w-3.5" />
                    <span>Edit</span>
                </AppButton>
                <AppButton :href="route('company')" variant="outline" size="sm">
                    <ArrowLeft class="h-3.5 w-3.5" />
                    <span>Kembali</span>
                </AppButton>
            </template>
        </PageHeader>

        <BaseCard>
            <dl class="grid grid-cols-1 gap-x-6 gap-y-5 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-ink-subtle">ID Perusahaan</dt>
                    <dd class="mt-1"><CodeBadge>{{ company.CompanyID }}</CodeBadge></dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-ink-subtle">Nama Perusahaan</dt>
                    <dd class="mt-1 text-sm font-semibold text-ink-strong">{{ company.CompanyName }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-ink-subtle">Alamat</dt>
                    <dd class="mt-1 text-sm text-ink">{{ company.CompanyAddress || '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-ink-subtle">Kota</dt>
                    <dd class="mt-1 text-sm text-ink">{{ company.CompanyCity || '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-ink-subtle">Negara</dt>
                    <dd class="mt-1 text-sm text-ink">{{ company.CompanyCountry || '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-ink-subtle">Inisial</dt>
                    <dd class="mt-1 text-sm text-ink">{{ company.CompanyInitial || '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-ink-subtle">Keterangan</dt>
                    <dd class="mt-1 text-sm text-ink">{{ company.Remark || '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-ink-subtle">Dibuat Oleh</dt>
                    <dd class="mt-1 text-xs text-ink-muted">{{ company.user_add_name || '-' }} ({{ company.dtRecord || '-' }})</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-ink-subtle">Diubah Oleh</dt>
                    <dd class="mt-1 text-xs text-ink-muted">{{ company.user_edit_name || '-' }} ({{ company.dtModified || '-' }})</dd>
                </div>
            </dl>
        </BaseCard>
    </AuthenticatedLayout>
</template>
