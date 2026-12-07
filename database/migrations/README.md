# Database Migrations Note

Tabel database `truck_scale` sudah ada dan digunakan secara langsung di sistem produksi.
Project ini menggunakan schema eksisting secara langsung tanpa migrasi Laravel.

**JANGAN** menjalankan `php artisan migrate` atau `php artisan migrate:fresh`.
