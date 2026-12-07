<script setup>
import { ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PageHeader from '@/Components/Molecules/PageHeader.vue';
import InputLabel from '@/Components/Atoms/InputLabel.vue';
import { Download, FileSpreadsheet } from 'lucide-vue-next';

const props = defineProps({
    title: { type: String, required: true },
    defaultDate: { type: String, required: true },
});

const page = usePage();
const dateOutEnd = ref(props.defaultDate);

const downloadKiriko = () => {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = route('report.exportTruckScaleKiriko');
    form.target = '_blank';
    Object.entries({
        _token: page.props.csrf_token,
        date_out_end: dateOutEnd.value,
    }).forEach(([k, v]) => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = k;
        input.value = v || '';
        form.appendChild(input);
    });
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
};
</script>

<template>
    <AuthenticatedLayout title="Laporan Truck Scale - KIRIKO" menu="report">
        <PageHeader
            :title="title"
            description="Generate workbook Excel BC 2.7 / Outgoing Returnable Material Daily Record melalui stored procedure sp_rpt_pivot_truckscale"
            :breadcrumbs="[
                { label: 'Home', url: route('home') },
                { label: 'Truck Scale - KIRIKO', active: true },
            ]"
        />

        <div class="max-w-xl rounded-2xl border border-slate-200/80 border-t-[3px] border-t-[#17a2b8] bg-white p-6 shadow-sm">
            <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#f0f9e8] text-[#5eba00]">
                    <FileSpreadsheet class="h-5 w-5" />
                </div>
                <div>
                    <h2 class="text-sm font-bold text-[#495057]">Export Laporan Harian KIRIKO</h2>
                    <p class="text-xs text-slate-500">Pilih tanggal periode laporan yang ingin diunduh.</p>
                </div>
            </div>

            <form @submit.prevent="downloadKiriko" class="mt-5 flex flex-wrap items-end gap-4">
                <div class="flex-1 min-w-[200px]">
                    <InputLabel for-id="date_out_end" value="Periode Tanggal" required />
                    <input
                        id="date_out_end"
                        type="date"
                        v-model="dateOutEnd"
                        required
                        class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-[#17a2b8] focus:outline-none focus:ring-2 focus:ring-[#17a2b8]/20"
                    />
                </div>
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-[#5eba00] px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#4b9400]"
                >
                    <Download class="h-4 w-4" />
                    <span>Download Excel</span>
                </button>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
