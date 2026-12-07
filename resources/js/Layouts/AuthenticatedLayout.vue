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
import UserAvatar from '@/Components/Atoms/UserAvatar.vue';
import AlertBanner from '@/Components/Molecules/AlertBanner.vue';

defineProps({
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
    <div class="min-h-screen flex flex-col bg-surface-page text-ink">
        <Head :title="title" />

        <!-- Single-Row Top Navbar (Molten Layout + Tokenized Cyan Brand) -->
        <header class="no-print sticky top-0 z-30 bg-brand text-white border-b border-brand-hover shadow-xs">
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
                                    class="absolute left-0 mt-2 w-60 rounded-md border border-line bg-surface-card py-1 text-ink shadow-lg ring-1 ring-black/5 z-50"
                                >
                                    <Link
                                        :href="route('company')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-surface-page hover:text-brand"
                                    >
                                        <Building2 class="h-4 w-4 text-primary" />
                                        <span>Master Perusahaan</span>
                                    </Link>
                                    <div class="my-1 border-t border-line/60" />
                                    <Link
                                        :href="route('material')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-surface-page hover:text-brand"
                                    >
                                        <Package class="h-4 w-4 text-brand" />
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
                                    class="absolute left-0 mt-2 w-60 rounded-md border border-line bg-surface-card py-1 text-ink shadow-lg ring-1 ring-black/5 z-50"
                                >
                                    <Link
                                        :href="route('weighing')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-surface-page hover:text-brand"
                                    >
                                        <Scale class="h-4 w-4 text-success" />
                                        <span>Penimbangan Masuk</span>
                                    </Link>
                                    <div class="my-1 border-t border-line/60" />
                                    <Link
                                        :href="route('weighing.2')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-surface-page hover:text-brand"
                                    >
                                        <Truck class="h-4 w-4 text-primary" />
                                        <span>Penimbangan Keluar</span>
                                    </Link>
                                    <div class="my-1 border-t border-line/60" />
                                    <Link
                                        :href="route('weighing.create')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-surface-page hover:text-brand"
                                    >
                                        <PlusCircle class="h-4 w-4 text-brand" />
                                        <span>Tambah Penimbangan Manual</span>
                                    </Link>
                                    <div class="my-1 border-t border-line/60" />
                                    <Link
                                        :href="route('weighing.editList')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-surface-page hover:text-brand"
                                    >
                                        <PenSquare class="h-4 w-4 text-warning" />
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
                                    class="absolute left-0 mt-2 w-72 rounded-md border border-line bg-surface-card py-1 text-ink shadow-lg ring-1 ring-black/5 z-50"
                                >
                                    <Link
                                        :href="route('report.daily')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-surface-page hover:text-brand"
                                    >
                                        <FileText class="h-4 w-4 text-primary" />
                                        <span>Laporan Harian</span>
                                    </Link>
                                    <div class="my-1 border-t border-line/60" />
                                    <Link
                                        :href="route('report.weighing1')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-surface-page hover:text-brand"
                                    >
                                        <Clock class="h-4 w-4 text-warning" />
                                        <span>Laporan Truck Belum Timbang II</span>
                                    </Link>
                                    <div class="my-1 border-t border-line/60" />
                                    <Link
                                        :href="route('report.percompany')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-surface-page hover:text-brand"
                                    >
                                        <Building2 class="h-4 w-4 text-brand" />
                                        <span>Laporan Per Perusahaan</span>
                                    </Link>
                                    <div class="my-1 border-t border-line/60" />
                                    <Link
                                        :href="route('report.permaterial')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-surface-page hover:text-brand"
                                    >
                                        <Package class="h-4 w-4 text-brand" />
                                        <span>Laporan Per Material</span>
                                    </Link>
                                    <div class="my-1 border-t border-line/60" />
                                    <Link
                                        :href="route('report.editTransaction')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-surface-page hover:text-brand"
                                    >
                                        <PenSquare class="h-4 w-4 text-warning" />
                                        <span>Laporan Koreksi Data</span>
                                    </Link>
                                    <div class="my-1 border-t border-line/60" />
                                    <Link
                                        :href="route('report.historyEdit')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-surface-page hover:text-brand"
                                    >
                                        <History class="h-4 w-4 text-neutral" />
                                        <span>Laporan History Koreksi</span>
                                    </Link>
                                    <div class="my-1 border-t border-line/60" />
                                    <Link
                                        :href="route('report.truckScaleKiriko')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-surface-page hover:text-brand"
                                    >
                                        <FileSpreadsheet class="h-4 w-4 text-success" />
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
                                    class="absolute left-0 mt-2 w-56 rounded-md border border-line bg-surface-card py-1 text-ink shadow-lg ring-1 ring-black/5 z-50"
                                >
                                    <Link
                                        :href="route('user')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-surface-page hover:text-brand"
                                    >
                                        <Users class="h-4 w-4 text-primary" />
                                        <span>Master User</span>
                                    </Link>
                                    <div class="my-1 border-t border-line/60" />
                                    <Link
                                        :href="route('host')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-surface-page hover:text-brand"
                                    >
                                        <Server class="h-4 w-4 text-success" />
                                        <span>PLC Host Setting</span>
                                    </Link>
                                    <div class="my-1 border-t border-line/60" />
                                    <Link
                                        :href="route('home.activity')"
                                        @click="closeAll"
                                        class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-surface-page hover:text-brand"
                                    >
                                        <Activity class="h-4 w-4 text-warning" />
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
                                <UserAvatar :name="user.name || user.email" size="md" variant="nav" />
                            </button>
                            <div
                                v-if="openDropdown === 'profile'"
                                class="absolute right-0 mt-2 w-52 rounded-md border border-line bg-surface-card py-1 text-ink shadow-lg ring-1 ring-black/5 z-50"
                            >
                                <div class="px-3.5 pt-2 pb-0.5 text-[11px] font-bold uppercase tracking-wider text-ink-subtle">
                                    Akun Login
                                </div>
                                <div class="px-3.5 pb-2">
                                    <p class="text-[13px] font-bold text-ink-strong">{{ user.name || user.email }}</p>
                                    <p class="text-[11px] text-ink-muted">{{ user.role_label }}</p>
                                </div>
                                <div class="my-1 border-t border-line/60" />
                                <Link
                                    :href="route('user.changePassword')"
                                    @click="closeAll"
                                    class="flex items-center gap-2 px-3.5 py-2 text-[13.5px] font-medium hover:bg-surface-page hover:text-brand"
                                >
                                    <KeyRound class="h-4 w-4 text-brand" />
                                    <span>Ubah Password</span>
                                </Link>
                                <div class="my-1 border-t border-line/60" />
                                <button
                                    type="button"
                                    @click="logout"
                                    class="flex w-full items-center gap-2 px-3.5 py-2 text-left text-[13.5px] font-bold text-danger hover:bg-danger-soft"
                                >
                                    <LogOut class="h-4 w-4" />
                                    <span>Logout</span>
                                </button>
                            </div>
                        </div>

                        <button
                            type="button"
                            @click="mobileMenuOpen = !mobileMenuOpen"
                            class="inline-flex items-center justify-center rounded-md p-2 text-white/90 hover:bg-brand-hover hover:text-white lg:hidden"
                            aria-label="Toggle Menu"
                        >
                            <X v-if="mobileMenuOpen" class="h-5 w-5" />
                            <Menu v-else class="h-5 w-5" />
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Nav -->
            <div v-if="mobileMenuOpen" class="border-t border-brand-hover bg-brand-hover px-4 py-3 space-y-1 lg:hidden">
                <Link :href="route('home')" @click="mobileMenuOpen = false" class="block rounded px-3 py-2 text-sm font-medium text-white hover:bg-white/10">Home</Link>
                <template v-if="canAccessMasterAndReport">
                    <div class="pt-2 text-[11px] font-bold uppercase tracking-wider text-white/75 px-3">Master</div>
                    <Link :href="route('company')" @click="mobileMenuOpen = false" class="block rounded px-3 py-2 text-sm text-white/90 hover:bg-white/10">Master Perusahaan</Link>
                    <Link :href="route('material')" @click="mobileMenuOpen = false" class="block rounded px-3 py-2 text-sm text-white/90 hover:bg-white/10">Master Material</Link>
                </template>
                <div class="pt-2 text-[11px] font-bold uppercase tracking-wider text-white/75 px-3">Transaksi</div>
                <Link :href="route('weighing')" @click="mobileMenuOpen = false" class="block rounded px-3 py-2 text-sm text-white/90 hover:bg-white/10">Penimbangan Masuk</Link>
                <Link :href="route('weighing.2')" @click="mobileMenuOpen = false" class="block rounded px-3 py-2 text-sm text-white/90 hover:bg-white/10">Penimbangan Keluar</Link>
                <Link :href="route('weighing.create')" @click="mobileMenuOpen = false" class="block rounded px-3 py-2 text-sm text-white/90 hover:bg-white/10">Tambah Manual</Link>
                <Link :href="route('weighing.editList')" @click="mobileMenuOpen = false" class="block rounded px-3 py-2 text-sm text-white/90 hover:bg-white/10">Edit Penimbangan</Link>
                <template v-if="canAccessMasterAndReport">
                    <div class="pt-2 text-[11px] font-bold uppercase tracking-wider text-white/75 px-3">Laporan</div>
                    <Link :href="route('report.daily')" @click="mobileMenuOpen = false" class="block rounded px-3 py-2 text-sm text-white/90 hover:bg-white/10">Laporan Harian</Link>
                    <Link :href="route('report.weighing1')" @click="mobileMenuOpen = false" class="block rounded px-3 py-2 text-sm text-white/90 hover:bg-white/10">Belum Timbang II</Link>
                    <Link :href="route('report.percompany')" @click="mobileMenuOpen = false" class="block rounded px-3 py-2 text-sm text-white/90 hover:bg-white/10">Per Perusahaan</Link>
                    <Link :href="route('report.permaterial')" @click="mobileMenuOpen = false" class="block rounded px-3 py-2 text-sm text-white/90 hover:bg-white/10">Per Material</Link>
                    <Link :href="route('report.editTransaction')" @click="mobileMenuOpen = false" class="block rounded px-3 py-2 text-sm text-white/90 hover:bg-white/10">Koreksi Data</Link>
                    <Link :href="route('report.historyEdit')" @click="mobileMenuOpen = false" class="block rounded px-3 py-2 text-sm text-white/90 hover:bg-white/10">History Koreksi</Link>
                    <Link :href="route('report.truckScaleKiriko')" @click="mobileMenuOpen = false" class="block rounded px-3 py-2 text-sm text-white/90 hover:bg-white/10">Truck Scale - KIRIKO</Link>
                </template>
                <template v-if="isSuperadmin">
                    <div class="pt-2 text-[11px] font-bold uppercase tracking-wider text-white/75 px-3">Manajemen</div>
                    <Link :href="route('user')" @click="mobileMenuOpen = false" class="block rounded px-3 py-2 text-sm text-white/90 hover:bg-white/10">Master User</Link>
                    <Link :href="route('host')" @click="mobileMenuOpen = false" class="block rounded px-3 py-2 text-sm text-white/90 hover:bg-white/10">PLC Host Setting</Link>
                    <Link :href="route('home.activity')" @click="mobileMenuOpen = false" class="block rounded px-3 py-2 text-sm text-white/90 hover:bg-white/10">Activity Log</Link>
                </template>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 py-5">
            <div class="cmwi-container">
                <!-- Flash Messages -->
                <AlertBanner v-if="flash.success" variant="success" :html="flash.success" class="mb-4" />
                <AlertBanner v-if="flash.error" variant="danger" :html="flash.error" class="mb-4" />
                <AlertBanner v-if="flash.warning" variant="warning" :html="flash.warning" class="mb-4" />
                <AlertBanner v-if="flash.info" variant="info" :html="flash.info" class="mb-4" />

                <slot />
            </div>
        </main>

        <!-- Footer -->
        <footer class="no-print mt-auto border-t border-line bg-surface-card py-3.5 text-xs text-ink-muted">
            <div class="cmwi-container flex flex-wrap items-center justify-between gap-2">
                <span>Copyright &copy; {{ new Date().getFullYear() }} PT. Central Motor Wheel Indonesia</span>
                <span>Truck Scale Weighing System</span>
            </div>
        </footer>
    </div>
</template>
