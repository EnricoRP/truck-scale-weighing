export function formatKg(val, decimals = 1) {
    const num = Number(val || 0);
    return new Intl.NumberFormat('id-ID', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals,
    }).format(Number.isNaN(num) ? 0 : num);
}

export function formatKgInt(val) {
    return formatKg(val, 0);
}

export function formatPlateInput(raw) {
    return String(raw || '').toUpperCase();
}
