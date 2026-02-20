<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Order;
use Illuminate\Support\Carbon;

class OrdersChart extends ChartWidget
{
    public function getHeading(): string
    {
        return __('dashboard.orders_per_month');
    }

    protected function getData(): array
    {
        $data = [];
        $labels = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $labels[] = $month->format('M Y');
            $data[] = Order::whereMonth('order_date', $month->month)
                ->whereYear('order_date', $month->year)
                ->count();
        }

        return [
            'datasets' => [
                [
                    'label' => __('dashboard.orders'),
                    'data' => $data,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
