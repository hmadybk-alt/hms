<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $fallbackBranchId = DB::table('branches')->orderBy('id')->value('id');

        if ($fallbackBranchId === null) {
            return;
        }

        $this->backfill('patients', fn (object $record): int => DB::table('appointments')->where('patient_id', $record->id)->oldest('starts_at')->value('branch_id') ?? $fallbackBranchId);
        $this->backfill('visits', fn (object $record): int => DB::table('appointments')->where('id', $record->appointment_id)->value('branch_id')
            ?? DB::table('doctors')->where('id', $record->doctor_id)->value('branch_id')
            ?? DB::table('patients')->where('id', $record->patient_id)->value('branch_id')
            ?? $fallbackBranchId);
        $this->backfill('invoices', fn (object $record): int => DB::table('visits')->where('id', $record->visit_id)->value('branch_id')
            ?? DB::table('patients')->where('id', $record->patient_id)->value('branch_id')
            ?? $fallbackBranchId);
        $this->backfill('payrolls', function (object $record) use ($fallbackBranchId): int {
            $employee = DB::table('users')->where('id', $record->employee_id)->first();

            return $employee?->branch_id
                ?? DB::table('doctors')->where('id', $employee?->doctor_id)->value('branch_id')
                ?? $fallbackBranchId;
        });

        foreach (['patient_insurances', 'prescriptions', 'medical_orders'] as $tableName) {
            $this->backfill($tableName, fn (object $record): int => DB::table('visits')->where('id', $record->visit_id ?? null)->value('branch_id')
                ?? DB::table('patients')->where('id', $record->patient_id)->value('branch_id')
                ?? DB::table('doctors')->where('id', $record->doctor_id ?? null)->value('branch_id')
                ?? $fallbackBranchId);
        }

        $this->backfill('audit_logs', function (object $record) use ($fallbackBranchId): int {
            $user = DB::table('users')->where('id', $record->user_id)->first();

            return $user?->branch_id
                ?? DB::table('doctors')->where('id', $user?->doctor_id)->value('branch_id')
                ?? $fallbackBranchId;
        });

        DB::table('medicines')->whereNull('branch_id')->update(['branch_id' => $fallbackBranchId]);
        $this->backfill('stock_movements', fn (object $record): int => DB::table('medicines')->where('id', $record->medicine_id)->value('branch_id') ?? $fallbackBranchId);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {}

    private function backfill(string $table, callable $resolveBranchId): void
    {
        DB::table($table)->whereNull('branch_id')->orderBy('id')->chunkById(100, function ($records) use ($table, $resolveBranchId): void {
            foreach ($records as $record) {
                DB::table($table)->where('id', $record->id)->update([
                    'branch_id' => $resolveBranchId($record),
                ]);
            }
        });
    }
};
