<?php

namespace App\Services;

use App\Models\CashBox;
use App\Models\CashDeposit;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CashBoxService
{
    /**
     * Normale Einzahlung (positiv).
     */
    public function addDeposit(CashBox $cashBox, array $data): CashDeposit
    {
        $foreignAmount = (float) $data['foreign_amount'];
        $feeAmount     = isset($data['fee_amount']) ? (float) $data['fee_amount'] : 0.0;
        $sourceAmount  = (float) $data['source_amount'];

        if ($foreignAmount <= 0 || $sourceAmount <= 0) {
            throw new InvalidArgumentException('Amounts must be positive.');
        }

        $denom = $foreignAmount + $feeAmount;
        if ($denom <= 0) {
            throw new InvalidArgumentException('Invalid amounts.');
        }
        $effectiveRate  = $sourceAmount / $denom;
        $cashAmountHome = round($foreignAmount * $effectiveRate, 2);

        return DB::transaction(function () use ($cashBox, $data, $foreignAmount, $cashAmountHome) {
            $locked = CashBox::whereKey($cashBox->id)->lockForUpdate()->firstOrFail();

            $unitsOld = (float) $locked->foreign_currency_units;
            $avgOld   = (float) $locked->average_rate_to_home;
            $valueOld = $unitsOld * $avgOld;

            $unitsNew = $unitsOld + $foreignAmount;
            $valueNew = $valueOld + $cashAmountHome;
            $avgNew   = $unitsNew > 0 ? round($valueNew / $unitsNew, 10) : 0.0;

            $deposit = new CashDeposit();
            $deposit->cash_box_id      = $locked->id;
            $deposit->user_id          = $data['user_id'];
            $deposit->foreign_amount   = $foreignAmount;
            $deposit->fee_amount       = isset($data['fee_amount']) ? (float)$data['fee_amount'] : 0.0;
            $deposit->source_currency  = $data['source_currency'];
            $deposit->source_amount    = (float)$data['source_amount'];
            $deposit->cash_amount_home = $cashAmountHome;
            $deposit->note             = $data['note'] ?? null;
            $deposit->is_reversal      = false;
            $deposit->save();

            $locked->foreign_currency_units = $unitsNew;
            $locked->average_rate_to_home   = $avgNew;
            $locked->save();

            return $deposit->fresh();
        });
    }

    /**
     * Reversal (Storno) einer bestehenden Einzahlung.
     * - Erstellt eine NEGATIVE Gegenbuchung, die denselben Home-Wert neutralisiert.
     * - Markiert das Original als voided.
     */
    public function reverseDeposit(CashBox $cashBox, CashDeposit $original, int $actorUserId): CashDeposit
    {
        if ($original->is_reversal) {
            throw new InvalidArgumentException('Cannot reverse a reversal.');
        }
        if ($original->voided_at) {
            // bereits storniert
            return $original->reversals()->latest()->first();
        }
        if ((int)$original->cash_box_id !== (int)$cashBox->id) {
            throw new InvalidArgumentException('Deposit does not belong to this cash box.');
        }

        return DB::transaction(function () use ($cashBox, $original, $actorUserId) {
            $locked = CashBox::whereKey($cashBox->id)->lockForUpdate()->firstOrFail();

            $foreignAmount   = (float) $original->foreign_amount;
            $cashAmountHome  = (float) $original->cash_amount_home;

            // Gegenbuchung: Vorzeichen invertieren, Gebühr 0 (wir neutralisieren nur die Bestands-/Wertwirkung)
            $reversal = new CashDeposit();
            $reversal->cash_box_id      = $locked->id;
            $reversal->user_id          = $actorUserId;
            $reversal->foreign_amount   = -$foreignAmount;
            $reversal->fee_amount       = 0.0;
            $reversal->source_currency  = $original->source_currency; // Infozweck
            $reversal->source_amount    = -$cashAmountHome;           // rein dokumentarisch
            $reversal->cash_amount_home = -$cashAmountHome;           // entscheidend für WAC
            $reversal->note             = 'Reversal of deposit #'.$original->id;
            $reversal->is_reversal      = true;
            $reversal->reverses_id      = $original->id;
            $reversal->save();

            // CashBox rückrechnen
            $unitsOld = (float) $locked->foreign_currency_units;
            $avgOld   = (float) $locked->average_rate_to_home;
            $valueOld = $unitsOld * $avgOld;

            $unitsNew = $unitsOld - $foreignAmount;
            $valueNew = $valueOld - $cashAmountHome;
            $avgNew   = $unitsNew > 0 ? round($valueNew / $unitsNew, 10) : 0.0;

            $locked->foreign_currency_units = $unitsNew;
            $locked->average_rate_to_home   = $avgNew;
            $locked->save();

            // Original markieren
            $original->voided_at = now();
            $original->save();

            return $reversal->fresh();
        });
    }
}

