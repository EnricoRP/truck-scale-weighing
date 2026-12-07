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
    Building2,
    Package,
    Truck,
    PlusCircle,
    PenSquare,
    FileText,
    Clock,
    History,
    FileSpreadsheet,
    Users,
    Server,
    Activity,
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

        <!-- Single-Row Top Navbar (Molten Layout + Legacy Cyan Theme) -->
        <header class="no-print sticky top-0 z-30 bg-[#17a2b8] text-white border-b border-[#138496] shadow-sm">
            <div class="cmwi-container">
                <div class="flex h-14 items-center justify-between gap-4">
                    <!-- Left: Brand + Inline Desktop Nav -->
                    <div class="flex items-center gap-5">
                        <Link :href="userLevel === 3 ? route('weighing') : route('home')" class="flex items-center gap-2.5 shrink-0">
                            <img src="/image/icon_white.png" alt="PT. CMWI" class="h-7 w-auto object-contain" />
                            <span class="text-sm font-extrabold tracking-tight text-white whitespace-nowrap">
                                CMWI - TRUCK SCALE
                            </span>
                        </Link>

                        <nav class="hidden lg:flex items-center gap-1">
                            <Link
                                :href="route('home')"
                                :class="[
                                    'inline-flex items-center gap-1.5 rounded-md px-3 py-1.5 text-[13.5px] font-medium transition-colors whitespace-nowrap',
                                    menu === 'dashboard'
                                        ? 'bg-white/20 text-white font-semibold'
                                        : 'text-white/90 hover:bg-white/10 hover:text-white',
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
                                        'inline-flex items-center gap-1.5 rounded-md px-3 py-1.5 text-[13.5px] font-medium transition-colors whitespace-nowrap',
                                        menu === 'company' || menu === 'material'
                                            ? 'bg-white/20 text-white font-semibold'
                                            : 'text-white/90 hover:bg-white/10 hover:text-white',
                                    ]"
                                >
                                    <Database class="h-4 w-4" />
                                    <span>Master</span>
                                    <ChevronDown class="h-3 w-3 opacity-80" />
                                </button>
                                <div
                                    v-if="openDropdown === 'master'"
                                    class="absolute left-0 mt-2 w-60 rounded-md border border-slate-200 bg-white py-1 text-[#495057] shadow-lg ring-1 ring-black/5 z-50"
                                >
                                    <Link
                                        :href="route('company')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]"
                                    >
                                        <Building2 class="h-4 w-4 text-[#467fcf]" />
                                        <span>Master Perusahaan</span>
                                    </Link>
                                    <div class="my-1 border-t border-slate-100" />
                                    <Link
                                        :href="route('material')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]"
                                    >
                                        <Package class="h-4 w-4 text-[#17a2b8]" />
                                        <span>Master Material</span>
                                    </Link>
                                </div>
                            </div>

                            <!-- Transaksi (Semua Level) -->
                            <div class="relative">
                                <button
                                    type="button"
                                    @click="toggleDropdown('weighing', $event)"
                                    :class="[
                                        'inline-flex items-center gap-1.5 rounded-md px-3 py-1.5 text-[13.5px] font-medium transition-colors whitespace-nowrap',
                                        menu === 'weighing'
                                            ? 'bg-white/20 text-white font-semibold'
                                            : 'text-white/90 hover:bg-white/10 hover:text-white',
                                    ]"
                                >
                                    <ClipboardList class="h-4 w-4" />
                                    <span>Transaksi</span>
                                    <ChevronDown class="h-3 w-3 opacity-80" />
                                </button>
                                <div
                                    v-if="openDropdown === 'weighing'"
                                    class="absolute left-0 mt-2 w-60 rounded-md border border-slate-200 bg-white py-1 text-[#495057] shadow-lg ring-1 ring-black/5 z-50"
                                >
                                    <Link
                                        :href="route('weighing')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]"
                                    >
                                        <Scale class="h-4 w-4 text-[#5eba00]" />
                                        <span>Penimbangan Masuk</span>
                                    </Link>
                                    <div class="my-1 border-t border-slate-100" />
                                    <Link
                                        :href="route('weighing.2')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]"
                                    >
                                        <Truck class="h-4 w-4 text-[#467fcf]" />
                                        <span>Penimbangan Keluar</span>
                                    </Link>
                                    <div class="my-1 border-t border-slate-100" />
                                    <Link
                                        :href="route('weighing.create')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]"
                                    >
                                        <PlusCircle class="h-4 w-4 text-[#17a2b8]" />
                                        <span>Tambah Penimbangan Manual</span>
                                    </Link>
                                    <div class="my-1 border-t border-slate-100" />
                                    <Link
                                        :href="route('weighing.editList')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]"
                                    >
                                        <PenSquare class="h-4 w-4 text-amber-500" />
                                        <span>Edit Penimbangan</span>
                                    </Link>
                                </div>
                            </div>

                            <!-- Laporan (Superadmin & Admin) -->
                            <div v-if="canAccessMasterAndReport" class="relative">
                                <button
                                    type="button"
                                    @click="toggleDropdown('report', $event)"
                                    :class="[
                                        'inline-flex items-center gap-1.5 rounded-md px-3 py-1.5 text-[13.5px] font-medium transition-colors whitespace-nowrap',
                                        menu === 'report'
                                            ? 'bg-white/20 text-white font-semibold'
                                            : 'text-white/90 hover:bg-white/10 hover:text-white',
                                    ]"
                                >
                                    <FileBarChart2 class="h-4 w-4" />
                                    <span>Laporan</span>
                                    <ChevronDown class="h-3 w-3 opacity-80" />
                                </button>
                                <div
                                    v-if="openDropdown === 'report'"
                                    class="absolute left-0 mt-2 w-72 rounded-md border border-slate-200 bg-white py-1 text-[#495057] shadow-lg ring-1 ring-black/5 z-50"
                                >
                                    <Link
                                        :href="route('report.daily')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]"
                                    >
                                        <FileText class="h-4 w-4 text-[#467fcf]" />
                                        <span>Laporan Harian</span>
                                    </Link>
                                    <div class="my-1 border-t border-slate-100" />
                                    <Link
                                        :href="route('report.weighing1')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]"
                                    >
                                        <Clock class="h-4 w-4 text-amber-500" />
                                        <span>Laporan Truck Belum Timbang II</span>
                                    </Link>
                                    <div class="my-1 border-t border-slate-100" />
                                    <Link
                                        :href="route('report.percompany')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]"
                                    >
                                        <Building2 class="h-4 w-4 text-[#17a2b8]" />
                                        <span>Laporan Per Perusahaan</span>
                                    </Link>
                                    <div class="my-1 border-t border-slate-100" />
                                    <Link
                                        :href="route('report.permaterial')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]"
                                    >
                                        <Package class="h-4 w-4 text-[#17a2b8]" />
                                        <span>Laporan Per Material</span>
                                    </Link>
                                    <div class="my-1 border-t border-slate-100" />
                                    <Link
                                        :href="route('report.editTransaction')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]"
                                    >
                                        <PenSquare class="h-4 w-4 text-amber-500" />
                                        <span>Laporan Koreksi Data</span>
                                    </Link>
                                    <div class="my-1 border-t border-slate-100" />
                                    <Link
                                        :href="route('report.historyEdit')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]"
                                    >
                                        <History class="h-4 w-4 text-[#6b7278]" />
                                        <span>Laporan History Koreksi</span>
                                    </Link>
                                    <div class="my-1 border-t border-slate-100" />
                                    <Link
                                        :href="route('report.truckScaleKiriko')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]"
                                    >
                                        <FileSpreadsheet class="h-4 w-4 text-[#5eba00]" />
                                        <span>Laporan Truck Scale - KIRIKO</span>
                                    </Link>
                                </div>
                            </div>

                            <!-- Manajemen User & Sistem (Superadmin Only) -->
                            <div v-if="isSuperadmin" class="relative">
                                <button
                                    type="button"
                                    @click="toggleDropdown('user', $event)"
                                    :class="[
                                        'inline-flex items-center gap-1.5 rounded-md px-3 py-1.5 text-[13.5px] font-medium transition-colors whitespace-nowrap',
                                        menu === 'user' || menu === 'host'
                                            ? 'bg-white/20 text-white font-semibold'
                                            : 'text-white/90 hover:bg-white/10 hover:text-white',
                                    ]"
                                >
                                    <Settings class="h-4 w-4" />
                                    <span>Manajemen</span>
                                    <ChevronDown class="h-3 w-3 opacity-80" />
                                </button>
                                <div
                                    v-if="openDropdown === 'user'"
                                    class="absolute left-0 mt-2 w-56 rounded-md border border-slate-200 bg-white py-1 text-[#495057] shadow-lg ring-1 ring-black/5 z-50"
                                >
                                    <Link
                                        :href="route('user')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]"
                                    >
                                        <Users class="h-4 w-4 text-[#467fcf]" />
                                        <span>Master User</span>
                                    </Link>
                                    <div class="my-1 border-t border-slate-100" />
                                    <Link
                                        :href="route('host')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]"
                                    >
                                        <Server class="h-4 w-4 text-[#5eba00]" />
                                        <span>PLC Host Setting</span>
                                    </Link>
                                    <div class="my-1 border-t border-slate-100" />
                                    <Link
                                        :href="route('home.activity')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]"
                                    >
                                        <Activity class="h-4 w-4 text-amber-500" />
                                        <span>Activity Log</span>
                                    </Link>
                                </div>
                            </div>
                        </nav>
                    </div>

                    <!-- Right: Actions + User Avatar Menu + Mobile Toggle -->
                    <div class="flex items-center gap-3">
                        <slot name="navbar-actions" />

                        <div v-if="user" class="relative">
                            <button
                                type="button"
                                @click="toggleDropdown('profile', $event)"
                                :title="user.name || user.email || 'User'"
                                class="flex items-center justify-center rounded-full p-1 transition-transform hover:scale-110 focus:outline-none"
                            >
                                <span
                                    class="flex h-8 w-8 items-center justify-center rounded-full text-xs font-bold text-white"
                                    style="background: rgba(255, 255, 255, 0.2); border: 1.5px solid rgba(255, 255, 255, 0.55); letter-spacing: 0.5px;"
                                >
                                    {{ userInitials }}
                                </span>
                            </button>
                            <div
                                v-if="openDropdown === 'profile'"
                                class="absolute right-0 mt-2 w-52 rounded-md border border-slate-200 bg-white py-1 text-[#495057] shadow-lg ring-1 ring-black/5 z-50"
                            >
                                <div class="px-3.5 pt-2 pb-0.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                    Akun Login
                                </div>
                                <div class="px-3.5 pb-2">
                                    <p class="text-[13px] font-bold text-slate-800">{{ user.name || user.email }}</p>
                                    <p class="text-[11px] text-slate-500">{{ user.role_label }}</p>
                                </div>
                                <div class="my-1 border-t border-slate-100" />
                                <Link
                                    :href="route('user.changePassword')"
                                    @click="closeAll"
                                    class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-[#f5f7fb] hover:text-[#17a2b8]"
                                >
                                    <KeyRound class="h-4 w-4 text-[#17a2b8]" />
                                    <span>Ubah Password</span>
                                </Link>
                                <div class="my-1 border-t border-slate-100" />
                                <button
                                    type="button"
                                    @click="logout"
                                    class="flex w-full items-center gap-2 px-3.5 py-2 text-left text-[13.5px] font-bold text-rose-600 hover:bg-rose-50"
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

            <!-- Mobile Nav -->
            <div v-if="mobileMenuOpen" class="border-t border-[#138496] bg-[#138496] px-4 py-3 space-y-1 lg:hidden">
                <Link :href="route('home')" @click="mobileMenuOpen = false" class="block rounded-lg px-3 py-2 text-sm font-medium text-white hover:bg-white/10">Home</Link>
                <template v-if="canAccessMasterAndReport">
                    <div class="pt-2 text-[11px] font-bold uppercase tracking-wider text-white/75 px-3">Master</div>
                    <Link :href="route('company')" @click="mobileMenuOpen = false" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-white/10">Master Perusahaan</Link>
                    <Link :href="route('material')" @click="mobileMenuOpen = false" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-white/10">Master Material</Link>
                </template>
                <div class="pt-2 text-[11px] font-bold uppercase tracking-wider text-white/75 px-3">Transaksi</div>
                <Link :href="route('weighing')" @click="mobileMenuOpen = false" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-white/10">Penimbangan Masuk</Link>
                <Link :href="route('weighing.2')" @click="mobileMenuOpen = false" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-white/10">Penimbangan Keluar</Link>
                <Link :href="route('weighing.create')" @click="mobileMenuOpen = false" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-white/10">Tambah Manual</Link>
                <Link :href="route('weighing.editList')" @click="mobileMenuOpen = false" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-white/10">Edit Penimbangan</Link>
                <template v-if="canAccessMasterAndReport">
                    <div class="pt-2 text-[11px] font-bold uppercase tracking-wider text-white/75 px-3">Laporan</div>
                    <Link :href="route('report.daily')" @click="mobileMenuOpen = false" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-white/10">Laporan Harian</Link>
                    <Link :href="route('report.weighing1')" @click="mobileMenuOpen = false" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-white/10">Belum Timbang II</Link>
                    <Link :href="route('report.percompany')" @click="mobileMenuOpen = false" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-white/10">Per Perusahaan</Link>
                    <Link :href="route('report.permaterial')" @click="mobileMenuOpen = false" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-white/10">Per Material</Link>
                    <Link :href="route('report.editTransaction')" @click="mobileMenuOpen = false" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-white/10">Koreksi Data</Link>
                    <Link :href="route('report.historyEdit')" @click="mobileMenuOpen = false" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-white/10">History Koreksi</Link>
                    <Link :href="route('report.truckScaleKiriko')" @click="mobileMenuOpen = false" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-white/10">Truck Scale - KIRIKO</Link>
                </template>
                <template v-if="isSuperadmin">
                    <div class="pt-2 text-[11px] font-bold uppercase tracking-wider text-white/75 px-3">Manajemen</div>
                    <Link :href="route('user')" @click="mobileMenuOpen = false" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-white/10">Master User</Link>
                    <Link :href="route('host')" @click="mobileMenuOpen = false" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-white/10">PLC Host Setting</Link>
                    <Link :href="route('home.activity')" @click="mobileMenuOpen = false" class="block rounded-lg px-3 py-2 text-sm text-white/90 hover:bg-white/10">Activity Log</Link>
                </template>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 py-5">
            <div class="cmwi-container">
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
        <footer class="no-print mt-auto border-t border-slate-200 bg-white py-3.5 text-xs text-slate-500">
            <div class="cmwi-container flex flex-wrap items-center justify-between gap-2">
                <span>Copyright &copy; {{ new Date().getFullYear() }} PT. Central Motor Wheel Indonesia</span>
                <span>Truck Scale Weighing System</span>
            </div>
        </footer>
    </div>
</template>
