<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use App\Models\Order;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('verify_payment')
                ->label('Verifikasi Bukti Bayar')
                ->icon('heroicon-o-check-badge')
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn (Order $record) => $record->payment_status !== Order::PAYMENT_VERIFIED && filled($record->payment_proof))
                ->action(function (Order $record) {
                    $record->update([
                        'payment_status' => Order::PAYMENT_VERIFIED,
                        'status' => $record->status === Order::STATUS_PENDING ? Order::STATUS_CONFIRMED : $record->status,
                    ]);
                    $this->refreshFormData(['payment_status', 'status']);
                    Notification::make()->title('Pembayaran berhasil diverifikasi')->success()->send();
                }),
            Actions\Action::make('reject_payment')
                ->label('Tolak Bukti')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->requiresConfirmation()
                ->visible(fn (Order $record) => $record->payment_status === Order::PAYMENT_WAITING)
                ->action(function (Order $record) {
                    $record->update(['payment_status' => Order::PAYMENT_REJECTED]);
                    $this->refreshFormData(['payment_status']);
                    Notification::make()->title('Bukti pembayaran ditolak')->warning()->send();
                }),
            Actions\Action::make('open_maps')
                ->label('Buka Maps')
                ->icon('heroicon-o-map-pin')
                ->color('info')
                ->visible(fn (Order $record) => filled($record->maps_url))
                ->url(fn (Order $record) => $record->maps_url, shouldOpenInNewTab: true),
            Actions\Action::make('whatsapp_buyer')
                ->label('Hubungi Pembeli (WA)')
                ->icon('heroicon-o-chat-bubble-left-ellipsis')
                ->color('success')
                ->visible(fn (Order $record) => filled($record->buyer_phone))
                ->url(fn (Order $record) => $record->buyer_whatsapp_url, shouldOpenInNewTab: true),
            Actions\DeleteAction::make(),
        ];
    }
}
