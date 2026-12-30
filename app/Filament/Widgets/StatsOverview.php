<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalProducts = Product::count();
        $lowStock = Product::where('stock', '<=', 10)->count();
        $totalOrders = Order::count();
        $waitingPayment = Order::where('payment_status', Order::PAYMENT_WAITING)->count();
        $pendingOrders = Order::where('status', Order::STATUS_PENDING)->count();
        $revenue = Order::where(function ($q) {
            $q->where('payment_status', Order::PAYMENT_VERIFIED)
                ->orWhereIn('status', [Order::STATUS_CONFIRMED, Order::STATUS_PROCESSING, Order::STATUS_SHIPPED, Order::STATUS_COMPLETED]);
        })->sum('total_amount');

        return [
            Stat::make('Total Produk', number_format($totalProducts, 0, ',', '.'))
                ->description($lowStock . ' produk stok menipis (≤ 10)')
                ->descriptionIcon('heroicon-m-cube')
                ->color($lowStock > 0 ? 'warning' : 'primary'),

            Stat::make('Verifikasi Pembayaran', number_format($waitingPayment, 0, ',', '.'))
                ->description($pendingOrders . ' pesanan menunggu diproses')
                ->descriptionIcon('heroicon-m-credit-card')
                ->color($waitingPayment > 0 ? 'warning' : 'success'),

            Stat::make('Total Pesanan', number_format($totalOrders, 0, ',', '.'))
                ->description('Seluruh pesanan masuk')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('info'),

            Stat::make('Pendapatan Terverifikasi', 'Rp ' . number_format($revenue, 0, ',', '.'))
                ->description('Sudah termasuk ongkir')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
        ];
    }
}
