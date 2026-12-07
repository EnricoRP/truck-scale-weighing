<script setup>
import { useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PageHeader from '@/Components/Molecules/PageHeader.vue';
import FormCard from '@/Components/Organisms/FormCard.vue';
import InputLabel from '@/Components/Atoms/InputLabel.vue';
import TextInput from '@/Components/Atoms/TextInput.vue';
import SelectInput from '@/Components/Atoms/SelectInput.vue';
import InputError from '@/Components/Atoms/InputError.vue';

const props = defineProps({
    isEdit: {
        type: Boolean,
        default: false,
    },
    user: {
        type: Object,
        default: null,
    },
});

const form = useForm({
    is_edit: props.isEdit ? 'true' : 'false',
    id_key: props.user?.id || '',
    name: props.user?.name || '',
    user_level: props.user?.user_level || 3,
    email: props.user?.email || '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('user.store'));
};
</script>

<template>
    <AuthenticatedLayout :title="isEdit ? 'Edit User' : 'Tambah User'" menu="user">
        <PageHeader
            :title="isEdit ? 'Edit User' : 'Tambah User'"
            :breadcrumbs="[
                { label: 'Home', url: route('home') },
                { label: 'Master User', url: route('user') },
                { label: isEdit ? 'Edit' : 'Tambah', active: true },
            ]"
        />

        <FormCard
            :title="isEdit ? `Edit User (${user?.email})` : 'Form User Baru'"
            :back-url="route('user')"
            :processing="form.processing"
            @submit="submit"
        >
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <InputLabel for-id="name" value="Nama User" required />
                    <TextInput id="name" v-model="form.name" :invalid="Boolean(form.errors.name)" required />
                    <InputError :message="form.errors.name" />
                </div>

                <div>
                    <InputLabel for-id="user_level" value="Level Akses" required />
                    <SelectInput id="user_level" v-model="form.user_level" :invalid="Boolean(form.errors.user_level)" required>
                        <option :value="1">Super Admin</option>
                        <option :value="2">Admin</option>
                        <option :value="3">Operator</option>
                    </SelectInput>
                    <InputError :message="form.errors.user_level" />
                </div>

                <div class="sm:col-span-2">
                    <InputLabel for-id="email" value="Username" required />
                    <TextInput id="email" v-model="form.email" :invalid="Boolean(form.errors.email)" required />
                    <InputError :message="form.errors.email" />
                </div>

                <template v-if="!isEdit">
                    <div>
                        <InputLabel for-id="password" value="Password" required />
                        <TextInput id="password" type="password" v-model="form.password" :invalid="Boolean(form.errors.password)" required />
                        <InputError :message="form.errors.password" />
                    </div>

                    <div>
                        <InputLabel for-id="password_confirmation" value="Konfirmasi Password" required />
                        <TextInput id="password_confirmation" type="password" v-model="form.password_confirmation" required />
                    </div>
                </template>
            </div>
        </FormCard>
    </AuthenticatedLayout>
</template>
