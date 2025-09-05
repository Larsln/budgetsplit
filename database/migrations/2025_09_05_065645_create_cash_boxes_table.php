<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('cash_boxes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained('groups')->cascadeOnDelete();
            $table->char('currency', 3);
            $table->string('name')->nullable();
            $table->decimal('foreign_currency_units', 18, 4)->default(0);   // current balance in this currency
            $table->decimal('average_rate_to_home', 20, 10)->default(0);    // current WAC
            $table->timestamps();

            $table->unique(['group_id','currency']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('cash_boxes');
    }
};
