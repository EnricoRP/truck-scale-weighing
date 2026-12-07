import { ref, computed, onMounted, onUnmounted } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useLegacyScalePolling } from './useLegacyScalePolling';

/**
 * Composable komunikasi timbangan Truck Scale ke service Node.js `truck_scale_reader`.
 * Utama: WebSocket (port 1337, payload { type: 'message', data: { time, text, statusPLC } }).
 * Fallback: Polling HTTP POST /weighing/get-weight saat WebSocket terputus.
 */
export function useTruckScaleStream(options = {}) {
    const { autoConnect = true } = options;
    const page = usePage();

    const wsConfig = computed(() => page.props.ws_config || {});
    const numericWeight = ref(0);
    const weightUnit = ref('Kg');
    const isStable = ref(false);
    const wsConnected = ref(false);
    const wsStatus = ref('Menghubungkan...');
    const plcStatusRaw = ref('-');
    const activeMode = ref('WEBSOCKET'); // 'WEBSOCKET' | 'POLLING'

    let socket = null;
    let reconnectTimer = null;
    let reconnectCountdown = 5;
    let isDisposed = false;

    const formattedWeight = computed(() => {
        return new Intl.NumberFormat('id-ID', {
            minimumFractionDigits: 1,
            maximumFractionDigits: 1,
        }).format(numericWeight.value || 0);
    });

    const plcStatusLabel = computed(() => {
        const val = plcStatusRaw.value;
        if (['ERR', 'ERRLC', 'ERRPLC', 'ERRSVR'].includes(val)) return 'ERROR';
        if (val === 'DC') return 'Disconnected';
        if (val === 'GOOD' || val === 'ST') return 'GOOD';
        return '-';
    });

    const plcStatusTone = computed(() => {
        const val = plcStatusRaw.value;
        if (['ERR', 'ERRLC', 'ERRPLC', 'ERRSVR'].includes(val)) return 'error';
        if (val === 'DC') return 'warn';
        if (val === 'GOOD' || val === 'ST') return 'good';
        return 'neutral';
    });

    const parseRawValuePLC = (val, source = 'WEBSOCKET') => {
        if (!val && val !== 0) {
            numericWeight.value = 0;
            isStable.value = false;
            if (source === 'POLLING') plcStatusRaw.value = '-';
            return;
        }

        const str = String(val).trim();

        // Jika pure angka (misal 14303.52)
        if (str !== '' && !Number.isNaN(Number(str))) {
            numericWeight.value = parseFloat(str);
            return;
        }

        let statusCode = '';
        let weightVal = 0;
        let unit = 'Kg';

        if (/[-]{2,}/.test(str)) {
            statusCode = 'ERRLC';
        } else if (/^(DC)$/i.test(str)) {
            statusCode = 'ERRPLC';
        } else if (/^(ERR|ERRSVR)$/i.test(str)) {
            statusCode = str.toUpperCase();
        } else {
            const parts = str.split(',');
            statusCode = (parts[0] || '').trim().toUpperCase();
            if (parts[2]) {
                const numStr = parts[2].replace(/[^0-9.-]/g, '').replace(/^0+(?!\.|$)/, '');
                const parsed = parseFloat(numStr);
                weightVal = Number.isNaN(parsed) ? 0 : parsed;
                const extractedUnit = parts[2].replace(/[^a-zA-Z]/g, '');
                if (extractedUnit) unit = extractedUnit;
            }
        }

        isStable.value = statusCode === 'ST';
        numericWeight.value = weightVal;
        weightUnit.value = unit;

        if (source === 'POLLING') {
            plcStatusRaw.value = statusCode || '-';
        }
    };

    const legacyPolling = useLegacyScalePolling({
        hostId: 1,
        hostLineId: 1,
        pollInterval: 250,
        onRawPayload: (raw) => {
            if (!wsConnected.value) {
                activeMode.value = 'POLLING';
                parseRawValuePLC(raw, 'POLLING');
            }
        },
    });

    const buildWsUrl = () => {
        const host = wsConfig.value.ws_server || window.location.hostname || '127.0.0.1';
        const port = wsConfig.value.ws_port || '1337';
        const path = wsConfig.value.ws_path || '/websocket';
        const normalizedPath = path.startsWith('/') ? path : `/${path}`;
        return `ws://${host}:${port}${normalizedPath}`;
    };

    const scheduleReconnect = () => {
        if (isDisposed) return;
        clearInterval(reconnectTimer);
        reconnectCountdown = 5;

        reconnectTimer = setInterval(() => {
            if (isDisposed) {
                clearInterval(reconnectTimer);
                return;
            }
            if (reconnectCountdown <= 0) {
                clearInterval(reconnectTimer);
                wsStatus.value = 'Menghubungkan ulang...';
                connectWebSocket();
            } else {
                wsStatus.value = `Reconnect dalam ${reconnectCountdown}d`;
                reconnectCountdown -= 1;
            }
        }, 1000);
    };

    const connectWebSocket = () => {
        if (isDisposed || typeof window === 'undefined' || !('WebSocket' in window)) {
            wsStatus.value = 'WebSocket tidak didukung';
            legacyPolling.start();
            return;
        }

        try {
            if (socket) {
                socket.onclose = null;
                socket.close();
            }

            socket = new WebSocket(buildWsUrl());

            socket.onopen = () => {
                clearInterval(reconnectTimer);
                wsConnected.value = true;
                activeMode.value = 'WEBSOCKET';
                wsStatus.value = 'Connected';
                plcStatusRaw.value = '-';
                legacyPolling.stop();
            };

            socket.onmessage = (event) => {
                try {
                    const json = JSON.parse(event.data);
                    if (json.type === 'message' && json.data) {
                        plcStatusRaw.value = json.data.statusPLC || '-';
                        parseRawValuePLC(json.data.text, 'WEBSOCKET');
                    }
                } catch {
                    // Abaikan payload non-JSON
                }
            };

            socket.onerror = () => {
                wsConnected.value = false;
                wsStatus.value = 'Koneksi bermasalah';
            };

            socket.onclose = () => {
                wsConnected.value = false;
                isStable.value = false;
                plcStatusRaw.value = '-';
                wsStatus.value = 'Terputus';
                legacyPolling.start();
                scheduleReconnect();
            };
        } catch {
            wsConnected.value = false;
            wsStatus.value = 'Gagal konek';
            legacyPolling.start();
            scheduleReconnect();
        }
    };

    const disconnect = () => {
        isDisposed = true;
        clearInterval(reconnectTimer);
        legacyPolling.stop();
        if (socket) {
            socket.onclose = null;
            socket.close();
            socket = null;
        }
    };

    onMounted(() => {
        if (autoConnect) {
            connectWebSocket();
        }
    });

    onUnmounted(() => {
        disconnect();
    });

    return {
        numericWeight,
        formattedWeight,
        weightUnit,
        isStable,
        wsConnected,
        wsStatus,
        plcStatusLabel,
        plcStatusTone,
        activeMode,
        connectWebSocket,
        disconnect,
    };
}
