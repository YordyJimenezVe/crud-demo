<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Client;
use App\Models\Order;

class DashboardStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(__('dashboard.total_clients'), Client::count())
                ->description(__('dashboard.total_clients_desc'))
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),
            Stat::make(__('dashboard.total_orders'), Order::count())
                ->description(__('dashboard.all_time_orders'))
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('info'),
            Stat::make(__('dashboard.total_revenue'), '$' . number_format(Order::where('status', 'completed')->sum('total_amount'), 2))
                ->description(__('dashboard.completed_orders'))
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('primary'),
        ];
    }
}
