<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSettlementRequest;
use App\Models\Group;
use App\Services\SettlementService;

class SettlementController extends Controller
{
    public function __construct(private SettlementService $service) {}

    public function index(Group $group)
    {
        $this->authorize('view', $group);

        $settlements = $group->settlements()->with(['fromUser','toUser'])
            ->latest('paid_at')->latest('id')->paginate(20);

        return view('settlements.index', compact('group','settlements'));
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

        $settlement = $this->service->create($group, $request->validated());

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
