<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->text('shipping_address')->nullable()->after('buyer_phone');
            $table->decimal('latitude', 10, 7)->nullable()->after('shipping_address');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->string('delivery_schedule')->nullable()->after('longitude');
            $table->string('courier_code', 40)->nullable()->after('delivery_schedule');
            $table->string('courier_name', 60)->nullable()->after('courier_code');
            $table->string('courier_service', 60)->nullable()->after('courier_name');
            $table->unsignedBigInteger('subtotal_amount')->default(0)->after('notes');
            $table->unsignedBigInteger('shipping_cost')->default(0)->after('subtotal_amount');
            $table->string('tracking_number', 100)->nullable()->after('status');
            $table->string('payment_proof')->nullable()->after('tracking_number');
            $table->string('payment_status', 30)->default('unpaid')->after('payment_proof');
            $table->timestamp('paid_at')->nullable()->after('payment_status');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'shipping_address',
                'latitude',
                'longitude',
                'delivery_schedule',
                'courier_code',
                'courier_name',
                'courier_service',
                'subtotal_amount',
                'shipping_cost',
                'tracking_number',
                'payment_proof',
                'payment_status',
                'paid_at',
            ]);
        });
    }
};
