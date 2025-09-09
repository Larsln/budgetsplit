<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSettlementRequest;
use App\Models\Group;
use App\Services\SettlementCalculator;
use App\Services\SettlementService;
use Illuminate\Http\Request;

class SettlementController extends Controller
{
    public function __construct(private SettlementCalculator $settlementCalculator, private SettlementService $settlementService)
    {
    }

    public function index(Request $request, Group $group)
    {
        $this->authorize('view', $group);

        $settlements = $group->settlements()->with(['fromUser','toUser'])
            ->latest('paid_at')->latest('id')->paginate(20);

        $includeRest = (bool)$request->boolean('finalize'); // ?finalize=1 für Endabrechnung

        $result = $this->settlementCalculator->compute($group, $includeRest);

        return view('settlements.index', [
            'group'       => $group,
            'settlements' => $settlements,
            'net'         => $result['net'],
            'suggested'   => $result['suggested'],
            'currency'    => $result['currency'],
            'includeRest' => $includeRest,
        ]);
    }

    public function create(Group $group)
    {
        $this->authorize('update', $group);

        $members = $group->users()->orderBy('name')->get();

        return view('settlements.create', compact('group','members'));
    }

    public function store(StoreSettlementRequest $request, Group $group)
    {
        $this->authorize('update', $group);

        $settlement = $this->settlementService->create($group, $request->validated());

        return redirect()->route('groups.settlements.show', [$group, $settlement])
            ->with('status', 'Settlement recorded.');
    }

    public function show(Group $group, \App\Models\Settlement $settlement)
    {
        $this->authorize('view', $group);
        abort_unless($settlement->group_id === $group->id, 404);

        $settlement->load(['fromUser','toUser']);

        return view('settlements.show', compact('group','settlement'));
    }
}
