import { ref } from 'vue';
import axios from 'axios';

/**
 * Fallback polling pembacaan berat langsung dari tabel hostlines via Laravel endpoint.
 */
export function useLegacyScalePolling(options = {}) {
    const {
        hostId = 1,
        hostLineId = 1,
        pollInterval = 250,
        onRawPayload = null,
    } = options;

    const isPolling = ref(false);
    const lastError = ref(null);
    let timer = null;

    const tick = async () => {
        if (!isPolling.value) return;

        try {
            const response = await axios.post('/weighing/get-weight', {
                hostID: hostId,
                hostLineID: hostLineId,
            });

            const payload = response.data;
            if (payload?.status === 'success' && payload.data) {
                lastError.value = null;
                onRawPayload?.(payload.data.read_value, 'POLLING');
            } else {
                onRawPayload?.('ERRSVR', 'POLLING');
            }
        } catch (err) {
            lastError.value = err;
            onRawPayload?.('ERRSVR', 'POLLING');
        } finally {
            if (isPolling.value) {
                timer = setTimeout(tick, pollInterval);
            }
        }
    };

    const start = () => {
        if (isPolling.value) return;
        isPolling.value = true;
        tick();
    };

    const stop = () => {
        isPolling.value = false;
        if (timer) {
            clearTimeout(timer);
            timer = null;
        }
    };

    return {
        isPolling,
        lastError,
        start,
        stop,
    };
}
