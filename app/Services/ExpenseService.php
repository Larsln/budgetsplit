<?php

namespace App\Services;

use App\Models\CashBox;
use App\Models\Expense;
use App\Models\ExpensePayment;
use App\Models\ExpenseSplit;
use App\Models\Group;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ExpenseService
{
    /**
     * Erzeugt Expense mit:
     * - Hauptbetrag & Währung (bei online: Home, bei cash: gewählt)
     * - Payers (user / cash_box) mit Prozent/Absolut → ergeben genau den Hauptbetrag
     * - Beneficiaries (nur user) mit Prozent/Absolut → ergeben genau den Home-Gesamtwert
     *   Home-Gesamtwert = Summe payments.amount_home
     */
    public function create(Group $group, array $payload): Expense
    {
        $mode         = $payload['mode']; // online|cash
        $amount       = (float)$payload['amount'];
        if ($amount <= 0) throw new InvalidArgumentException('Amount must be > 0.');

        // Währung bestimmen
        $currency = $mode === 'online'
            ? $group->home_currency
            : strtoupper($payload['currency'] ?? '');

        if ($mode === 'cash' && !$currency) {
            throw new InvalidArgumentException('Currency required for cash mode.');
        }

        // CashBox (für cash)
        $cashBox = null;
        if ($mode === 'cash') {
            $cashBoxId = (int)($payload['cash_box_id'] ?? 0);
            if ($cashBoxId <= 0) {
                throw new InvalidArgumentException('Cash box required for cash mode.');
            }
            $cashBox = CashBox::whereKey($cashBoxId)->lockForUpdate()->firstOrFail();
            if ($cashBox->group_id !== $group->id) {
                throw new InvalidArgumentException('Cash box not in this group.');
            }
            if (strtoupper($cashBox->currency) !== $currency) {
                throw new InvalidArgumentException('Cash box currency must match chosen expense currency.');
            }
        }

        // Payers in expense currency auflösen (percent/absolute)
        $payersResolved = self::resolveShares($payload['payers'], $amount);
        // Check Summe = amount
        $sumPayers = array_reduce($payersResolved, fn($c,$r)=>$c+$r['amount'], 0.0);
        if (abs($sumPayers - $amount) > 0.0001) {
            throw new InvalidArgumentException('Payers must sum exactly to the amount.');
        }

        return DB::transaction(function () use ($group, $payload, $mode, $amount, $currency, $cashBox, $payersResolved) {

            // Expense anlegen
            $expense = new Expense();
            $expense->group_id    = $group->id;
            $expense->name        = $payload['name'];
            $expense->description = $payload['description'] ?? null;
            $expense->paid_at     = $payload['paid_at'] ?? null;
            $expense->amount      = $amount;
            $expense->currency    = $currency;
            $expense->rate_to_home= 0.0; // wird unten gesetzt
            $expense->amount_home = 0.0; // wird unten gesetzt
            $expense->save();

            $totalHome = 0.0;

            // Payments erzeugen
            foreach ($payersResolved as $p) {
                $amtExpense = (float)$p['amount'];
                if ($amtExpense <= 0) continue;

                $rate = 1.0;
                $home = 0.0;

                if ($mode === 'online') {
                    // currency = home -> rate 1
                    $rate = 1.0;
                    $home = round($amtExpense * $rate, 2);

                    $payment = new ExpensePayment();
                    $payment->expense_id   = $expense->id;
                    $payment->payer_type   = \App\Models\User::class; // nur User möglich bei online
                    $payment->payer_id     = (int)$p['id'];
                    $payment->amount       = $amtExpense;
                    $payment->rate_to_home = $rate;
                    $payment->amount_home  = $home;
                    $payment->paid_at      = $expense->paid_at;
                    $payment->note         = null;
                    $payment->save();

                } else { // cash
                    // cash: alle Beträge sind in expense currency
                    // Home-Wert via CashBox-WAC (vereinheitlicht; Empfehlung: Zahlungen über die Kasse laufen lassen)
                    $rate = (float)$cashBox->average_rate_to_home;
                    $home = round($amtExpense * $rate, 2);

                    $payerType = $p['type'] === 'cash_box' ? CashBox::class : \App\Models\User::class;
                    $payerId   = (int)$p['id'];

                    // Wenn Budget beteiligt → Bestand abbuchen
                    if ($p['type'] === 'cash_box') {
                        $unitsOld = (float)$cashBox->foreign_currency_units;
                        if ($unitsOld + 1e-9 < $amtExpense) {
                            throw new InvalidArgumentException('Insufficient cash box funds.');
                        }
                        $cashBox->foreign_currency_units = $unitsOld - $amtExpense;
                        $cashBox->save();
                    }

                    $payment = new ExpensePayment();
                    $payment->expense_id   = $expense->id;
                    $payment->payer_type   = $payerType;
                    $payment->payer_id     = $payerId;
                    $payment->amount       = $amtExpense;
                    $payment->rate_to_home = $rate;
                    $payment->amount_home  = $home;
                    $payment->paid_at      = $expense->paid_at;
                    $payment->note         = null;
                    $payment->save();
                }

                $totalHome += $home;
            }

            // Beneficiaries in Home auflösen: percent/absolute auf totalHome
            $beneficiariesResolved = self::resolveShares(
                array_map(fn($b)=>['type'=>'user','id'=>$b['user_id'],'mode'=>$b['mode'],'value'=>$b['value']], $payload['beneficiaries']),
                $totalHome,
                2 // scale für Home
            );

            $running = 0.0; $lastUserId = null;
            foreach ($beneficiariesResolved as $b) {
                $shareHome = round($b['amount'], 2);
                $running += $shareHome; $lastUserId = (int)$b['id'];

                $split = new ExpenseSplit();
                $split->expense_id = $expense->id;
                $split->user_id    = (int)$b['id'];
                $split->share_home = $shareHome;
                $split->save();
            }
            // Rundungsfix
            $delta = round($totalHome - $running, 2);
            if (abs($delta) >= 0.01 && $lastUserId) {
                $fix = ExpenseSplit::where('expense_id',$expense->id)->where('user_id',$lastUserId)->first();
                if ($fix) { $fix->share_home = round((float)$fix->share_home + $delta, 2); $fix->save(); }
            }

            // Summen setzen
            $expense->amount_home  = round($totalHome, 2);
            $expense->rate_to_home = $expense->amount > 0
                ? round($expense->amount_home / (float)$expense->amount, 10)
                : 0.0;
            $expense->save();

            return $expense->fresh(['payments.payer','splits.user']);
        });
    }

    /**
     * Wandelt eine Liste aus {type?, id, mode:percent|absolute, value} in konkrete Beträge um,
     * die exakt targetSum ergeben (mit kleinem Rundungsfix auf dem letzten Eintrag).
     */
    public static function resolveShares(array $rows, float $targetSum, int $scale = 4): array
    {
        $abs = []; $pct = [];
        foreach ($rows as $r) {
            $m = $r['mode'] ?? 'percent';
            if ($m === 'absolute') $abs[] = $r; else $pct[] = $r;
        }

        $resolved = [];
        $sumAbs = 0.0;
        foreach ($abs as $r) {
            $v = round((float)$r['value'], $scale);
            if ($v <= 0) continue;
            $sumAbs += $v;
            $resolved[] = [
                'type'   => $r['type'] ?? 'user',
                'id'     => $r['id'],
                'amount' => $v,
                'mode'   => 'absolute',
            ];
        }
        if ($sumAbs - $targetSum > 1e-6) {
            throw new InvalidArgumentException('Absolute shares exceed total amount.');
        }

        $remaining = max($targetSum - $sumAbs, 0.0);
        $sumPct = 0.0;
        foreach ($pct as $r) { $sumPct += (float)$r['value']; }
        $running = 0.0; $lastIdx = null;

        foreach ($pct as $idx => $r) {
            $p = (float)$r['value'];
            if ($p <= 0 || $sumPct <= 0) continue;
            $amt = round($remaining * $p / $sumPct, $scale);
            $running += $amt; $lastIdx = count($resolved);

            $resolved[] = [
                'type'   => $r['type'] ?? 'user',
                'id'     => $r['id'],
                'amount' => $amt,
                'mode'   => 'percent',
            ];
        }

        // Rundungsfix auf letzten Prozent-Eintrag
        $delta = round($remaining - $running, $scale);
        if (abs($delta) >= pow(10, -$scale) && $lastIdx !== null) {
            $resolved[$lastIdx]['amount'] = round($resolved[$lastIdx]['amount'] + $delta, $scale);
        }

        return $resolved;
    }
}
