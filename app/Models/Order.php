<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_SHIPPED = 'shipped';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    public const PAYMENT_UNPAID = 'unpaid';
    public const PAYMENT_WAITING = 'waiting_verification';
    public const PAYMENT_VERIFIED = 'verified';
    public const PAYMENT_REJECTED = 'rejected';

    protected $fillable = [
        'order_number',
        'buyer_name',
        'buyer_phone',
        'shipping_address',
        'latitude',
        'longitude',
        'delivery_schedule',
        'courier_code',
        'courier_name',
        'courier_service',
        'notes',
        'subtotal_amount',
        'shipping_cost',
        'total_amount',
        'status',
        'tracking_number',
        'payment_proof',
        'payment_status',
        'paid_at',
        'whatsapp_message',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'subtotal_amount' => 'integer',
            'shipping_cost' => 'integer',
            'total_amount' => 'integer',
            'paid_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (Order $order) {
            if ($order->isDirty('payment_proof')) {
                $oldProof = $order->getOriginal('payment_proof');
                if ($oldProof && ! Str::startsWith($oldProof, ['http://', 'https://'])) {
                    Storage::disk('public')->delete($oldProof);
                }
            }
        });

        static::deleting(function (Order $order) {
            if ($order->payment_proof && ! Str::startsWith($order->payment_proof, ['http://', 'https://'])) {
                Storage::disk('public')->delete($order->payment_proof);
            }
        });
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_PENDING => 'Menunggu Konfirmasi',
            self::STATUS_CONFIRMED => 'Dikonfirmasi',
            self::STATUS_PROCESSING => 'Sedang Diproses / Packing',
            self::STATUS_SHIPPED => 'Sedang Dikirim Kurir',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_CANCELLED => 'Dibatalkan',
        ];
    }

    public static function statusColors(): array
    {
        return [
            self::STATUS_PENDING => 'warning',
            self::STATUS_CONFIRMED => 'info',
            self::STATUS_PROCESSING => 'primary',
            self::STATUS_SHIPPED => 'info',
            self::STATUS_COMPLETED => 'success',
            self::STATUS_CANCELLED => 'danger',
        ];
    }

    public static function paymentStatusOptions(): array
    {
        return [
            self::PAYMENT_UNPAID => 'Belum Dibayar',
            self::PAYMENT_WAITING => 'Menunggu Verifikasi Admin',
            self::PAYMENT_VERIFIED => 'Terverifikasi / Lunas',
            self::PAYMENT_REJECTED => 'Bukti Ditolak',
        ];
    }

    public static function paymentStatusColors(): array
    {
        return [
            self::PAYMENT_UNPAID => 'gray',
            self::PAYMENT_WAITING => 'warning',
            self::PAYMENT_VERIFIED => 'success',
            self::PAYMENT_REJECTED => 'danger',
        ];
    }

    public static function generateOrderNumber(): string
    {
        $prefix = 'XCR-' . now()->format('Ymd') . '-';
        $last = static::where('order_number', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('order_number');

        $next = 1;
        if ($last) {
            $next = ((int) substr($last, -4)) + 1;
        }

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getFormattedSubtotalAttribute(): string
    {
        $amount = $this->subtotal_amount > 0 ? $this->subtotal_amount : ($this->total_amount - $this->shipping_cost);

        return 'Rp ' . number_format(max(0, $amount), 0, ',', '.');
    }

    public function getFormattedShippingCostAttribute(): string
    {
        return 'Rp ' . number_format($this->shipping_cost, 0, ',', '.');
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format($this->total_amount, 0, ',', '.');
    }

    public function getPaymentProofUrlAttribute(): ?string
    {
        if (! $this->payment_proof) {
            return null;
        }

        if (Str::startsWith($this->payment_proof, ['http://', 'https://'])) {
            return $this->payment_proof;
        }

        return asset('storage/' . ltrim($this->payment_proof, '/'));
    }

    public function getMapsUrlAttribute(): ?string
    {
        if ($this->latitude === null || $this->longitude === null) {
            return null;
        }

        return 'https://www.google.com/maps?q=' . $this->latitude . ',' . $this->longitude;
    }

    public function getCourierLabelAttribute(): string
    {
        if (! $this->courier_name) {
            return '-';
        }

        return trim($this->courier_name . ' ' . ($this->courier_service ?? ''));
    }

    public function getCourierLogoUrlAttribute(): ?string
    {
        $code = $this->courier_code;
        if ($code && config("store.couriers.{$code}.logo")) {
            return asset(config("store.couriers.{$code}.logo"));
        }

        if ($this->courier_name) {
            $lower = strtolower($this->courier_name);
            if (str_contains($lower, 'gosend')) {
                return asset('images/couriers/gosend.svg');
            }
            if (str_contains($lower, 'jne')) {
                return asset('images/couriers/jne.svg');
            }
        }

        return null;
    }

    public function getWhatsappUrlAttribute(): string
    {
        $phone = preg_replace('/\D+/', '', (string) config('store.whatsapp_number', '6281175500095'));

        return 'https://wa.me/' . $phone . '?text=' . rawurlencode((string) $this->whatsapp_message);
    }

    public function getBuyerWhatsappMessageAttribute(): string
    {
        $this->loadMissing('items.product');

        $storeName = config('store.name', 'Toko XCORA By Pilar Cerah Sejahtera');
        $lines = $this->items->map(function (OrderItem $item) {
            $emoji = $item->product?->emoji ? $item->product->emoji . ' ' : '';

            return "• {$emoji}{$item->product_name} x{$item->quantity} = Rp " . number_format($item->subtotal, 0, ',', '.');
        })->implode("\n");

        $courierZone = $this->courier_code ? config("store.couriers.{$this->courier_code}.zone") : null;
        $courierText = $this->courier_label;
        if ($courierZone) {
            $courierText .= " ({$courierZone})";
        }

        $paymentLabel = self::paymentStatusOptions()[$this->payment_status] ?? $this->payment_status;
        $statusLabel = self::statusOptions()[$this->status] ?? $this->status;

        $msg = "Halo {$this->buyer_name}, berikut rincian & pembaruan pesanan Anda di *{$storeName}* (*{$this->order_number}*):\n\n";

        if ($lines !== '') {
            $msg .= $lines . "\n\n";
        }

        $msg .= "Subtotal: {$this->formatted_subtotal}\n"
            . "Ongkir ({$courierText}): {$this->formatted_shipping_cost}\n"
            . "*Total Bayar: {$this->formatted_total}*\n\n"
            . "Status Pembayaran: {$paymentLabel}\n"
            . "Status Pesanan: {$statusLabel}";

        if (filled($this->tracking_number)) {
            $msg .= "\nNo. Resi / Lacak: {$this->tracking_number}";
        }

        $msg .= "\n\nNama: {$this->buyer_name}"
            . "\nNo. WA: {$this->buyer_phone}";

        if (filled($this->shipping_address)) {
            $msg .= "\nAlamat: {$this->shipping_address}";
        }

        if ($this->maps_url) {
            $msg .= "\nTitik Maps: {$this->maps_url}";
        }

        if (filled($this->delivery_schedule)) {
            $msg .= "\nJadwal Kirim: {$this->delivery_schedule}";
        }

        $msg .= "\nTransfer ke: " . config('store.bank.name', 'BCA') . ' '
            . config('store.bank.account_number', '009-3333-095') . ' a/n '
            . config('store.bank.holder', 'PT. Pilar Cerah Sejahtera');

        if (filled($this->notes)) {
            $msg .= "\nCatatan: {$this->notes}";
        }

        $msg .= "\n\nTerima kasih telah berbelanja di {$storeName}!";

        return $msg;
    }

    public function getBuyerWhatsappUrlAttribute(): ?string
    {
        if (blank($this->buyer_phone)) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $this->buyer_phone);
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }

        return 'https://wa.me/' . $digits . '?text=' . rawurlencode($this->buyer_whatsapp_message);
    }
}
