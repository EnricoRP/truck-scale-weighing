<script setup>
import { Head, Link, usePage, router } from '@inertiajs/vue3';
import { computed, ref, onMounted, onUnmounted } from 'vue';
import {
    Scale,
    Home,
    Database,
    ClipboardList,
    FileBarChart2,
    Settings,
    ChevronDown,
    LogOut,
    KeyRound,
    Menu,
    X,
    CheckCircle2,
    AlertTriangle,
    Info,
} from 'lucide-vue-next';

const props = defineProps({
    title: {
        type: String,
        default: 'Truck Scale',
    },
    menu: {
        type: String,
        default: '',
    },
});

const page = usePage();
const user = computed(() => page.props.auth?.user || null);
const userLevel = computed(() => Number(user.value?.user_level ?? 3));
const canAccessMasterAndReport = computed(() => userLevel.value !== 3);
const isSuperadmin = computed(() => userLevel.value === 1);
const flash = computed(() => page.props.flash || {});

const userInitials = computed(() => {
    const raw = String(user.value?.name || user.value?.email || 'US').trim();
    return raw.slice(0, 2).toUpperCase();
});

const openDropdown = ref(null);
const mobileMenuOpen = ref(false);

const toggleDropdown = (name, e) => {
    e?.stopPropagation();
    openDropdown.value = openDropdown.value === name ? null : name;
};

const closeAll = () => {
    openDropdown.value = null;
};

onMounted(() => window.addEventListener('click', closeAll));
onUnmounted(() => window.removeEventListener('click', closeAll));

const logout = () => {
    router.post(route('logout'));
};
</script>

