<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import axios from 'axios';
import { Server, Cpu, RefreshCw } from 'lucide-vue-next';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PageHeader from '@/Components/Molecules/PageHeader.vue';
import FormCard from '@/Components/Organisms/FormCard.vue';
import InputLabel from '@/Components/Atoms/InputLabel.vue';
import TextInput from '@/Components/Atoms/TextInput.vue';
import InputError from '@/Components/Atoms/InputError.vue';
import BadgeChip from '@/Components/Atoms/BadgeChip.vue';

const props = defineProps({
    host: {
        type: Object,
        required: true,
    },
    hostLine: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    host_name: props.host.host_name || '',
    host_ip: props.host.host_ip || '',
    host_port_plc: props.host.host_port_plc || 9600,
    host_line: props.hostLine.host_line || '',
    read_start_addr: props.hostLine.read_start_addr || '',
    read_realtime_addr: props.hostLine.read_realtime_addr || '',
    write_flag_addr: props.hostLine.write_flag_addr || '',
    write_flag: props.hostLine.write_flag || '',
});

const nodeMessage = ref('');
const checkingNode = ref(false);

const triggerNodeAction = async (action) => {
    checkingNode.value = true;
    nodeMessage.value = '';
    try {
        const res = await axios.post(route('host.serviceAction'), { action });
        if (res.data?.status === 'success') {
            nodeMessage.value = `Respon PLC Service (${action}): ${JSON.stringify(res.data.data)}`;
        } else {
            nodeMessage.value = `PLC Service tidak merespon (${res.data?.data?.error || 'offline'})`;
        }
    } catch (e) {
        nodeMessage.value = 'Gagal menghubungi PLC Service.';
    } finally {
        checkingNode.value = false;
    }
};

const submit = () => {
    form.post(route('host.store'));
};
</script>

<template>
    <AuthenticatedLayout title="PLC Host Setting" menu="host">
        <PageHeader
            title="PLC Host Setting"
            description="Konfigurasi IP PLC Omron FINS UDP dan alamat DM memori yang dibaca oleh truck_scale_reader"
            :breadcrumbs="[
                { label: 'Home', url: route('home') },
                { label: 'PLC Host Setting', active: true },
            ]"
        >
            <template #actions>
                <button
                    type="button"
                    :disabled="checkingNode"
                    @click="triggerNodeAction('status')"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50"
                >
                    <RefreshCw class="h-3.5 w-3.5" :class="{ 'animate-spin': checkingNode }" />
                    <span>Cek Status Service</span>
                </button>
            </template>
        </PageHeader>

        <div v-if="nodeMessage" class="mb-4 rounded-xl border border-[#17a2b8]/30 bg-[#e8f6f8] px-4 py-3 text-xs font-medium text-[#0f6b7a]">
            {{ nodeMessage }}
        </div>

        <FormCard
            title="Pengaturan Host & Read Point PLC"
            :back-url="route('home')"
            :processing="form.processing"
            @submit="submit"
        >
            <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
                <!-- Host Section -->
                <div class="space-y-4">
                    <div class="flex items-center gap-2 border-b border-slate-100 pb-2">
                        <Server class="h-4 w-4 text-[#467fcf]" />
                        <h3 class="text-sm font-bold text-slate-800">Host PLC</h3>
                        <BadgeChip variant="slate">hosts #{{ host.id }}</BadgeChip>
                    </div>

                    <div>
                        <InputLabel for-id="host_name" value="Host Name" required />
                        <TextInput id="host_name" v-model="form.host_name" :invalid="Boolean(form.errors.host_name)" required />
                        <InputError :message="form.errors.host_name" />
                    </div>

                    <div>
                        <InputLabel for-id="host_ip" value="Host IP" required />
                        <TextInput id="host_ip" v-model="form.host_ip" :invalid="Boolean(form.errors.host_ip)" required />
                        <InputError :message="form.errors.host_ip" />
                    </div>

                    <div>
                        <InputLabel for-id="host_port_plc" value="Host PORT" required />
                        <TextInput id="host_port_plc" type="number" v-model="form.host_port_plc" :invalid="Boolean(form.errors.host_port_plc)" required />
                        <InputError :message="form.errors.host_port_plc" />
                    </div>
                </div>

                <!-- HostLine Section -->
                <div class="space-y-4">
                    <div class="flex items-center gap-2 border-b border-slate-100 pb-2">
                        <Cpu class="h-4 w-4 text-[#17a2b8]" />
                        <h3 class="text-sm font-bold text-slate-800">Line & Alamat DM</h3>
                        <BadgeChip variant="slate">hostlines #{{ hostLine.id }}</BadgeChip>
                    </div>

                    <div>
                        <InputLabel for-id="host_line" value="Line Name" required />
                        <TextInput id="host_line" v-model="form.host_line" :invalid="Boolean(form.errors.host_line)" required />
                        <InputError :message="form.errors.host_line" />
                    </div>

                    <div>
                        <InputLabel for-id="read_start_addr" value="Read Start Address" required />
                        <TextInput id="read_start_addr" v-model="form.read_start_addr" :invalid="Boolean(form.errors.read_start_addr)" required />
                        <InputError :message="form.errors.read_start_addr" />
                    </div>

                    <div>
                        <InputLabel for-id="read_realtime_addr" value="Realtime Address" required />
                        <TextInput id="read_realtime_addr" v-model="form.read_realtime_addr" :invalid="Boolean(form.errors.read_realtime_addr)" required />
                        <InputError :message="form.errors.read_realtime_addr" />
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <InputLabel for-id="write_flag_addr" value="Write Flag Address" required />
                            <TextInput id="write_flag_addr" v-model="form.write_flag_addr" :invalid="Boolean(form.errors.write_flag_addr)" required />
                            <InputError :message="form.errors.write_flag_addr" />
                        </div>

                        <div>
                            <InputLabel for-id="write_flag" value="Write Flag" required />
                            <TextInput id="write_flag" v-model="form.write_flag" :invalid="Boolean(form.errors.write_flag)" required />
                            <InputError :message="form.errors.write_flag" />
                        </div>
                    </div>
                </div>
            </div>
        </FormCard>
    </AuthenticatedLayout>
</template>
