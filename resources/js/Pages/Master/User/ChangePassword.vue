<script setup>
import { useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PageHeader from '@/Components/Molecules/PageHeader.vue';
import FormCard from '@/Components/Organisms/FormCard.vue';
import InputLabel from '@/Components/Atoms/InputLabel.vue';
import TextInput from '@/Components/Atoms/TextInput.vue';
import InputError from '@/Components/Atoms/InputError.vue';

const props = defineProps({
    user: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    id: props.user.id,
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('user.changePasswordSave'), {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <AuthenticatedLayout title="Ganti Password" menu="user">
        <PageHeader
            title="Ganti Password"
            :breadcrumbs="[
                { label: 'Home', url: route('home') },
                { label: 'Ganti Password', active: true },
            ]"
        />

        <FormCard
            :title="`Ubah Password (${user.name})`"
            :back-url="route('home')"
            submit-text="Simpan Password"
            :processing="form.processing"
            @submit="submit"
        >
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 max-w-2xl">
                <div>
                    <InputLabel for-id="password" value="Password Baru" required />
                    <TextInput id="password" type="password" v-model="form.password" :invalid="Boolean(form.errors.password)" required />
                    <InputError :message="form.errors.password" />
                </div>

                <div>
                    <InputLabel for-id="password_confirmation" value="Konfirmasi Password Baru" required />
                    <TextInput id="password_confirmation" type="password" v-model="form.password_confirmation" required />
                </div>
            </div>
        </FormCard>
    </AuthenticatedLayout>
</template>
