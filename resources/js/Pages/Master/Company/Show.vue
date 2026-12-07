<script setup>
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, Pencil } from 'lucide-vue-next';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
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
                <Link
                    :href="route('company.create', company.CompanyID)"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-amber-500 px-3.5 py-2 text-xs font-semibold text-white hover:bg-amber-600"
                >
                    <Pencil class="h-3.5 w-3.5" />
                    <span>Edit</span>
                </Link>
                <Link
                    :href="route('company')"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50"
                >
                    <ArrowLeft class="h-3.5 w-3.5" />
                    <span>Kembali</span>
                </Link>
            </template>
        </PageHeader>

        <div class="rounded-xl border border-slate-200/80 border-t-[3px] border-t-[#17a2b8] bg-white p-6 shadow-sm">
            <dl class="grid grid-cols-1 gap-x-6 gap-y-5 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">ID Perusahaan</dt>
                    <dd class="mt-1 text-sm font-bold text-[#138496]">{{ company.CompanyID }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Nama Perusahaan</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ company.CompanyName }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Alamat</dt>
                    <dd class="mt-1 text-sm text-slate-700">{{ company.CompanyAddress || '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Kota</dt>
                    <dd class="mt-1 text-sm text-slate-700">{{ company.CompanyCity || '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Negara</dt>
                    <dd class="mt-1 text-sm text-slate-700">{{ company.CompanyCountry || '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Inisial</dt>
                    <dd class="mt-1 text-sm text-slate-700">{{ company.CompanyInitial || '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Keterangan</dt>
                    <dd class="mt-1 text-sm text-slate-700">{{ company.Remark || '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Dibuat Oleh</dt>
                    <dd class="mt-1 text-xs text-slate-600">{{ company.user_add_name || '-' }} ({{ company.dtRecord || '-' }})</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Diubah Oleh</dt>
                    <dd class="mt-1 text-xs text-slate-600">{{ company.user_edit_name || '-' }} ({{ company.dtModified || '-' }})</dd>
                </div>
            </dl>
        </div>
    </AuthenticatedLayout>
</template>
