<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class IdGeneratorService
{
    /**
     * Format kode ID transaksi penimbangan: YYYY.MM.DD-0001
     */
    public function generateTransactionId(int $autoIncrementId, string $datePrefix): string
    {
        $padded = $autoIncrementId < 1000
            ? str_pad((string) $autoIncrementId, 4, '0', STR_PAD_LEFT)
            : (string) $autoIncrementId;

        return $datePrefix . '-' . $padded;
    }

    /**
     * Format kode ID master (Company / Material) sesuai logika lama:
     * Prefix pertama untuk 1..9999 (contoh C-0001 / M-0001),
     * Prefix kedua untuk >= 10000 (contoh C.2-0001 / N-0001).
     *
     * @param  array<int, string>  $prefixes
     */
    public function generateMasterCode(int $value, array $prefixes): string
    {
        if (count($prefixes) < 2) {
            return 'false';
        }

        if ($value < 10000) {
            $num = $value;
            $prefix = $prefixes[0];
        } else {
            $num = $value - 9999;
            $prefix = $prefixes[1];
        }

        $padded = $num < 10000
            ? str_pad((string) $num, 4, '0', STR_PAD_LEFT)
            : (string) $num;

        return $prefix . '-' . $padded;
    }

    /**
     * Mengambil perkiraan ID auto increment berikutnya untuk preview form create.
     */
    public function getNextAutoIncrement(string $table): ?int
    {
        try {
            $statement = DB::select("SHOW TABLE STATUS LIKE ?", [$table]);
            if (!empty($statement) && !empty($statement[0]->Auto_increment)) {
                return (int) $statement[0]->Auto_increment;
            }
        } catch (\Throwable) {
            // Abaikan jika bukan MySQL (mis. saat unit test SQLite)
        }

        return null;
    }
}
