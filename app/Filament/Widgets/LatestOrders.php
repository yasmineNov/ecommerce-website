<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\OrderResource;
use App\Models\Order;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestOrders extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Pesanan & Bukti Bayar Terbaru';

    public function table(Table $table): Table
    {
        return $table
            ->query(Order::query()->latest()->limit(6))
            ->paginated(false)
            ->columns([
                Tables\Columns\TextColumn::make('order_number')
                    ->label('No. Pesanan')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('buyer_name')
                    ->label('Customer'),
                Tables\Columns\TextColumn::make('courier_name')
                    ->label('Kurir')
                    ->formatStateUsing(fn (?string $state, Order $record) => $record->courier_label)
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Total')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format((int) $state, 0, ',', '.')),
                Tables\Columns\TextColumn::make('payment_status')
                    ->label('Pembayaran')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Order::paymentStatusOptions()[$state] ?? $state)
                    ->color(fn (string $state) => Order::paymentStatusColors()[$state] ?? 'gray'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Pengiriman')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Order::statusOptions()[$state] ?? $state)
                    ->color(fn (string $state) => Order::statusColors()[$state] ?? 'gray'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d M Y, H:i'),
            ])
            ->actions([
                Tables\Actions\Action::make('open')
                    ->label('Kelola')
                    ->icon('heroicon-m-eye')
                    ->url(fn (Order $record): string => OrderResource::getUrl('edit', ['record' => $record])),
            ]);
    }
}
