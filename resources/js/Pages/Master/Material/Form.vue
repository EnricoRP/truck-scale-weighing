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
    material: {
        type: Object,
        default: null,
    },
});

const form = useForm({
    is_edit: props.isEdit ? 'true' : 'false',
    id_key: props.material?.MaterialID || '',
    MaterialID: props.material?.MaterialID || props.nextId || 'AUTO',
    MaterialName: props.material?.MaterialName || '',
    Type: props.material?.Type || '',
    Category: props.material?.Category || '',
    Remark: props.material?.Remark || '',
});

const submit = () => {
    form.post(route('material.store'));
};
</script>

<template>
    <AuthenticatedLayout :title="isEdit ? 'Edit Material' : 'Tambah Material'" menu="material">
        <PageHeader
            :title="isEdit ? 'Edit Material' : 'Tambah Material'"
            :breadcrumbs="[
                { label: 'Home', url: route('home') },
                { label: 'Master Material', url: route('material') },
                { label: isEdit ? 'Edit' : 'Tambah', active: true },
            ]"
        />

        <FormCard
            :title="isEdit ? `Edit Material (${material?.MaterialID})` : 'Form Material Baru'"
            :back-url="route('material')"
            :processing="form.processing"
            @submit="submit"
        >
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <InputLabel for-id="MaterialID" value="ID Material" />
                    <TextInput id="MaterialID" v-model="form.MaterialID" readonly />
                </div>

                <div>
                    <InputLabel for-id="MaterialName" value="Nama Material" required />
                    <TextInput
                        id="MaterialName"
                        v-model="form.MaterialName"
                        :invalid="Boolean(form.errors.MaterialName)"
                        placeholder="Contoh: SCRAP Aluminium"
                        required
                    />
                    <InputError :message="form.errors.MaterialName" />
                </div>

                <div>
                    <InputLabel for-id="Type" value="Tipe Material" />
                    <TextInput id="Type" v-model="form.Type" placeholder="Contoh: Alloy / Kiriko" />
                </div>

                <div>
                    <InputLabel for-id="Category" value="Kategori Material" />
                    <TextInput id="Category" v-model="form.Category" placeholder="Contoh: Aluminium" />
                </div>

                <div class="sm:col-span-2">
                    <InputLabel for-id="Remark" value="Keterangan (Kode Pivot Kiriko)" />
                    <TextInput id="Remark" v-model="form.Remark" placeholder="Catatan / kode tipe wheel untuk report Kiriko" />
                </div>
            </div>
        </FormCard>
    </AuthenticatedLayout>
</template>
