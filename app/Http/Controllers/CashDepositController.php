<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCashDepositRequest;
use App\Models\CashBox;
use App\Models\CashDeposit;
use App\Models\Group;
use App\Services\CashBoxService;
use Illuminate\Support\Facades\Auth;

class CashDepositController extends Controller
{
    public function __construct(private CashBoxService $service) {}

    public function index(Group $group, CashBox $cash_box)
    {
        $this->authorize('view', $group);
        abort_unless($cash_box->group_id === $group->id, 404);

        $deposits = $cash_box->deposits()->visible()->latest()->paginate(20);

        return view('cash_deposits.index', compact('group','cash_box','deposits'));
    }

    public function create(Group $group, CashBox $cash_box)
    {
        $this->authorize('update', $group);
        abort_unless($cash_box->group_id === $group->id, 404);
        $users = $group->users()->orderBy('name')->get();

        return view('cash_deposits.create', compact('group','cash_box', 'users'));
    }

    public function store(StoreCashDepositRequest $request, Group $group, CashBox $cash_box)
    {
        $this->authorize('update', $group);
        abort_unless($cash_box->group_id === $group->id, 404);

        if (strtoupper($request->source_currency) !== strtoupper($group->home_currency)) {
            return back()->withErrors(['source_currency' => 'Source currency must match the group home currency ('.$group->home_currency.').']);
        }

        $deposit = $this->service->addDeposit($cash_box, [
            'user_id'         => $request->user_id,
            'foreign_amount'  => $request->foreign_amount,
            'fee_amount'      => $request->fee_amount ?? 0,
            'source_currency' => $request->source_currency,
            'source_amount'   => $request->source_amount,
            'note'            => $request->note,
        ]);

        return redirect()
            ->route('groups.cash-boxes.deposits.show', [$group, $cash_box, $deposit])
            ->with('status', 'Deposit added.');
    }

    public function show(Group $group, CashBox $cash_box, $depositId)
    {
        $this->authorize('view', $group);
        abort_unless($cash_box->group_id === $group->id, 404);

        /** @var CashDeposit $deposit */
        $deposit = $cash_box->deposits()->findOrFail($depositId);

        // Reversal nicht anzeigen
        if ($deposit->is_reversal) {
            return redirect()
                ->route('groups.cash-boxes.deposits.index', [$group, $cash_box])
                ->with('status', 'This entry is a reversal and is hidden.');
        }

        return view('cash_deposits.show', [
            'group'   => $group,
            'cash_box' => $cash_box,
            'deposit' => $deposit,
        ]);
    }

    public function destroy(Group $group, CashBox $cash_box, $depositId)
    {
        $this->authorize('update', $group);
        abort_unless($cash_box->group_id === $group->id, 404);

        /** @var CashDeposit $deposit */
        $deposit = $cash_box->deposits()->findOrFail($depositId);

        if ($deposit->is_reversal) {
            return back()->with('status', 'Reversal entries cannot be deleted.');
        }

        if ($deposit->voided_at) {
            return back()->with('status', 'Deposit already canceled.');
        }

        $this->service->reverseDeposit($cash_box, $deposit, Auth::id());

        return redirect()
            ->route('groups.cash-boxes.deposits.index', [$group, $cash_box])
            ->with('status', 'Deposit canceled.');
    }
}
