<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained('groups')->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('amount', 18, 4);                 // in expense currency
            $table->char('currency', 3);
            $table->decimal('rate_to_home', 20, 10);          // snapshot at creation (computed in PHP)
            $table->decimal('amount_home', 18, 2);            // sum of payments in home currency
            $table->enum('type', ['shared','private'])->default('shared');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index('group_id');
        });
    }
    public function down(): void {
        Schema::dropIfExists('expenses');
    }
};
