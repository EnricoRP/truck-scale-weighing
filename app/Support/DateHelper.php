<?php

namespace App\Support;

use Carbon\Carbon;

class DateHelper
{
    public static function parseRange(?string $startInput, ?string $endInput, ?string $defaultDate = null): array
    {
        $today = $defaultDate ?: date('Y-m-d');

        $startRaw = !empty($startInput) ? $startInput : $today;
        $endRaw = !empty($endInput) ? $endInput : $today;

        $startFormatted = date('Y-m-d', strtotime($startRaw)) . ' 00:00:00';
        $endFormatted = date('Y-m-d', strtotime($endRaw)) . ' 23:59:59';

        $label = date('d F Y', strtotime($startFormatted));
        if (date('Y-m-d', strtotime($startRaw)) !== date('Y-m-d', strtotime($endRaw))) {
            $label .= ' s/d ' . date('d F Y', strtotime($endFormatted));
        }

        return [
            'today' => $today,
            'start' => $startFormatted,
            'end' => $endFormatted,
            'start_input' => date('Y-m-d', strtotime($startRaw)),
            'end_input' => date('Y-m-d', strtotime($endRaw)),
            'range_label' => $label,
        ];
    }

    public static function parseDisplayDate(?string $dateInput, string $fallbackFormat = 'Y-m-d'): Carbon
    {
        if (empty($dateInput)) {
            return Carbon::now();
        }

        if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $dateInput)) {
            return Carbon::createFromFormat('d-m-Y', $dateInput);
        }

        return Carbon::parse($dateInput);
    }
}
