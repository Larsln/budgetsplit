<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('cash_deposits', function (Blueprint $table) {
            $table->boolean('is_reversal')->default(false)->after('note');
            $table->foreignId('reverses_id')->nullable()->after('is_reversal')->constrained('cash_deposits')->nullOnDelete();
            $table->timestamp('voided_at')->nullable()->after('reverses_id');

            $table->index(['is_reversal']);
            $table->index(['reverses_id']);
            $table->index(['voided_at']);
        });
    }

    public function down(): void
    {
        Schema::table('cash_deposits', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reverses_id');
            $table->dropColumn(['is_reversal','voided_at']);
        });
    }
};
