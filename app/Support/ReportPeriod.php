<?php

namespace App\Support;

use Carbon\Carbon;

/** Filter periode yang dipakai bersama halaman Produk Terlaris dan Laporan Laba. */
class ReportPeriod
{
    public const PERIODS = [
        'today' => 'Hari Ini',
        'week' => 'Minggu Ini',
        'month' => 'Bulan Ini',
        'year' => 'Tahun Ini',
        'all' => 'Semua Waktu',
        'custom' => 'Pilih Tanggal',
    ];

    /**
     * @return array{0: ?Carbon, 1: ?Carbon, 2: string} [dari, sampai, label]
     */
    public static function resolve(string $period, ?string $start = null, ?string $end = null): array
    {
        $now = now();

        return match ($period) {
            'today' => [$now->copy()->startOfDay(), $now->copy()->endOfDay(), 'Hari Ini'],
            'week' => [$now->copy()->startOfWeek(), $now->copy()->endOfWeek(), 'Minggu Ini'],
            'year' => [$now->copy()->startOfYear(), $now->copy()->endOfYear(), 'Tahun ' . $now->year],
            'all' => [null, null, 'Semua Waktu'],
            'custom' => self::custom($start, $end),
            default => [
                $now->copy()->startOfMonth(),
                $now->copy()->endOfMonth(),
                $now->copy()->locale('id')->translatedFormat('F Y'),
            ],
        };
    }

    private static function custom(?string $start, ?string $end): array
    {
        $from = Carbon::parse($start ?: today()->startOfMonth()->toDateString())->startOfDay();
        $to = Carbon::parse($end ?: today()->toDateString())->endOfDay();

        $label = $from->copy()->locale('id')->translatedFormat('d M Y')
            . ' – '
            . $to->copy()->locale('id')->translatedFormat('d M Y');

        return [$from, $to, $label];
    }
}
