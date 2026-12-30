<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers\ItemsRelationManager;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    protected static ?string $navigationGroup = 'Transaksi';

    protected static ?string $navigationLabel = 'Pesanan & Pembayaran';

    protected static ?string $modelLabel = 'Pesanan';

    protected static ?string $pluralModelLabel = 'Pesanan & Pembayaran';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        $count = Order::where(function ($q) {
            $q->where('payment_status', Order::PAYMENT_WAITING)
                ->orWhere('status', Order::STATUS_PENDING);
        })->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()->with(['items.product']);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Status Pesanan & Pengiriman')
                    ->schema([
                        Forms\Components\TextInput::make('order_number')
                            ->label('No. Pesanan')
                            ->disabled(),
                        Forms\Components\Select::make('status')
                            ->label('Status Pesanan / Kurir')
                            ->options(Order::statusOptions())
                            ->required(),
                        Forms\Components\Select::make('payment_status')
                            ->label('Status Pembayaran')
                            ->options(Order::paymentStatusOptions())
                            ->required(),
                        Forms\Components\TextInput::make('tracking_number')
                            ->label('No. Resi / Link Lacak Kurir')
                            ->placeholder('Contoh: JNE1234567890 atau Link GoSend')
                            ->maxLength(100),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Data Customer & Alamat Pengiriman')
                    ->schema([
                        Forms\Components\TextInput::make('buyer_name')
                            ->label('Nama Customer')
                            ->disabled(),
                        Forms\Components\TextInput::make('buyer_phone')
                            ->label('No. WhatsApp')
                            ->disabled(),
                        Forms\Components\Textarea::make('shipping_address')
                            ->label('Alamat Pengiriman')
                            ->rows(3)
                            ->disabled()
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('courier_name')
                            ->label('Kurir')
                            ->disabled(),
                        Forms\Components\TextInput::make('courier_service')
                            ->label('Layanan')
                            ->disabled(),
                        Forms\Components\TextInput::make('delivery_schedule')
                            ->label('Jadwal Kirim')
                            ->disabled(),
                        Forms\Components\Placeholder::make('maps_link')
                            ->label('Titik Lokasi Maps')
                            ->content(fn (?Order $record) => $record?->maps_url
                                ? new \Illuminate\Support\HtmlString('<a href="' . e($record->maps_url) . '" target="_blank" style="color:#2563eb;text-decoration:underline;">Buka di Google Maps (' . e($record->latitude) . ', ' . e($record->longitude) . ')</a>')
                                : 'Tidak ada titik koordinat'),
                        Forms\Components\Textarea::make('notes')
                            ->label('Catatan Pembeli')
                            ->rows(2)
                            ->disabled()
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Rincian Harga & Bukti Bayar')
                    ->schema([
                        Forms\Components\TextInput::make('subtotal_amount')
                            ->label('Subtotal Produk (Rp)')
                            ->prefix('Rp')
                            ->numeric()
                            ->disabled(),
                        Forms\Components\TextInput::make('shipping_cost')
                            ->label('Ongkir Estimasi (Rp)')
                            ->prefix('Rp')
                            ->numeric()
                            ->disabled(),
                        Forms\Components\TextInput::make('total_amount')
                            ->label('Total Pembayaran (Rp)')
                            ->prefix('Rp')
                            ->numeric()
                            ->disabled(),
                        Forms\Components\DateTimePicker::make('paid_at')
                            ->label('Waktu Upload Bukti Bayar')
                            ->disabled(),
                        Forms\Components\FileUpload::make('payment_proof')
                            ->label('Bukti Transfer (Tersimpan sebagai file)')
                            ->disk('public')
                            ->directory('payment-proofs')
                            ->openable()
                            ->downloadable()
                            ->disabled()
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('whatsapp_message')
                            ->label('Ringkasan Pesan WhatsApp')
                            ->rows(5)
                            ->disabled()
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('order_number')
                    ->label('No. Pesanan')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('buyer_name')
                    ->label('Customer')
                    ->searchable()
                    ->description(fn (Order $record) => $record->buyer_phone),
                Tables\Columns\TextColumn::make('courier_name')
                    ->label('Kurir')
                    ->formatStateUsing(fn (?string $state, Order $record) => $record->courier_label)
                    ->description(fn (Order $record) => $record->delivery_schedule)
                    ->badge()
                    ->color('gray'),
                Tables\Columns\ImageColumn::make('payment_proof')
                    ->label('Bukti')
                    ->disk('public')
                    ->square()
                    ->size(44),
                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Total')
                    ->sortable()
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format((int) $state, 0, ',', '.'))
                    ->description(fn (Order $record) => $record->shipping_cost > 0 ? 'Ongkir Rp ' . number_format($record->shipping_cost, 0, ',', '.') : null),
                Tables\Columns\TextColumn::make('payment_status')
                    ->label('Pembayaran')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Order::paymentStatusOptions()[$state] ?? $state)
                    ->color(fn (string $state) => Order::paymentStatusColors()[$state] ?? 'gray'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status Kirim')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Order::statusOptions()[$state] ?? $state)
                    ->color(fn (string $state) => Order::statusColors()[$state] ?? 'gray'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('payment_status')
                    ->label('Status Pembayaran')
                    ->options(Order::paymentStatusOptions()),
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status Pengiriman')
                    ->options(Order::statusOptions()),
                Tables\Filters\SelectFilter::make('courier_name')
                    ->label('Kurir')
                    ->options([
                        'GoSend' => 'GoSend',
                        'JNE' => 'JNE',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('verify_payment')
                    ->label('Verifikasi')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Order $record) => $record->payment_status === Order::PAYMENT_WAITING)
                    ->action(function (Order $record) {
                        $record->update([
                            'payment_status' => Order::PAYMENT_VERIFIED,
                            'status' => $record->status === Order::STATUS_PENDING ? Order::STATUS_CONFIRMED : $record->status,
                        ]);

                        Notification::make()
                            ->title('Pembayaran diverifikasi')
                            ->success()
                            ->send();
                    }),
                Tables\Actions\Action::make('open_maps')
                    ->label('Maps')
                    ->icon('heroicon-o-map-pin')
                    ->color('info')
                    ->visible(fn (Order $record) => filled($record->maps_url))
                    ->url(fn (Order $record) => $record->maps_url, shouldOpenInNewTab: true),
                Tables\Actions\Action::make('whatsapp_buyer')
                    ->label('WA')
                    ->icon('heroicon-o-chat-bubble-left-ellipsis')
                    ->color('success')
                    ->visible(fn (Order $record) => filled($record->buyer_phone))
                    ->url(fn (Order $record) => $record->buyer_whatsapp_url, shouldOpenInNewTab: true),
                Tables\Actions\EditAction::make()->label('Kelola'),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
