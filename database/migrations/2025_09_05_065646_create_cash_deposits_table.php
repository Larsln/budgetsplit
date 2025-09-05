<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('cash_deposits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cash_box_id')->constrained('cash_boxes')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('foreign_amount', 18, 4);           // cash received into the box (in box currency)
            $table->decimal('fee_amount', 18, 4)->default(0);   // ATM fee, same currency as cash box
            $table->char('source_currency', 3);                 // bank charge currency (usually home)
            $table->decimal('source_amount', 18, 2);            // total bank charge incl. fee
            $table->decimal('cash_amount_home', 18, 2);         // foreign_amount * effective rate (computed in PHP)
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['cash_box_id','user_id']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('cash_deposits');
    }
};
