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
    <div class="min-h-screen flex flex-col bg-[#f5f7fb] text-[#495057]">
        <Head :title="title" />

        <!-- Top Header 1 (.bg-cyan) & Header 2 (.bg-gray-dark) -->
        <header class="no-print sticky top-0 z-30 shadow-sm">
            <!-- Header 1: Brand & User Profile (Cyan #17a2b8) -->
            <div class="bg-[#17a2b8] text-white border-b border-[#138496]">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex h-14 items-center justify-between gap-4">
                        <Link :href="userLevel === 3 ? route('weighing') : route('home')" class="flex items-center gap-3 shrink-0">
                            <img src="/image/icon_white.png" alt="PT. CMWI" class="h-8 w-auto object-contain" />
                            <div class="leading-tight border-l border-white/25 pl-3">
                                <span class="block text-sm font-extrabold tracking-tight text-white">TRUCK SCALE</span>
                                <span class="block text-[10px] font-medium uppercase tracking-widest text-white/85">PT. CMWI</span>
                            </div>
                        </Link>

                        <!-- Right: User Menu & Mobile Toggle -->
                        <div class="flex items-center gap-3">
                            <div v-if="user" class="relative">
                                <button
                                    type="button"
                                    @click="toggleDropdown('profile', $event)"
                                    class="flex items-center gap-2.5 rounded-lg bg-white/10 px-2.5 py-1.5 text-left hover:bg-white/20 transition-colors"
                                >
                                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-white text-xs font-bold text-[#17a2b8]">
                                        {{ userInitials }}
                                    </span>
                                    <span class="hidden sm:block leading-tight">
                                        <span class="block text-xs font-semibold text-white">{{ user.name }}</span>
                                        <span class="block text-[11px] text-white/85">{{ user.role_label }}</span>
                                    </span>
                                    <ChevronDown class="h-3.5 w-3.5 text-white/80" />
                                </button>
                                <div
                                    v-if="openDropdown === 'profile'"
                                    class="absolute right-0 mt-2 w-52 rounded-xl border border-slate-200 bg-white py-1.5 text-[#495057] shadow-xl ring-1 ring-black/5 z-50"
                                >
                                    <div class="border-b border-slate-100 px-4 py-2 sm:hidden">
                                        <p class="text-xs font-bold text-slate-900">{{ user.name }}</p>
                                        <p class="text-[11px] text-slate-500">{{ user.role_label }}</p>
                                    </div>
                                    <Link
                                        :href="route('user.changePassword')"
                                        class="flex items-center gap-2 px-4 py-2 text-sm font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]"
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
                                class="inline-flex items-center justify-center rounded-lg p-2 text-white/90 hover:bg-[#138496] hover:text-white lg:hidden"
                                aria-label="Toggle Menu"
                            >
                                <X v-if="mobileMenuOpen" class="h-5 w-5" />
                                <Menu v-else class="h-5 w-5" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Header 2: Desktop Navigation (.bg-gray-dark #6b7278) -->
            <div class="hidden lg:block bg-[#6b7278] text-white border-b border-[#53585d]">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <nav class="flex items-center gap-1 py-1">
                        <Link
                            :href="route('home')"
                            :class="[
                                'inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium transition-colors',
                                menu === 'dashboard' ? 'bg-[#53585d] text-white shadow-inner' : 'text-white/90 hover:bg-[#53585d]/80 hover:text-white',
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
                                    menu === 'company' || menu === 'material' ? 'bg-[#53585d] text-white shadow-inner' : 'text-white/90 hover:bg-[#53585d]/80 hover:text-white',
                                ]"
                            >
                                <Database class="h-4 w-4" />
                                <span>Master</span>
                                <ChevronDown class="h-3.5 w-3.5 opacity-80" />
                            </button>
                            <div
                                v-if="openDropdown === 'master'"
                                class="absolute left-0 mt-1.5 w-60 rounded-xl border border-slate-200 bg-white py-1.5 text-[#495057] shadow-xl ring-1 ring-black/5 z-50"
                            >
                                <Link :href="route('company')" class="block px-4 py-2 text-sm font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]">
                                    Master Perusahaan / Supplier
                                </Link>
                                <Link :href="route('material')" class="block px-4 py-2 text-sm font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]">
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
                                    menu === 'weighing' ? 'bg-[#53585d] text-white shadow-inner' : 'text-white/90 hover:bg-[#53585d]/80 hover:text-white',
                                ]"
                            >
                                <ClipboardList class="h-4 w-4" />
                                <span>Transaksi</span>
                                <ChevronDown class="h-3.5 w-3.5 opacity-80" />
                            </button>
                            <div
                                v-if="openDropdown === 'weighing'"
                                class="absolute left-0 mt-1.5 w-56 rounded-xl border border-slate-200 bg-white py-1.5 text-[#495057] shadow-xl ring-1 ring-black/5 z-50"
                            >
                                <Link :href="route('weighing')" class="block px-4 py-2 text-sm font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]">
                                    Penimbangan Masuk
                                </Link>
                                <Link :href="route('weighing.2')" class="block px-4 py-2 text-sm font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]">
                                    Penimbangan Keluar
                                </Link>
                                <Link :href="route('weighing.create')" class="block px-4 py-2 text-sm font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]">
                                    Tambah Penimbangan Manual
                                </Link>
                                <Link :href="route('weighing.editList')" class="block px-4 py-2 text-sm font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]">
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
                                    menu === 'report' ? 'bg-[#53585d] text-white shadow-inner' : 'text-white/90 hover:bg-[#53585d]/80 hover:text-white',
                                ]"
                            >
                                <FileBarChart2 class="h-4 w-4" />
                                <span>Laporan</span>
                                <ChevronDown class="h-3.5 w-3.5 opacity-80" />
                            </button>
                            <div
                                v-if="openDropdown === 'report'"
                                class="absolute left-0 mt-1.5 w-72 rounded-xl border border-slate-200 bg-white py-1.5 text-[#495057] shadow-xl ring-1 ring-black/5 z-50"
                            >
                                <Link :href="route('report.daily')" class="block px-4 py-2 text-sm font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]">
                                    Laporan Harian
                                </Link>
                                <Link :href="route('report.weighing1')" class="block px-4 py-2 text-sm font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]">
                                    Laporan Truck Belum Timbang II
                                </Link>
                                <Link :href="route('report.percompany')" class="block px-4 py-2 text-sm font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]">
                                    Laporan Per Perusahaan
                                </Link>
                                <Link :href="route('report.permaterial')" class="block px-4 py-2 text-sm font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]">
                                    Laporan Per Material
                                </Link>
                                <Link :href="route('report.editTransaction')" class="block px-4 py-2 text-sm font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]">
                                    Laporan Koreksi Data
                                </Link>
                                <Link :href="route('report.historyEdit')" class="block px-4 py-2 text-sm font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]">
                                    Laporan History Koreksi
                                </Link>
                                <div class="my-1 border-t border-slate-100" />
                                <Link :href="route('report.truckScaleKiriko')" class="block px-4 py-2 text-sm font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]">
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
                                    menu === 'user' || menu === 'host' ? 'bg-[#53585d] text-white shadow-inner' : 'text-white/90 hover:bg-[#53585d]/80 hover:text-white',
                                ]"
                            >
                                <Settings class="h-4 w-4" />
                                <span>Manajemen</span>
                                <ChevronDown class="h-3.5 w-3.5 opacity-80" />
                            </button>
                            <div
                                v-if="openDropdown === 'user'"
                                class="absolute left-0 mt-1.5 w-56 rounded-xl border border-slate-200 bg-white py-1.5 text-[#495057] shadow-xl ring-1 ring-black/5 z-50"
                            >
                                <Link :href="route('user')" class="block px-4 py-2 text-sm font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]">
                                    Master User
                                </Link>
                                <Link :href="route('host')" class="block px-4 py-2 text-sm font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]">
                                    PLC Host Setting
                                </Link>
                                <Link :href="route('home.activity')" class="block px-4 py-2 text-sm font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]">
                                    Activity Log
                                </Link>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>

            <!-- Mobile Nav -->
            <div v-if="mobileMenuOpen" class="border-t border-[#53585d] bg-[#6b7278] px-4 py-3 space-y-1 lg:hidden">
                <Link :href="route('home')" class="block rounded-lg px-3 py-2 text-sm font-medium text-white hover:bg-[#53585d]">Home</Link>
                <template v-if="canAccessMasterAndReport">
                    <div class="pt-2 text-[11px] font-bold uppercase tracking-wider text-white/70 px-3">Master</div>
                    <Link :href="route('company')" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-[#53585d]">Master Perusahaan</Link>
                    <Link :href="route('material')" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-[#53585d]">Master Material</Link>
                </template>
                <div class="pt-2 text-[11px] font-bold uppercase tracking-wider text-white/70 px-3">Transaksi</div>
                <Link :href="route('weighing')" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-[#53585d]">Penimbangan Masuk</Link>
                <Link :href="route('weighing.2')" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-[#53585d]">Penimbangan Keluar</Link>
                <Link :href="route('weighing.create')" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-[#53585d]">Tambah Manual</Link>
                <Link :href="route('weighing.editList')" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-[#53585d]">Edit Penimbangan</Link>
                <template v-if="canAccessMasterAndReport">
                    <div class="pt-2 text-[11px] font-bold uppercase tracking-wider text-white/70 px-3">Laporan</div>
                    <Link :href="route('report.daily')" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-[#53585d]">Laporan Harian</Link>
                    <Link :href="route('report.weighing1')" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-[#53585d]">Belum Timbang II</Link>
                    <Link :href="route('report.percompany')" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-[#53585d]">Per Perusahaan</Link>
                    <Link :href="route('report.permaterial')" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-[#53585d]">Per Material</Link>
                    <Link :href="route('report.editTransaction')" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-[#53585d]">Koreksi Data</Link>
                    <Link :href="route('report.historyEdit')" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-[#53585d]">History Koreksi</Link>
                    <Link :href="route('report.truckScaleKiriko')" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-[#53585d]">Truck Scale - KIRIKO</Link>
                </template>
                <template v-if="isSuperadmin">
                    <div class="pt-2 text-[11px] font-bold uppercase tracking-wider text-white/70 px-3">Manajemen</div>
                    <Link :href="route('user')" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-[#53585d]">Master User</Link>
                    <Link :href="route('host')" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-[#53585d]">PLC Host Setting</Link>
                    <Link :href="route('home.activity')" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-[#53585d]">Activity Log</Link>
                </template>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 py-6">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <!-- Flash Messages -->
                <div v-if="flash.success" class="no-print mb-4 flex items-center gap-2.5 rounded-xl border border-[#5eba00]/30 bg-[#f0f9e8] px-4 py-3 text-sm font-medium text-[#3b7500]">
                    <CheckCircle2 class="h-5 w-5 shrink-0 text-[#5eba00]" />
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
                <div v-if="flash.info" class="no-print mb-4 flex items-center gap-2.5 rounded-xl border border-[#17a2b8]/30 bg-[#e8f6f8] px-4 py-3 text-sm font-medium text-[#0f6b7a]">
                    <Info class="h-5 w-5 shrink-0 text-[#17a2b8]" />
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
