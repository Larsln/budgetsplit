<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (Schema::hasColumn('expenses', 'type')) {
            Schema::table('expenses', function (Blueprint $t) {
                $t->dropColumn('type');
            });
        }
    }

    public function down(): void {
        Schema::table('expenses', function (Blueprint $t) {
            // Optional: wiederherstellen, falls nötig
            $t->enum('type', ['shared','private'])->default('shared');
        });
    }
};
