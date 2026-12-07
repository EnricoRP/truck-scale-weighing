<?php

namespace Tests\Unit;

use App\Support\DateHelper;
use PHPUnit\Framework\TestCase;

class DateHelperTest extends TestCase
{
    public function test_parse_range_formats_same_and_different_dates(): void
    {
        $same = DateHelper::parseRange('2026-12-07', '2026-12-07', '2026-12-07');
        $this->assertSame('2026-12-07 00:00:00', $same['start']);
        $this->assertSame('2026-12-07 23:59:59', $same['end']);
        $this->assertSame('07 December 2026', $same['range_label']);

        $diff = DateHelper::parseRange('2026-12-01', '2026-12-07', '2026-12-07');
        $this->assertSame('01 December 2026 s/d 07 December 2026', $diff['range_label']);
    }

    public function test_parse_display_date_handles_dmy_and_ymd(): void
    {
        $dmy = DateHelper::parseDisplayDate('07-12-2026');
        $this->assertSame('2026-12-07', $dmy->format('Y-m-d'));

        $ymd = DateHelper::parseDisplayDate('2026-12-07');
        $this->assertSame('2026-12-07', $ymd->format('Y-m-d'));
    }
}
