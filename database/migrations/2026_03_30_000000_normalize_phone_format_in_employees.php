<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Normalize all existing phone numbers to +1 (XXX) XXX-XXXX format.
     * The column is already string(20) which fits 17 chars — no schema change needed.
     */
    public function up(): void
    {
        $employees = DB::table('employees')->whereNotNull('phone')->get(['id', 'phone']);

        foreach ($employees as $emp) {
            $normalized = self::normalizePhone($emp->phone);
            if ($normalized) {
                DB::table('employees')->where('id', $emp->id)->update(['phone' => $normalized]);
            }
        }
    }

    public function down(): void
    {
        // Irreversible data transformation — original formats were inconsistent.
    }

    /**
     * Strip all non-digit characters, take the last 10 digits,
     * and format as +1 (XXX) XXX-XXXX.
     */
    private static function normalizePhone(string $phone): ?string
    {
        $digits = preg_replace('/\D/', '', $phone);

        // Drop leading country code 1 if present and we have 11 digits
        if (strlen($digits) === 11 && str_starts_with($digits, '1')) {
            $digits = substr($digits, 1);
        }

        if (strlen($digits) !== 10) {
            return null; // Can't normalize — leave untouched
        }

        $area  = substr($digits, 0, 3);
        $mid   = substr($digits, 3, 3);
        $last  = substr($digits, 6, 4);

        return "+1 ({$area}) {$mid}-{$last}";
    }
};
