<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->decimal('booking_fee', 10, 2)->default(0)->after('duration_minutes');
            $table->decimal('paid_amount', 10, 2)->default(0)->after('booking_fee');
            $table->enum('payment_status', ['unpaid', 'partial', 'paid', 'refunded'])->default('unpaid')->after('paid_amount');
            $table->enum('payment_method', ['cash', 'card', 'bank_transfer', 'insurance', 'other'])->nullable()->after('payment_status');
            $table->string('payment_reference', 120)->nullable()->after('payment_method');
            $table->index(['payment_status', 'starts_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropIndex(['payment_status', 'starts_at']);
            $table->dropColumn([
                'booking_fee',
                'paid_amount',
                'payment_status',
                'payment_method',
                'payment_reference',
            ]);
        });
    }
};
