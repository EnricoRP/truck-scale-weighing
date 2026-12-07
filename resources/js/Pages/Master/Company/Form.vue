<script setup>
import { useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PageHeader from '@/Components/Molecules/PageHeader.vue';
import FormCard from '@/Components/Organisms/FormCard.vue';
import InputLabel from '@/Components/Atoms/InputLabel.vue';
import TextInput from '@/Components/Atoms/TextInput.vue';
import InputError from '@/Components/Atoms/InputError.vue';

const props = defineProps({
    isEdit: {
        type: Boolean,
        default: false,
    },
    nextId: {
        type: String,
        default: '',
    },
    company: {
        type: Object,
        default: null,
    },
});

const form = useForm({
    is_edit: props.isEdit ? 'true' : 'false',
    id_key: props.company?.CompanyID || '',
    CompanyID: props.company?.CompanyID || props.nextId || 'AUTO',
    CompanyName: props.company?.CompanyName || '',
    CompanyAddress: props.company?.CompanyAddress || '',
    CompanyCity: props.company?.CompanyCity || '',
    CompanyCountry: props.company?.CompanyCountry || '',
    CompanyInitial: props.company?.CompanyInitial || '',
    Remark: props.company?.Remark || '',
});

const submit = () => {
    form.post(route('company.store'));
};
</script>

<template>
    <AuthenticatedLayout :title="isEdit ? 'Edit Perusahaan' : 'Tambah Perusahaan'" menu="company">
        <PageHeader
            :title="isEdit ? 'Edit Perusahaan / Supplier' : 'Tambah Perusahaan / Supplier'"
            :breadcrumbs="[
                { label: 'Home', url: route('home') },
                { label: 'Master Perusahaan', url: route('company') },
                { label: isEdit ? 'Edit' : 'Tambah', active: true },
            ]"
        />

        <FormCard
            :title="isEdit ? `Edit Data (${company?.CompanyID})` : 'Form Perusahaan Baru'"
            :back-url="route('company')"
            :processing="form.processing"
            @submit="submit"
        >
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <InputLabel for-id="CompanyID" value="ID Perusahaan" />
                    <TextInput id="CompanyID" v-model="form.CompanyID" readonly />
                </div>

                <div>
                    <InputLabel for-id="CompanyName" value="Nama Perusahaan" required />
                    <TextInput
                        id="CompanyName"
                        v-model="form.CompanyName"
                        :invalid="Boolean(form.errors.CompanyName)"
                        placeholder="Contoh: PT. Central Motor Wheel Indonesia"
                        required
                    />
                    <InputError :message="form.errors.CompanyName" />
                </div>

                <div class="sm:col-span-2">
                    <InputLabel for-id="CompanyAddress" value="Alamat Perusahaan" />
                    <textarea
                        id="CompanyAddress"
                        v-model="form.CompanyAddress"
                        rows="3"
                        placeholder="Alamat lengkap perusahaan"
                        class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                    />
                    <InputError :message="form.errors.CompanyAddress" />
                </div>

                <div>
                    <InputLabel for-id="CompanyCity" value="Kota Perusahaan" />
                    <TextInput id="CompanyCity" v-model="form.CompanyCity" placeholder="Contoh: Pasuruan" />
                </div>

                <div>
                    <InputLabel for-id="CompanyCountry" value="Negara Perusahaan" />
                    <TextInput id="CompanyCountry" v-model="form.CompanyCountry" placeholder="Contoh: Indonesia" />
                </div>

                <div>
                    <InputLabel for-id="CompanyInitial" value="Inisial Perusahaan" />
                    <TextInput id="CompanyInitial" v-model="form.CompanyInitial" placeholder="Contoh: CMWI" />
                </div>

                <div>
                    <InputLabel for-id="Remark" value="Keterangan" />
                    <TextInput id="Remark" v-model="form.Remark" placeholder="Catatan tambahan (opsional)" />
                </div>
            </div>
        </FormCard>
    </AuthenticatedLayout>
</template>
