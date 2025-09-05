<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('expense_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expense_id')->constrained('expenses')->cascadeOnDelete();
            $table->enum('payer_type', ['user','cash_box']);
            $table->unsignedBigInteger('payer_id');           // points to users.id or cash_boxes.id depending on payer_type
            $table->decimal('amount', 18, 4);                 // in expenses.currency
            $table->decimal('rate_to_home', 20, 10);          // snapshot (bank rate or current WAC)
            $table->decimal('amount_home', 18, 2);            // computed in PHP
            $table->timestamp('paid_at')->nullable();
            $table->string('note')->nullable();
            $table->timestamps();

            $table->index(['payer_type','payer_id']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('expense_payments');
    }
};
