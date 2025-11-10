<?php

namespace App\Filament\Widgets;

use App\Models\WorkData;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Illuminate\Support\Facades\Auth;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class StatusKepegawaanChart extends ApexChartWidget
{
    use HasWidgetShield;

    /**
     * Chart Id
     */
    protected static ?string $chartId = 'statusKepegawaanChart';

    /**
     * Widget Title
     */
    protected static ?string $heading = 'Status Kepegawaian';

    /**
     * Widget Column Span
     */
    protected int|string|array $columnSpan = 1;

    /**
     * Polling Interval - Refresh setiap 5 menit
     */
    protected ?string $pollingInterval = '300s';

    /**
     * Chart options (series, labels, types, size, animations...)
     * https://apexcharts.com/docs/options
     */
    protected function getOptions(): array
    {
        $user = Auth::user();

        if (! $user) {
            return $this->getEmptyChartOptions();
        }

        $query = WorkData::query();

        // Filter berdasarkan wilayah admin (skip untuk super_admin)
        if (! $user->hasRole('super_admin')) {
            $management = $user->managements()->first();

            // Jika bukan super_admin dan tidak punya management, return empty
            if (! $management) {
                return $this->getEmptyChartOptions();
            }

            // Apply filter berdasarkan wilayah
            match ($management->wilayah_type) {
                'provinsi' => $query->where('work_province_id', $management->wilayah_id),
                'kabupaten' => $query->where('work_regency_id', $management->wilayah_id),
                'kecamatan' => $query->where('work_district_id', $management->wilayah_id),
                'desa' => $query->where('work_village_id', $management->wilayah_id),
                default => null,
            };
        }

        // Ambil data status kepegawaian
        $data = $query->selectRaw('status_kepegawaian, COUNT(*) as total')
            ->whereNotNull('status_kepegawaian')
            ->groupBy('status_kepegawaian')
            ->pluck('total', 'status_kepegawaian')
            ->toArray();

        // Jika tidak ada data, beri data kosong agar chart tidak error
        if (empty($data)) {
            $data = ['Tidak Ada Data' => 0];
        }

        $labels = array_keys($data);
        $series = array_values($data);

        return [
            'chart' => [
                'type' => 'donut',
                'height' => 300,
            ],
            'series' => $series,
            'labels' => $labels,
            'legend' => [
                'position' => 'bottom',
            ],
            'colors' => ['#10b981', '#3b82f6', '#f59e0b', '#ef4444', '#8b5cf6'],
            'plotOptions' => [
                'pie' => [
                    'donut' => [
                        'size' => '65%',
                        'labels' => [
                            'show' => true,
                            'total' => [
                                'show' => true,
                                'label' => 'Total Anggota',
                                'fontSize' => '16px',
                                'fontWeight' => 600,
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    protected function getEmptyChartOptions(): array
    {
        return [
            'chart' => [
                'type' => 'donut',
                'height' => 300,
            ],
            'series' => [0],
            'labels' => ['Tidak Ada Data'],
            'legend' => [
                'position' => 'bottom',
            ],
            'colors' => ['#9ca3af'],
        ];
    }
}
