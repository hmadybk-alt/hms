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
        Schema::table('visits', function (Blueprint $table) {
            $table->decimal('temperature', 5, 2)->nullable()->after('chief_complaint');
            $table->unsignedSmallInteger('pulse')->nullable()->after('temperature');
            $table->unsignedSmallInteger('respiratory_rate')->nullable()->after('pulse');
            $table->string('blood_pressure', 20)->nullable()->after('respiratory_rate');
            $table->decimal('oxygen_saturation', 5, 2)->nullable()->after('blood_pressure');
            $table->decimal('weight', 6, 2)->nullable()->after('oxygen_saturation');
            $table->decimal('height', 6, 2)->nullable()->after('weight');
            $table->text('requested_tests')->nullable()->after('treatment_plan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('visits', function (Blueprint $table) {
            $table->dropColumn([
                'temperature',
                'pulse',
                'respiratory_rate',
                'blood_pressure',
                'oxygen_saturation',
                'weight',
                'height',
                'requested_tests',
            ]);
        });
    }
};
