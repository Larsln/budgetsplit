<?php

namespace App\Services;

use App\Models\CashDeposit;
use App\Models\ExpensePayment;
use App\Models\ExpenseSplit;
use App\Models\Group;
use App\Models\Settlement;
use Illuminate\Support\Collection;

class SettlementCalculator
{
    public function compute(Group $group, bool $includeCashboxRest = false): array
    {
        $home = $group->home_currency;

        // --- Debits: Splits (Home)
        $splits = ExpenseSplit::query()
            ->whereHas('expense', fn($q) => $q->where('group_id', $group->id))
            ->get(['user_id','share_home']);
        $debitsByUser = $splits->groupBy('user_id')->map(fn($r) => (float)$r->sum('share_home'));

        // --- Credits: User-Zahlungen (egal ob online oder bar), nur payer_type = user
        $userPayments = ExpensePayment::query()
            ->whereHas('expense', fn($q) => $q->where('group_id', $group->id))
            ->whereIn('payer_type', ['user', \App\Models\User::class])   // <— alias ODER Klassenname
            ->get(['payer_id','amount_home']);
        $creditsUser = $userPayments->groupBy('payer_id')->map(fn($r) => (float)$r->sum('amount_home'));

        // --- CashBox-Verbrauch (Home) – nur Zahlungen mit payer_type cash_box
        $cashPayments = ExpensePayment::query()
            ->whereHas('expense', fn($q) => $q->where('group_id', $group->id))
            ->whereIn('payer_type', ['cash_box', \App\Models\CashBox::class])  // <— alias ODER Klassenname
            ->get(['payer_id','amount_home']);
        $spentByCashBox = $cashPayments->groupBy('payer_id')->map(fn($r) => (float)$r->sum('amount_home'));

        // --- Einzahlungen in CashBoxen (Home) – reversals/voided ausfiltern
        $deposits = CashDeposit::query()
            ->whereHas('cashBox', fn($q) => $q->where('group_id', $group->id))
            ->where('is_reversal', false)
            ->whereNull('voided_at')
            ->get(['cash_box_id','user_id','source_amount']);
        $depositsByBox = $deposits->groupBy('cash_box_id');

        // Verteilte Credits aus Cash-Verbrauch anteilig nach Einzahlungen
        $creditsFromCashSpending = []; // user_id => credit_home
        foreach ($spentByCashBox as $boxId => $spentHome) {
            $boxDeposits = $depositsByBox->get($boxId, collect());
            $sumDepositsHome = (float)$boxDeposits->sum('source_amount');
            if ($sumDepositsHome <= 0) {
                // Keine Einzahlungen: niemandem gutschreiben
                continue;
            }
            $consumedHome = min($spentHome, $sumDepositsHome); // Verbrauch max. bis Einzahlungsvolumen
            foreach ($boxDeposits->groupBy('user_id') as $uid => $rows) {
                $uDepHome = (float)$rows->sum('source_amount');
                if ($uDepHome <= 0) continue;
                $share = $consumedHome * ($uDepHome / $sumDepositsHome);
                $creditsFromCashSpending[$uid] = ($creditsFromCashSpending[$uid] ?? 0) + round($share, 2);
            }
        }

        // Optional: Restbudget (Einzahlung minus Verbrauch) anteilig gutschreiben
        if ($includeCashboxRest) {
            $depositsTotalByBox = $depositsByBox->map(fn(Collection $rows) => (float)$rows->sum('source_amount'));
            foreach ($depositsTotalByBox as $boxId => $sumHome) {
                $spent = $spentByCashBox[$boxId] ?? 0.0;
                $rest  = round(max($sumHome - $spent, 0.0), 2);
                if ($rest <= 0) continue;

                $boxDeposits = $depositsByBox->get($boxId, collect());
                foreach ($boxDeposits->groupBy('user_id') as $uid => $rows) {
                    $uDepHome = (float)$rows->sum('source_amount');
                    if ($uDepHome <= 0) continue;
                    $share = $rest * ($uDepHome / $sumHome);
                    $creditsFromCashSpending[$uid] = ($creditsFromCashSpending[$uid] ?? 0) + round($share, 2);
                }
            }
        }

        // --- Settlements einrechnen
        $settlements = Settlement::query()
            ->where('group_id', $group->id)
            ->get(['from_user_id','to_user_id','amount_home']);
        $settMinus = $settlements->groupBy('from_user_id')->map(fn($r) => (float)$r->sum('amount_home'));
        $settPlus  = $settlements->groupBy('to_user_id')->map(fn($r) => (float)$r->sum('amount_home'));

        // --- Netto pro User
        $users = $group->users()->get(['id','name']);
        $netByUser = [];
        foreach ($users as $u) {
            $uid = $u->id;
            $debit  = $debitsByUser[$uid] ?? 0.0;
            $credit = ($creditsUser[$uid] ?? 0.0)
                + ($creditsFromCashSpending[$uid] ?? 0.0)
                + ($settPlus[$uid] ?? 0.0)
                - ($settMinus[$uid] ?? 0.0);
            $netByUser[$uid] = round($credit - $debit, 2);
        }

        // --- Zero-Sum-Guard (nur Rundungsreste korrigieren)
        $sum = array_sum($netByUser);
        if (abs($sum) >= 0.01) {
            // Meist ist die Ursache: payer_type-Filter verfehlt (jetzt gefixt).
            // Falls hier noch Cent-Reste verbleiben, korrigieren wir auf den größten Betrag.
            $maxKey = null; $maxAbs = -1;
            foreach ($netByUser as $uid => $val) {
                $a = abs($val);
                if ($a > $maxAbs) { $maxAbs = $a; $maxKey = $uid; }
            }
            if ($maxKey !== null) {
                $netByUser[$maxKey] = round($netByUser[$maxKey] - $sum, 2);
            }
        }

        return [
            'currency'  => $home,
            'net'       => $netByUser,
            'suggested' => $this->suggestTransfers($netByUser),
        ];
    }

    protected function suggestTransfers(array $netByUser): array
    {
        $debtors = [];
        $creditors = [];
        foreach ($netByUser as $uid => $net) {
            if ($net < -0.009) $debtors[]   = ['id'=>$uid, 'amt'=>round(-$net, 2)];
            if ($net >  0.009) $creditors[] = ['id'=>$uid, 'amt'=>round( $net, 2)];
        }
        usort($debtors,   fn($a,$b)=> $b['amt'] <=> $a['amt']);
        usort($creditors, fn($a,$b)=> $b['amt'] <=> $a['amt']);

        $i=0; $j=0; $out=[];
        while ($i < count($debtors) && $j < count($creditors)) {
            $pay = min($debtors[$i]['amt'], $creditors[$j]['amt']);
            if ($pay >= 0.01) {
                $out[] = ['from'=>$debtors[$i]['id'], 'to'=>$creditors[$j]['id'], 'amount'=>round($pay,2)];
            }
            $debtors[$i]['amt']   = round($debtors[$i]['amt']  - $pay, 2);
            $creditors[$j]['amt'] = round($creditors[$j]['amt']- $pay, 2);
            if ($debtors[$i]['amt'] <= 0.009)  $i++;
            if ($creditors[$j]['amt']<= 0.009) $j++;
        }
        return $out;
    }
}
