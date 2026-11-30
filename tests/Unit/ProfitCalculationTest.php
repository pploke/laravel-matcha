<?php

namespace Tests\Unit;

use App\Services\ProfitReportService;
use PHPUnit\Framework\TestCase;

/** PRK-133: rumus laba kotor dan laba bersih (tanpa database). */
class ProfitCalculationTest extends TestCase
{
    public function test_laba_kotor_adalah_penjualan_dikurangi_hpp(): void
    {
        $this->assertSame(60000, ProfitReportService::grossProfit(100000, 40000));
    }

    public function test_laba_kotor_bisa_negatif_jika_hpp_lebih_besar(): void
    {
        $this->assertSame(-5000, ProfitReportService::grossProfit(20000, 25000));
    }

    public function test_laba_bersih_adalah_laba_kotor_dikurangi_biaya_operasional(): void
    {
        $this->assertSame(45000, ProfitReportService::netProfit(60000, 15000));
    }

    public function test_laba_bersih_negatif_saat_biaya_melebihi_laba_kotor(): void
    {
        $this->assertSame(-10000, ProfitReportService::netProfit(5000, 15000));
    }

    public function test_margin_dihitung_dalam_persen_dan_aman_saat_penjualan_nol(): void
    {
        $this->assertSame(60.0, ProfitReportService::margin(60000, 100000));
        $this->assertSame(0.0, ProfitReportService::margin(0, 0));
    }
}
