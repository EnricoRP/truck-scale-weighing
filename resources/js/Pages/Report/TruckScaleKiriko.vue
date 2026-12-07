<script setup>
import { ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import AppButton from '@/Components/Atoms/AppButton.vue';
import InputLabel from '@/Components/Atoms/InputLabel.vue';
import TextInput from '@/Components/Atoms/TextInput.vue';
import BaseCard from '@/Components/Molecules/BaseCard.vue';
import PageHeader from '@/Components/Molecules/PageHeader.vue';
import { Download } from 'lucide-vue-next';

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

        <div class="max-w-xl">
            <BaseCard title="Export Laporan Harian KIRIKO" subtitle="Pilih tanggal periode laporan yang ingin diunduh">
                <form @submit.prevent="downloadKiriko" class="flex flex-wrap items-end gap-4">
                    <div class="flex-1 min-w-[200px]">
                        <InputLabel for-id="date_out_end" value="Periode Tanggal" required />
                        <TextInput id="date_out_end" type="date" v-model="dateOutEnd" required />
                    </div>
                    <AppButton type="submit" variant="success" size="md">
                        <Download class="h-4 w-4" />
                        <span>Download Excel</span>
                    </AppButton>
                </form>
            </BaseCard>
        </div>
    </AuthenticatedLayout>
</template>
