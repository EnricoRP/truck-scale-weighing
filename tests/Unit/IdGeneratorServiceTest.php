<?php

namespace Tests\Unit;

use App\Services\IdGeneratorService;
use PHPUnit\Framework\TestCase;

class IdGeneratorServiceTest extends TestCase
{
    public function test_generate_transaction_id_pads_short_numbers(): void
    {
        $service = new IdGeneratorService();

        $this->assertSame('2026.12.07-0001', $service->generateTransactionId(1, '2026.12.07'));
        $this->assertSame('2026.12.07-0042', $service->generateTransactionId(42, '2026.12.07'));
        $this->assertSame('2026.12.07-0999', $service->generateTransactionId(999, '2026.12.07'));
        $this->assertSame('2026.12.07-1250', $service->generateTransactionId(1250, '2026.12.07'));
    }

    public function test_generate_master_code_supports_both_prefix_tiers(): void
    {
        $service = new IdGeneratorService();

        $this->assertSame('C-0001', $service->generateMasterCode(1, ['C', 'C.2']));
        $this->assertSame('C-9999', $service->generateMasterCode(9999, ['C', 'C.2']));
        $this->assertSame('C.2-0001', $service->generateMasterCode(10000, ['C', 'C.2']));
        $this->assertSame('M-0015', $service->generateMasterCode(15, ['M', 'N']));
        $this->assertSame('N-0002', $service->generateMasterCode(10001, ['M', 'N']));
    }
}