<template>
    <div class="min-h-screen flex flex-col bg-slate-50">
        <Head :title="title" />

        <!-- Top Navbar -->
        <header class="no-print sticky top-0 z-30 border-b border-slate-800 bg-slate-900 text-white shadow-sm">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between gap-4">
                    <!-- Brand + Desktop Nav -->
                    <div class="flex items-center gap-6">
                        <Link :href="userLevel === 3 ? route('weighing') : route('home')" class="flex items-center gap-2.5 shrink-0">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-sm shadow-indigo-500/30">
                                <Scale class="h-5 w-5" />
                            </div>
                            <div class="leading-tight">
                                <span class="block text-sm font-extrabold tracking-tight text-white">TRUCK SCALE</span>
                                <span class="block text-[10px] font-medium uppercase tracking-widest text-slate-400">PT. CMWI</span>
                            </div>
                        </Link>

                        <nav class="hidden lg:flex items-center gap-1">
                            <Link
                                :href="route('home')"
                                :class="[
                                    'inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium transition-colors',
                                    menu === 'dashboard' ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white',
                                ]"
                            >
                                <Home class="h-4 w-4" />
                                <span>Home</span>
                            </Link>

                            <!-- Master (Superadmin & Admin) -->
                            <div v-if="canAccessMasterAndReport" class="relative">
                                <button
                                    type="button"
                                    @click="toggleDropdown('master', $event)"
                                    :class="[
                                        'inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium transition-colors',
                                        menu === 'company' || menu === 'material' ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white',
                                    ]"
                                >
                                    <Database class="h-4 w-4" />
                                    <span>Master</span>
                                    <ChevronDown class="h-3.5 w-3.5 opacity-70" />
                                </button>
                                <div
                                    v-if="openDropdown === 'master'"
                                    class="absolute left-0 mt-2 w-60 rounded-xl border border-slate-200 bg-white py-1.5 text-slate-700 shadow-xl ring-1 ring-black/5"
                                >
                                    <Link :href="route('company')" class="block px-4 py-2 text-sm font-medium hover:bg-slate-50 hover:text-indigo-600">
                                        Master Perusahaan / Supplier
                                    </Link>
                                    <Link :href="route('material')" class="block px-4 py-2 text-sm font-medium hover:bg-slate-50 hover:text-indigo-600">
                                        Master Material
                                    </Link>
                                </div>
                            </div>

                            <!-- Transaksi (Semua Level) -->
                            <div class="relative">
                                <button
                                    type="button"
                                    @click="toggleDropdown('weighing', $event)"
                                    :class="[
                                        'inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium transition-colors',
                                        menu === 'weighing' ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white',
                                    ]"
                                >
                                    <ClipboardList class="h-4 w-4" />
                                    <span>Transaksi</span>
                                    <ChevronDown class="h-3.5 w-3.5 opacity-70" />
                                </button>
                                <div
                                    v-if="openDropdown === 'weighing'"
                                    class="absolute left-0 mt-2 w-56 rounded-xl border border-slate-200 bg-white py-1.5 text-slate-700 shadow-xl ring-1 ring-black/5"
                                >
                                    <Link :href="route('weighing')" class="block px-4 py-2 text-sm font-medium hover:bg-slate-50 hover:text-indigo-600">
                                        Penimbangan Masuk
                                    </Link>
                                    <Link :href="route('weighing.2')" class="block px-4 py-2 text-sm font-medium hover:bg-slate-50 hover:text-indigo-600">
                                        Penimbangan Keluar
                                    </Link>
                                    <Link :href="route('weighing.create')" class="block px-4 py-2 text-sm font-medium hover:bg-slate-50 hover:text-indigo-600">
                                        Tambah Penimbangan Manual
                                    </Link>
                                    <Link :href="route('weighing.editList')" class="block px-4 py-2 text-sm font-medium hover:bg-slate-50 hover:text-indigo-600">
                                        Edit Penimbangan
                                    </Link>
                                </div>
                            </div>

                            <!-- Laporan (Superadmin & Admin) -->
                            <div v-if="canAccessMasterAndReport" class="relative">
                                <button
                                    type="button"
                                    @click="toggleDropdown('report', $event)"
                                    :class="[
                                        'inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium transition-colors',
                                        menu === 'report' ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white',
                                    ]"
                                >
                                    <FileBarChart2 class="h-4 w-4" />
                                    <span>Laporan</span>
                                    <ChevronDown class="h-3.5 w-3.5 opacity-70" />
                                </button>
                                <div
                                    v-if="openDropdown === 'report'"
                                    class="absolute left-0 mt-2 w-72 rounded-xl border border-slate-200 bg-white py-1.5 text-slate-700 shadow-xl ring-1 ring-black/5"
                                >
                                    <Link :href="route('report.daily')" class="block px-4 py-2 text-sm font-medium hover:bg-slate-50 hover:text-indigo-600">
                                        Laporan Harian
                                    </Link>
                                    <Link :href="route('report.weighing1')" class="block px-4 py-2 text-sm font-medium hover:bg-slate-50 hover:text-indigo-600">
                                        Laporan Truck Belum Timbang II
                                    </Link>
                                    <Link :href="route('report.percompany')" class="block px-4 py-2 text-sm font-medium hover:bg-slate-50 hover:text-indigo-600">
                                        Laporan Per Perusahaan
                                    </Link>
                                    <Link :href="route('report.permaterial')" class="block px-4 py-2 text-sm font-medium hover:bg-slate-50 hover:text-indigo-600">
                                        Laporan Per Material
                                    </Link>
                                    <Link :href="route('report.editTransaction')" class="block px-4 py-2 text-sm font-medium hover:bg-slate-50 hover:text-indigo-600">
                                        Laporan Koreksi Data
                                    </Link>
                                    <Link :href="route('report.historyEdit')" class="block px-4 py-2 text-sm font-medium hover:bg-slate-50 hover:text-indigo-600">
                                        Laporan History Koreksi
                                    </Link>
                                    <div class="my-1 border-t border-slate-100" />
                                    <Link :href="route('report.truckScaleKiriko')" class="block px-4 py-2 text-sm font-medium hover:bg-slate-50 hover:text-indigo-600">
                                        Laporan Truck Scale - KIRIKO
                                    </Link>
                                </div>
                            </div>

                            <!-- Manajemen User & Sistem (Superadmin Only) -->
                            <div v-if="isSuperadmin" class="relative">
                                <button
                                    type="button"
                                    @click="toggleDropdown('user', $event)"
                                    :class="[
                                        'inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium transition-colors',
                                        menu === 'user' || menu === 'host' ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white',
                                    ]"
                                >
                                    <Settings class="h-4 w-4" />
                                    <span>Manajemen</span>
                                    <ChevronDown class="h-3.5 w-3.5 opacity-70" />
                                </button>
                                <div
                                    v-if="openDropdown === 'user'"
                                    class="absolute left-0 mt-2 w-56 rounded-xl border border-slate-200 bg-white py-1.5 text-slate-700 shadow-xl ring-1 ring-black/5"
                                >
                                    <Link :href="route('user')" class="block px-4 py-2 text-sm font-medium hover:bg-slate-50 hover:text-indigo-600">
                                        Master User
                                    </Link>
                                    <Link :href="route('host')" class="block px-4 py-2 text-sm font-medium hover:bg-slate-50 hover:text-indigo-600">
                                        PLC Host Setting
                                    </Link>
                                    <Link :href="route('home.activity')" class="block px-4 py-2 text-sm font-medium hover:bg-slate-50 hover:text-indigo-600">
                                        Activity Log
                                    </Link>
                                </div>
                            </div>
                        </nav>
                    </div>

                    <!-- Right: User Menu & Mobile Toggle -->
                    <div class="flex items-center gap-3">
                        <div v-if="user" class="relative">
                            <button
                                type="button"
                                @click="toggleDropdown('profile', $event)"
                                class="flex items-center gap-2.5 rounded-xl bg-slate-800/80 px-2.5 py-1.5 text-left hover:bg-slate-800 transition-colors"
                            >
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600 text-xs font-bold text-white">
                                    {{ userInitials }}
                                </span>
                                <span class="hidden sm:block leading-tight">
                                    <span class="block text-xs font-semibold text-white">{{ user.name }}</span>
                                    <span class="block text-[11px] text-indigo-300">{{ user.role_label }}</span>
                                </span>
                                <ChevronDown class="h-3.5 w-3.5 text-slate-400" />
                            </button>
                            <div
                                v-if="openDropdown === 'profile'"
                                class="absolute right-0 mt-2 w-52 rounded-xl border border-slate-200 bg-white py-1.5 text-slate-700 shadow-xl ring-1 ring-black/5"
                            >
                                <div class="border-b border-slate-100 px-4 py-2 sm:hidden">
                                    <p class="text-xs font-bold text-slate-900">{{ user.name }}</p>
                                    <p class="text-[11px] text-slate-500">{{ user.role_label }}</p>
                                </div>
                                <Link
                                    :href="route('user.changePassword')"
                                    class="flex items-center gap-2 px-4 py-2 text-sm font-medium hover:bg-slate-50 hover:text-indigo-600"
                                >
                                    <KeyRound class="h-4 w-4" />
                                    <span>Ganti Password</span>
                                </Link>
                                <div class="my-1 border-t border-slate-100" />
                                <button
                                    type="button"
                                    @click="logout"
                                    class="flex w-full items-center gap-2 px-4 py-2 text-left text-sm font-medium text-rose-600 hover:bg-rose-50"
                                >
                                    <LogOut class="h-4 w-4" />
                                    <span>Logout</span>
                                </button>
                            </div>
                        </div>

                        <button
                            type="button"
                            @click="mobileMenuOpen = !mobileMenuOpen"
                            class="inline-flex items-center justify-center rounded-lg p-2 text-slate-300 hover:bg-slate-800 hover:text-white lg:hidden"
                            aria-label="Toggle Menu"
                        >
                            <X v-if="mobileMenuOpen" class="h-5 w-5" />
                            <Menu v-else class="h-5 w-5" />
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Nav -->
            <div v-if="mobileMenuOpen" class="border-t border-slate-800 bg-slate-900 px-4 py-3 space-y-1 lg:hidden">
                <Link :href="route('home')" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-200 hover:bg-slate-800">Home</Link>
                <template v-if="canAccessMasterAndReport">
                    <div class="pt-2 text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3">Master</div>
                    <Link :href="route('company')" class="block rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-slate-800">Master Perusahaan</Link>
                    <Link :href="route('material')" class="block rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-slate-800">Master Material</Link>
                </template>
                <div class="pt-2 text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3">Transaksi</div>
                <Link :href="route('weighing')" class="block rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-slate-800">Penimbangan Masuk</Link>
                <Link :href="route('weighing.2')" class="block rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-slate-800">Penimbangan Keluar</Link>
                <Link :href="route('weighing.create')" class="block rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-slate-800">Tambah Manual</Link>
                <Link :href="route('weighing.editList')" class="block rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-slate-800">Edit Penimbangan</Link>
                <template v-if="canAccessMasterAndReport">
                    <div class="pt-2 text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3">Laporan</div>
                    <Link :href="route('report.daily')" class="block rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-slate-800">Laporan Harian</Link>
                    <Link :href="route('report.weighing1')" class="block rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-slate-800">Belum Timbang II</Link>
                    <Link :href="route('report.percompany')" class="block rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-slate-800">Per Perusahaan</Link>
                    <Link :href="route('report.permaterial')" class="block rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-slate-800">Per Material</Link>
                    <Link :href="route('report.editTransaction')" class="block rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-slate-800">Koreksi Data</Link>
                    <Link :href="route('report.historyEdit')" class="block rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-slate-800">History Koreksi</Link>
                    <Link :href="route('report.truckScaleKiriko')" class="block rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-slate-800">Truck Scale - KIRIKO</Link>
                </template>
                <template v-if="isSuperadmin">
                    <div class="pt-2 text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3">Manajemen</div>
                    <Link :href="route('user')" class="block rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-slate-800">Master User</Link>
                    <Link :href="route('host')" class="block rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-slate-800">PLC Host Setting</Link>
                    <Link :href="route('home.activity')" class="block rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-slate-800">Activity Log</Link>
                </template>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 py-6">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <!-- Flash Messages -->
                <div v-if="flash.success" class="no-print mb-4 flex items-center gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    <CheckCircle2 class="h-5 w-5 shrink-0 text-emerald-600" />
                    <span v-html="flash.success" />
                </div>
                <div v-if="flash.error" class="no-print mb-4 flex items-center gap-2.5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                    <AlertTriangle class="h-5 w-5 shrink-0 text-rose-600" />
                    <span v-html="flash.error" />
                </div>
                <div v-if="flash.warning" class="no-print mb-4 flex items-center gap-2.5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-800">
                    <AlertTriangle class="h-5 w-5 shrink-0 text-amber-600" />
                    <span v-html="flash.warning" />
                </div>
                <div v-if="flash.info" class="no-print mb-4 flex items-center gap-2.5 rounded-xl border border-indigo-200 bg-indigo-50 px-4 py-3 text-sm font-medium text-indigo-800">
                    <Info class="h-5 w-5 shrink-0 text-indigo-600" />
                    <span v-html="flash.info" />
                </div>

                <slot />
            </div>
        </main>

        <!-- Footer -->
        <footer class="no-print border-t border-slate-200 bg-white py-4 text-center text-xs text-slate-500">
            &copy; {{ new Date().getFullYear() }} PT. Central Motor Wheel Indonesia — Truck Scale Weighing System
        </footer>
    </div>
</template>
