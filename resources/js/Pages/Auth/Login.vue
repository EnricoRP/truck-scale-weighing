<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { Scale, Lock, User as UserIcon, LogIn } from 'lucide-vue-next';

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
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 via-slate-900 to-indigo-950 px-4 py-12">
        <Head title="Login — Truck Scale" />

        <div class="w-full max-w-md">
            <!-- Brand Header -->
            <div class="mb-8 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-600 text-white shadow-lg shadow-indigo-600/30">
                    <Scale class="h-7 w-7" />
                </div>
                <h1 class="text-2xl font-extrabold tracking-tight text-white">Truck Scale System</h1>
                <p class="mt-1 text-sm text-slate-400">PT. Central Motor Wheel Indonesia</p>
            </div>

            <!-- Login Card -->
            <div class="rounded-2xl border border-slate-800 bg-white p-7 shadow-2xl">
                <h2 class="text-lg font-bold text-slate-900">Masuk ke Akun Anda</h2>
                <p class="mt-1 text-xs text-slate-500">Gunakan username dan password yang terdaftar.</p>

                <form @submit.prevent="submit" class="mt-6 space-y-5">
                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">
                            Username
                        </label>
                        <div class="relative">
                            <UserIcon class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                            <input
                                id="email"
                                v-model="form.email"
                                type="text"
                                name="email"
                                autocomplete="username"
                                required
                                autofocus
                                placeholder="Masukkan username"
                                class="block w-full rounded-xl border border-slate-300 bg-slate-50 py-2.5 pl-10 pr-3.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                            />
                        </div>
                        <p v-if="form.errors.email" class="mt-1.5 text-xs font-medium text-rose-600">
                            {{ form.errors.email }}
                        </p>
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">
                            Password
                        </label>
                        <div class="relative">
                            <Lock class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                            <input
                                id="password"
                                v-model="form.password"
                                type="password"
                                name="password"
                                autocomplete="current-password"
                                required
                                placeholder="Masukkan password"
                                class="block w-full rounded-xl border border-slate-300 bg-slate-50 py-2.5 pl-10 pr-3.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                            />
                        </div>
                        <p v-if="form.errors.password" class="mt-1.5 text-xs font-medium text-rose-600">
                            {{ form.errors.password }}
                        </p>
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                            <input
                                v-model="form.remember"
                                type="checkbox"
                                class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                            />
                            <span>Ingat sesi login</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-600/25 transition-all hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-60"
                    >
                        <LogIn class="h-4 w-4" />
                        <span>{{ form.processing ? 'Memproses...' : 'Masuk' }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</template>
