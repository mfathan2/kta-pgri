<?php

namespace App\Filament\Widgets;

use App\Models\WorkData;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Illuminate\Support\Facades\Auth;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class JenjangMengajarChart extends ApexChartWidget
{
    use HasWidgetShield;

    /**
     * Chart Id
     */
    protected static ?string $chartId = 'jenjangMengajarChart';

    /**
     * Widget Title
     */
    protected static ?string $heading = 'Jenjang Mengajar';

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
        $query = WorkData::query();

        // Filter berdasarkan wilayah admin
        if (! $user->hasRole('super_admin')) {
            $management = $user->managements()->first();
            if ($management) {
                match ($management->wilayah_type) {
                    'provinsi' => $query->where('work_province_id', $management->wilayah_id),
                    'kabupaten' => $query->where('work_regency_id', $management->wilayah_id),
                    'kecamatan' => $query->where('work_district_id', $management->wilayah_id),
                    'desa' => $query->where('work_village_id', $management->wilayah_id),
                    default => null,
                };
            }
        }

        // Ambil data jenjang mengajar
        $data = $query->selectRaw('jenjang_mengajar, COUNT(*) as total')
            ->whereNotNull('jenjang_mengajar')
            ->groupBy('jenjang_mengajar')
            ->orderBy('jenjang_mengajar')
            ->pluck('total', 'jenjang_mengajar')
            ->toArray();

        // Jika tidak ada data, beri data kosong
        if (empty($data)) {
            $data = ['Tidak Ada Data' => 0];
        }

        $categories = array_keys($data);
        $series = array_values($data);

        return [
            'chart' => [
                'type' => 'bar',
                'height' => 300,
            ],
            'series' => [
                [
                    'name' => 'Jumlah Guru',
                    'data' => $series,
                ],
            ],
            'xaxis' => [
                'categories' => $categories,
                'labels' => [
                    'style' => [
                        'fontSize' => '12px',
                        'fontWeight' => 600,
                    ],
                ],
            ],
            'yaxis' => [
                'title' => [
                    'text' => 'Jumlah Guru',
                ],
            ],
            'plotOptions' => [
                'bar' => [
                    'horizontal' => true,
                    'borderRadius' => 5,
                    'dataLabels' => [
                        'position' => 'center',
                    ],
                ],
            ],
            'dataLabels' => [
                'enabled' => true,
                'style' => [
                    'fontSize' => '12px',
                    'fontWeight' => 'bold',
                    'colors' => ['#fff'],
                ],
            ],
            'colors' => ['#10b981'],
            'grid' => [
                'borderColor' => '#e0e0e0',
            ],
        ];
    }
}
