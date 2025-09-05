<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Alte Check-Constraint weg (Name ggf. anpassen, du hast sie in der Fehlermeldung gesehen)
        DB::statement('ALTER TABLE expense_payments DROP CONSTRAINT IF EXISTS expense_payments_payer_type_check');

        // Neue Check-Constraint: erlaubt Klassennamen
        DB::statement("
            ALTER TABLE expense_payments
            ADD CONSTRAINT expense_payments_payer_type_check
            CHECK (payer_type IN ('App\\Models\\User','App\\Models\\CashBox'))
        ");
    }

    public function down(): void
    {
        // Rückwärts wieder auf Aliase (falls du das willst); sonst einfach nur droppen.
        DB::statement('ALTER TABLE expense_payments DROP CONSTRAINT IF EXISTS expense_payments_payer_type_check');
        DB::statement("
            ALTER TABLE expense_payments
            ADD CONSTRAINT expense_payments_payer_type_check
            CHECK (payer_type IN ('user','cash_box'))
        ");
    }
};
