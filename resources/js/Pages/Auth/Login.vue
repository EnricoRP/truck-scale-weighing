<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { LogIn } from 'lucide-vue-next';
import AppButton from '@/Components/Atoms/AppButton.vue';
import InputError from '@/Components/Atoms/InputError.vue';
import InputLabel from '@/Components/Atoms/InputLabel.vue';
import TextInput from '@/Components/Atoms/TextInput.vue';
import BaseCard from '@/Components/Molecules/BaseCard.vue';

const form = useForm({
    email: '',
    password: '',
    remember: true,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <div class="min-h-screen flex items-center justify-center bg-surface-page px-4 py-12 text-ink">
        <Head title="Login — Truck Scale" />

        <div class="w-full max-w-md">
            <!-- Brand Header -->
            <div class="mb-6 text-center">
                <div class="mx-auto mb-3 flex items-center justify-center">
                    <img src="/image/icon.png" alt="PT. CMWI Truck Scale" class="h-14 w-auto object-contain" />
                </div>
                <h1 class="text-2xl font-extrabold tracking-tight text-ink-strong">Truck Scale System</h1>
                <p class="mt-1 text-sm text-ink-muted">PT. Central Motor Wheel Indonesia</p>
            </div>

            <!-- Login Card -->
            <BaseCard title="Login to your account" subtitle="Gunakan username dan password yang terdaftar">
                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <InputLabel for-id="email" value="Username" required />
                        <TextInput
                            id="email"
                            v-model="form.email"
                            type="text"
                            name="email"
                            autocomplete="username"
                            required
                            autofocus
                            :invalid="Boolean(form.errors.email)"
                            placeholder="Masukkan username"
                        />
                        <InputError :message="form.errors.email" />
                    </div>

                    <div>
                        <InputLabel for-id="password" value="Password" required />
                        <TextInput
                            id="password"
                            v-model="form.password"
                            type="password"
                            name="password"
                            autocomplete="current-password"
                            required
                            :invalid="Boolean(form.errors.password)"
                            placeholder="Masukkan password"
                        />
                        <InputError :message="form.errors.password" />
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="inline-flex items-center gap-2 text-xs text-ink-muted cursor-pointer">
                            <input
                                v-model="form.remember"
                                type="checkbox"
                                class="rounded border-line-strong text-primary focus:ring-primary"
                            />
                            <span>Ingat sesi login</span>
                        </label>
                    </div>

                    <AppButton
                        type="submit"
                        variant="primary"
                        :processing="form.processing"
                        class="w-full"
                    >
                        <LogIn class="h-4 w-4" />
                        <span>{{ form.processing ? 'Memproses...' : 'Masuk' }}</span>
                    </AppButton>
                </form>
            </BaseCard>
        </div>
    </div>
</template>
