<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExpenseRequest;
use App\Models\Group;
use App\Services\ExpenseService;

class ExpenseController extends Controller
{
    public function __construct(private ExpenseService $service) {}

    public function index(Group $group)
    {
        $this->authorize('view', $group);

        $expenses = $group->expenses()
            ->with(['payments.payer','splits.user'])
            ->latest('paid_at')->latest('id')->paginate(20);

        return view('expenses.index', compact('group','expenses'));
    }

    public function create(Group $group)
    {
        $this->authorize('update', $group);

        $members   = $group->users()->orderBy('name')->get();
        $cashBoxes = $group->cashBoxes()->orderBy('currency')->get();

        return view('expenses.create', compact('group','members','cashBoxes'));
    }

    public function store(StoreExpenseRequest $request, Group $group)
    {
        $this->authorize('update', $group);

        // Modus klarziehen (nur 'online' | 'cash' zulassen – Annahme: durch FormRequest validiert)
        $mode = $request->input('mode');

        /**
         * WICHTIG:
         * - Im ONLINE-Modus darf KEINE CashBox verlangt/gespeichert werden.
         * - Wir mergen cash_box_id=null und filtern evtl. eingeschlichene payers[cash_box] serverseitig weg.
         */
        if ($mode === 'online') {
            $request->merge(['cash_box_id' => null]);
        }

        // ---- Beneficiaries säubern
        $beneficiaries = array_values(array_filter($request->input('beneficiaries', []), function ($r) {
            if (!isset($r['user_id'], $r['mode'])) return false;
            if (!in_array($r['mode'], ['percent','absolute'], true)) return false;
            if (!is_numeric($r['value'] ?? null) || (float)$r['value'] < 0) return false;
            return is_numeric($r['user_id']) && (int)$r['user_id'] > 0;
        }));

        // ---- Payers säubern (Modus-aware)
        $payersRaw = $request->input('payers', []);
        $payers = array_values(array_filter($payersRaw, function ($r) use ($mode) {
            if (!isset($r['type'], $r['id'], $r['mode'])) return false;
            if (!in_array($r['mode'], ['percent','absolute'], true)) return false;
            if (!is_numeric($r['value'] ?? null) || (float)$r['value'] < 0) return false;

            $idOk = is_numeric($r['id']) && (int)$r['id'] > 0;

            if ($r['type'] === 'user') {
                return $idOk; // valide User-Zeile
            }

            if ($r['type'] === 'cash_box') {
                // CashBox-Zeilen nur im cash-Modus akzeptieren UND nur mit gültiger ID
                return $mode === 'cash' && $idOk;
            }

            return false;
        }));

        try {
            $expense = $this->service->create($group, [
                'name'          => $request->input('name'),
                'description'   => $request->input('description'),
                'paid_at'       => $request->input('paid_at'),
                'mode'          => $mode,
                'amount'        => $request->input('amount'),
                'currency'      => $request->input('currency'),   // bei online ignoriert (Service-Logik)
                'cash_box_id'   => $request->input('cash_box_id'), // online: eben null (s.o.)
                'beneficiaries' => $beneficiaries,
                'payers'        => $payers,
            ]);
        } catch (\Throwable $e) {
            // Nutzerfreundliche Rückmeldung statt „still“ 302 zurück
            return back()
                ->withInput()
                ->withErrors(['expense' => $e->getMessage()]);
        }

        return redirect()
            ->route('groups.expenses.show', [$group, $expense])
            ->with('status', 'Expense created.');
    }

    public function show(Group $group, \App\Models\Expense $expense)
    {
        $this->authorize('view', $group);
        abort_unless($expense->group_id === $group->id, 404);
        $expense->load(['payments.payer','splits.user']);

        return view('expenses.show', compact('group','expense'));
    }
}
