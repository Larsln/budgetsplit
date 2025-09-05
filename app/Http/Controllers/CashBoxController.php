<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCashBoxRequest;
use App\Http\Requests\UpdateCashBoxRequest;
use App\Models\CashBox;
use App\Models\Group;

class CashBoxController extends Controller
{
    public function index(Group $group)
    {
        $this->authorize('view', $group); // Mitglied der Gruppe?

        $cashBoxes = $group->cashBoxes()->orderBy('currency')->get();

        return view('cash_boxes.index', compact('group', 'cashBoxes'));
    }

    public function create(Group $group)
    {
        $this->authorize('update', $group); // Mitglied der Gruppe?

        return view('cash_boxes.create', compact('group'));
    }

    public function store(StoreCashBoxRequest $request, Group $group)
    {
        $this->authorize('update', $group); // Mitglied der Gruppe?

        $cashBox = $group->cashBoxes()->create([
            'currency'               => strtoupper($request->currency),
            'name'                   => $request->name,
            'foreign_currency_units' => 0,
            'average_rate_to_home'   => 0,
        ]);

        return redirect()
            ->route('groups.cash-boxes.show', [$group, $cashBox])
            ->with('status', 'Cash box created.');
    }

    public function show(Group $group, CashBox $cash_box)
    {
        $this->authorize('view', $group); // Mitglied der Gruppe?
        abort_unless($cash_box->group_id === $group->id, 404);

        return view('cash_boxes.show', ['group' => $group, 'cashBox' => $cash_box]);
    }

    public function edit(Group $group, CashBox $cash_box)
    {
        $this->authorize('update', $group); // Mitglied der Gruppe?
        abort_unless($cash_box->group_id === $group->id, 404);

        return view('cash_boxes.edit', ['group' => $group, 'cashBox' => $cash_box]);
    }

    public function update(UpdateCashBoxRequest $request, Group $group, CashBox $cash_box)
    {
        $this->authorize('update', $group); // Mitglied der Gruppe?
        abort_unless($cash_box->group_id === $group->id, 404);

        $cash_box->update([
            'currency' => strtoupper($request->currency),
            'name'     => $request->name,
        ]);

        return redirect()
            ->route('groups.cash-boxes.show', [$group, $cash_box])
            ->with('status', 'Cash box updated.');
    }

    public function destroy(Group $group, CashBox $cash_box)
    {
        $this->authorize('update', $group); // Mitglied der Gruppe?
        abort_unless($cash_box->group_id === $group->id, 404);

        $cash_box->delete();

        return redirect()
            ->route('groups.cash-boxes.index', $group)
            ->with('status', 'Cash box deleted.');
    }
}
