<?php

namespace App\Filament\Resources\CateringSubscriptions\Widgets;

use App\Models\CateringSubscription;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SubscriptionStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalTransactions = CateringSubscription::count();
        $approvedTransactions = CateringSubscription::where('is_paid', true)->count();
        $totalRevenue = CateringSubscription::where('is_paid', true)->sum('total_amount');

        return [
            Stat::make('Total Transaksi', $totalTransactions)
                ->description('Semua transaksi masuk')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('info'),
            Stat::make('Approve Transaction', $approvedTransactions)
                ->description('Transaksi yang sudah dibayar')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            Stat::make('Total Revenue', 'IDR ' . number_format($totalRevenue, 0, ',', '.'))
                ->description('Pendapatan dari transaksi lunas')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
        ];
    }
}
