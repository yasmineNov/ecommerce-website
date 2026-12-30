<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use App\Models\Order;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('export_excel')
                ->label('Export Excel')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->action(fn (): StreamedResponse => $this->exportOrdersToXlsx()),
        ];
    }

    public function exportOrdersToXlsx(): StreamedResponse
    {
        $orders = $this->getFilteredTableQuery()
            ->with('items')
            ->latest()
            ->get();

        $filename = 'pesanan-xcora-' . now()->format('Ymd-His') . '.xlsx';

        return response()->streamDownload(function () use ($orders) {
            $tmpPath = tempnam(sys_get_temp_dir(), 'xcora_export_');
            $writer = new Writer();
            $writer->openToFile($tmpPath);

            $writer->addRow(Row::fromValues([
                'No. Pesanan',
                'Tanggal',
                'Nama Customer',
                'No. WhatsApp',
                'Alamat Pengiriman',
                'Jadwal Kirim',
                'Kurir',
                'No. Resi',
                'Produk Dipesan',
                'Subtotal (Rp)',
                'Ongkir (Rp)',
                'Total Bayar (Rp)',
                'Status Pembayaran',
                'Status Pesanan',
                'Bukti Bayar (Nama File)',
                'Catatan',
            ]));

            $paymentOptions = Order::paymentStatusOptions();
            $statusOptions = Order::statusOptions();

            foreach ($orders as $order) {
                $productsText = $order->items
                    ->map(fn ($item) => "{$item->product_name} x{$item->quantity}")
                    ->implode('; ');

                $writer->addRow(Row::fromValues([
                    $order->order_number,
                    $order->created_at?->format('d/m/Y H:i') ?? '',
                    $order->buyer_name,
                    $order->buyer_phone ?? '',
                    $order->shipping_address ?? '',
                    $order->delivery_schedule ?? '',
                    $order->courier_label,
                    $order->tracking_number ?? '',
                    $productsText,
                    $order->subtotal_amount,
                    $order->shipping_cost,
                    $order->total_amount,
                    $paymentOptions[$order->payment_status] ?? $order->payment_status,
                    $statusOptions[$order->status] ?? $order->status,
                    $order->payment_proof ? basename($order->payment_proof) : '',
                    $order->notes ?? '',
                ]));
            }

            $writer->close();
            readfile($tmpPath);
            @unlink($tmpPath);
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
