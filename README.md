# truck-scale-weighing

Sistem Penimbangan Truck Scale PT. Central Motor Wheel Indonesia — dibangun ulang menggunakan **Laravel 11**, **Inertia.js v2**, **Vue 3**, dan **Tailwind CSS** dengan tetap mempertahankan 100% flow bisnis, struktur database eksisting (`truck_scale`), serta integrasi PLC WebSocket service (`truck_scale_reader`).

## Arsitektur & Integrasi

- **Backend**: Laravel 11 + FormRequest + Resource + Service Layer (`ActivityLogService`, `IdGeneratorService`, `TransactionHistoryService`, `LegacyPlcPollingService`, `PlcNodeService`) + Export Excel (`maatwebsite/excel ^3.1`).
- **Frontend**: Vue 3 + Inertia.js + Tailwind CSS (pola Atomic Design: `Atoms/`, `Molecules/`, `Organisms/`).
- **Komunikasi PLC**:
  - Utama: WebSocket realtime ke `truck_scale_reader` (`WS_SERVER:WS_PORT/websocket`, payload JSON `{ type: 'message', data: { time, text, statusPLC } }`).
  - Fallback: Polling HTTP `POST /weighing/get-weight` membaca `hosts` & `hostlines`.
- **Database**: Menggunakan schema eksisting `truck_scale` secara langsung tanpa migrasi Laravel. **Jangan menjalankan `php artisan migrate`**.

## Konfigurasi `.env`

Sesuaikan variabel berikut pada `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=truck_scale
DB_USERNAME=root
DB_PASSWORD=

WS_SERVER=192.168.116.210
WS_PORT=1337
WS_PATH=/websocket
PLC_HTTP_URL=http://127.0.0.1:8001

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

## Menjalankan Development & Build

```bash
composer install
npm install
npm run build
php artisan serve
```

## Pengujian

```bash
php artisan test
```
